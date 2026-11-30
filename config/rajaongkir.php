<?php

return [
    /*
    |--------------------------------------------------------------------------
    | RajaOngkir API Configuration
    |--------------------------------------------------------------------------
    |
    | API Key didapatkan dari akun https://rajaongkir.com/
    | Tipe akun: 'starter' (gratis), 'basic', atau 'pro'.
    |
    */

    'api_key' => env('RAJAONGKIR_API_KEY', ''),

    'package' => env('RAJAONGKIR_PACKAGE', 'starter'),

    'base_url' => match (env('RAJAONGKIR_PACKAGE', 'starter')) {
        'basic' => 'https://api.rajaongkir.com/basic/',
        'pro' => 'https://pro.rajaongkir.com/api/',
        default => 'https://api.rajaongkir.com/starter/',
    },

    /*
    | Kota / Kabupaten asal pengiriman toko (Origin).
    | Default: 256 (Kota Malang, Jawa Timur) sesuai alamat toko TrendUp.
    */
    'origin_city_id' => (int) env('RAJAONGKIR_ORIGIN_CITY_ID', 256),
    'origin_city_name' => env('RAJAONGKIR_ORIGIN_CITY_NAME', 'Kota Malang'),

    /*
    | Kurir yang didukung untuk paket starter: jne, pos, tiki.
    */
    'couriers' => [
        'jne' => 'JNE Express',
        'pos' => 'POS Indonesia',
        'tiki' => 'TIKI',
    ],

    /*
    | Berat default per item jika produk tidak memiliki berat (dalam gram).
    */
    'default_weight_per_item' => (int) env('RAJAONGKIR_DEFAULT_ITEM_WEIGHT', 250),
    'min_weight' => (int) env('RAJAONGKIR_MIN_WEIGHT', 1000), // Ekspedisi Indonesia minimal 1000 gram (1 kg)
];
