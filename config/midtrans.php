<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Midtrans Configuration
    |--------------------------------------------------------------------------
    |
    | Konfigurasi integrasi Midtrans Payment Gateway.
    | server_key dan client_key diambil dari environment variable .env.
    |
    */

    'server_key' => env('MIDTRANS_SERVER_KEY'),
    'client_key' => env('MIDTRANS_CLIENT_KEY'),
    'is_production' => (bool) env('MIDTRANS_IS_PRODUCTION', false),
    'is_sanitized' => (bool) env('MIDTRANS_IS_SANITIZED', true),
    'is_3ds' => (bool) env('MIDTRANS_IS_3DS', true),

    /*
    | URL script Snap JS Midtrans (sandbox vs production)
    */
    'snap_url' => env('MIDTRANS_IS_PRODUCTION', false)
        ? 'https://app.midtrans.com/snap/snap.js'
        : 'https://app.sandbox.midtrans.com/snap/snap.js',

    /*
    | Metode pembayaran yang diaktifkan di Midtrans Snap Popup.
    | Hanya menampilkan: BCA VA, GoPay, ShopeePay, DANA, dan QRIS.
    */
    'enabled_payments' => [
        'bca_va',
        'gopay',
        'shopeepay',
        'dana',
        'qris',
    ],
];
