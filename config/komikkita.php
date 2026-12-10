<?php

return [
    // 'fake' = simulator lokal (demo tanpa internet), 'xendit' = API Xendit sandbox
    'driver' => env('PAYMENT_DRIVER', 'fake'),

    // URL publik (tunnel, mis. ngrok) agar Xendit bisa menjangkau webhook
    'public_url' => env('KOMIKKITA_PUBLIC_URL', env('APP_URL')),

    // Batas waktu pembayaran (menit)
    'payment_ttl_minutes' => (int) env('PAYMENT_TTL_MINUTES', 60),

    'banks' => ['BCA', 'BNI', 'BRI', 'MANDIRI'],

    'xendit' => [
        'base_url'       => env('XENDIT_BASE_URL', 'https://api.xendit.co'),
        'secret_key'     => env('XENDIT_SECRET_KEY'),
        'callback_token' => env('XENDIT_CALLBACK_TOKEN'),
    ],
];
