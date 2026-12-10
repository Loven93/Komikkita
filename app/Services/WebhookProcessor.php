<?php

namespace App\Services;

use App\Models\Transaction;

class WebhookProcessor
{
    public function __construct(private SubscriptionService $subscriptions) {}

    /** Ambil order_id dari payload VA (external_id) maupun QRIS (data.reference_id / data.external_id). */
    public static function orderIdFrom(array $p): ?string
    {
        return $p['external_id'] ?? $p['data']['reference_id'] ?? $p['data']['external_id'] ?? null;
    }

    /** Hanya notifikasi "dibayar" yang valid: VA (payment_id ada) atau QRIS (event qr.payment, SUCCEEDED). */
    public static function isPaidEvent(array $p): bool
    {
        if (isset($p['event'])) {
            return $p['event'] === 'qr.payment' && ($p['data']['status'] ?? null) === 'SUCCEEDED';
        }

        return isset($p['payment_id']);
    }

    public static function amountFrom(array $p): ?int
    {
        $a = $p['amount'] ?? $p['data']['amount'] ?? null;

        return $a === null ? null : (int) $a;
    }

    /** @return string activated|duplicate|ignored|amount_mismatch|not_found */
    public function process(array $p): string
    {
        $orderId = self::orderIdFrom($p);
        if (! $orderId || ! self::isPaidEvent($p)) {
            return 'ignored';
        }

        $trx = Transaction::where('order_id', $orderId)->first();
        if (! $trx) {
            return 'not_found';
        }
        if ($trx->status !== 'pending') {
            return 'duplicate';
        }

        $amount = self::amountFrom($p);
        if ($amount !== null && $amount !== (int) $trx->gross_amount) {
            return 'amount_mismatch';
        }

        return $this->subscriptions->activate($trx->id) ? 'activated' : 'duplicate';
    }
}
