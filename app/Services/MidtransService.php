<?php

namespace App\Services;

use App\Models\Order;
use Exception;
use Illuminate\Support\Facades\Log;
use Midtrans\Config;
use Midtrans\Snap;

class MidtransService
{
    public function __construct()
    {
        $this->configure();
    }

    /**
     * Konfigurasi kredensial Midtrans dari config/midtrans.php
     */
    public function configure(): void
    {
        Config::$serverKey = config('midtrans.server_key');
        Config::$clientKey = config('midtrans.client_key');
        Config::$isProduction = (bool) config('midtrans.is_production', false);
        Config::$isSanitized = (bool) config('midtrans.is_sanitized', true);
        Config::$is3ds = (bool) config('midtrans.is_3ds', true);

        // Di mode sandbox / localhost Windows (XAMPP), matikan verifikasi peer SSL
        // agar koneksi cURL ke server Midtrans tidak terhambat sertifikat lokal (CA bundle).
        if (! Config::$isProduction) {
            Config::$curlOptions = [
                CURLOPT_SSL_VERIFYPEER => false,
                CURLOPT_SSL_VERIFYHOST => 0,
            ];
        }
    }

    /**
     * Membuat Snap Token untuk pesanan tertentu.
     * 
     * @throws Exception
     */
    public function createSnapToken(Order $order): string
    {
        // Pastikan konfigurasi termuat
        $this->configure();

        // Siapkan item details
        $itemDetails = [];
        foreach ($order->items as $item) {
            $itemDetails[] = [
                'id' => (string) $item->product_id,
                'price' => (int) $item->price,
                'quantity' => (int) $item->qty,
                'name' => mb_substr($item->name, 0, 50),
            ];
        }

        // Tambahkan ongkos kirim ke item details jika ada
        if ((int) $order->shipping_fee > 0) {
            $itemDetails[] = [
                'id' => 'SHIPPING',
                'price' => (int) $order->shipping_fee,
                'quantity' => 1,
                'name' => 'Ongkos Kirim',
            ];
        }

        $params = [
            'transaction_details' => [
                'order_id' => $order->order_number,
                'gross_amount' => (int) $order->total,
            ],
            'customer_details' => [
                'first_name' => $order->name,
                'email' => $order->email,
                'phone' => $order->phone,
                'shipping_address' => [
                    'first_name' => $order->name,
                    'email' => $order->email,
                    'phone' => $order->phone,
                    'address' => $order->address,
                    'city' => $order->city,
                    'postal_code' => $order->zip,
                ],
            ],
            'item_details' => $itemDetails,
            'enabled_payments' => config('midtrans.enabled_payments', [
                'bca_va',
                'gopay',
                'shopeepay',
                'dana',
                'qris',
            ]),
        ];

        try {
            return Snap::getSnapToken($params);
        } catch (Exception $e) {
            Log::error('Gagal membuat Midtrans Snap Token: ' . $e->getMessage(), [
                'order_number' => $order->order_number,
                'params' => $params,
            ]);
            throw $e;
        }
    }
}
