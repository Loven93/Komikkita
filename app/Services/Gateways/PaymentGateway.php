<?php

namespace App\Services\Gateways;

use App\Models\Transaction;

interface PaymentGateway
{
    /**
     * Membuat tagihan di gateway.
     * @return array{xendit_id: ?string, va_number?: ?string, qr_string?: ?string}
     */
    public function create(Transaction $trx): array;
}
