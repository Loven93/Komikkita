<?php

namespace App\Services\Gateways;

use App\Models\Transaction;
use Illuminate\Support\Str;

/** Simulator lokal: menerbitkan nomor VA / string QR palsu agar alur dapat didemokan tanpa internet. */
class FakeGateway implements PaymentGateway
{
    public function create(Transaction $trx): array
    {
        $id = 'fake-' . Str::lower(Str::random(12));

        if ($trx->payment_method === 'va') {
            return ['xendit_id' => $id, 'va_number' => '8888' . str_pad((string) random_int(0, 999999999999), 12, '0', STR_PAD_LEFT)];
        }

        return ['xendit_id' => $id, 'qr_string' => '00020101021226SIMULASI.KOMIKKITA' . $trx->order_id . '5303360'];
    }
}
