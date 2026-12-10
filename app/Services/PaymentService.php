<?php

namespace App\Services;

use App\Models\Plan;
use App\Models\Transaction;
use App\Models\User;
use App\Services\Gateways\FakeGateway;
use App\Services\Gateways\PaymentGateway;
use App\Services\Gateways\XenditGateway;
use Illuminate\Support\Str;

class PaymentService
{
    public function gateway(): PaymentGateway
    {
        return config('komikkita.driver') === 'xendit' ? new XenditGateway() : new FakeGateway();
    }

    /** KF-05: buat transaksi pending, minta kode bayar ke gateway, simpan hasilnya. */
    public function checkout(User $user, Plan $plan, string $method, ?string $bank): Transaction
    {
        $trx = Transaction::create([
            'order_id'       => 'KK-' . now()->format('ymdHis') . '-' . Str::upper(Str::random(5)),
            'user_id'        => $user->id,
            'plan_id'        => $plan->id,
            'payment_method' => $method,
            'bank_code'      => $method === 'va' ? $bank : null,
            'gross_amount'   => $plan->price,
            'status'         => 'pending',
            'expired_at'     => now()->addMinutes(config('komikkita.payment_ttl_minutes')),
        ]);

        try {
            $trx->update($this->gateway()->create($trx));
        } catch (\Throwable $e) {
            $trx->update(['status' => 'failed']);
            throw $e;
        }

        return $trx;
    }
}
