<?php

namespace App\Services\Gateways;

use App\Models\Transaction;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Klien Xendit memakai endpoint per-kanal (Fixed VA dan QR Codes).
 * CATATAN: Xendit mulai mengarahkan integrasi baru ke Payments API v3 (POST /v3/payment_requests).
 * Cocokkan field di bawah dengan Dashboard/API reference akun sandbox kamu sebelum dipakai;
 * logika lain (webhook, langganan) tidak bergantung pada kelas ini.
 */
class XenditGateway implements PaymentGateway
{
    public function create(Transaction $trx): array
    {
        $cfg = config('komikkita.xendit');
        if (empty($cfg['secret_key'])) {
            throw new RuntimeException('XENDIT_SECRET_KEY belum diisi di .env');
        }

        $http = Http::withBasicAuth($cfg['secret_key'], '')->acceptJson()->asJson()->timeout(20);

        if ($trx->payment_method === 'va') {
            $name = Str::limit(preg_replace('/[^A-Z ]/', '', Str::upper($trx->user->name)) ?: 'KOMIKKITA', 50, '');
            $res = $http->post($cfg['base_url'] . '/callback_virtual_accounts', [
                'external_id'     => $trx->order_id,
                'bank_code'       => $trx->bank_code,
                'name'            => $name,
                'expected_amount' => $trx->gross_amount,
                'is_closed'       => true,
                'is_single_use'   => true,
                'expiration_date' => $trx->expired_at->toIso8601String(),
            ]);
            $this->ensureOk($res);

            return ['xendit_id' => $res->json('id'), 'va_number' => $res->json('account_number')];
        }

        $res = $http->withHeaders(['api-version' => '2022-07-31'])->post($cfg['base_url'] . '/qr_codes', [
            'external_id'  => $trx->order_id,
            'type'         => 'DYNAMIC',
            'callback_url' => rtrim(config('komikkita.public_url'), '/') . '/webhook/xendit',
            'amount'       => $trx->gross_amount,
        ]);
        $this->ensureOk($res);

        return ['xendit_id' => $res->json('id'), 'qr_string' => $res->json('qr_string')];
    }

    private function ensureOk($res): void
    {
        if (! $res->successful()) {
            throw new RuntimeException('Xendit menolak permintaan: ' . $res->status() . ' ' . $res->body());
        }
    }
}
