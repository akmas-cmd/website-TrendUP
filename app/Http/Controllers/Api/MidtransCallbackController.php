<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class MidtransCallbackController extends Controller
{
    /**
     * Menangani webhook / HTTP Notification dari Midtrans
     */
    public function handle(Request $request): JsonResponse
    {
        $serverKey = config('midtrans.server_key');

        $orderId = (string) $request->input('order_id');
        $statusCode = (string) $request->input('status_code');
        $grossAmount = (string) $request->input('gross_amount');
        $signatureKey = (string) $request->input('signature_key');

        // 1. Validasi Keamanan Signature Key SHA512
        $calculatedSignature = hash('sha512', $orderId . $statusCode . $grossAmount . $serverKey);

        if ($signatureKey !== $calculatedSignature) {
            Log::warning('Midtrans callback signature mismatch', [
                'order_id' => $orderId,
                'received_signature' => $signatureKey,
                'calculated_signature' => $calculatedSignature,
            ]);

            return response()->json(['message' => 'Invalid signature key'], 403);
        }

        // 2. Cari pesanan berdasarkan order_number
        $order = Order::with('items')->where('order_number', $orderId)->first();

        if (! $order) {
            Log::error('Midtrans callback: Order tidak ditemukan', ['order_id' => $orderId]);
            return response()->json(['message' => 'Order not found'], 404);
        }

        $transactionStatus = $request->input('transaction_status');
        $paymentType = $request->input('payment_type');
        $transactionId = $request->input('transaction_id');
        $fraudStatus = $request->input('fraud_status');

        Log::info("Midtrans callback received for {$orderId}: status={$transactionStatus}, type={$paymentType}");

        DB::transaction(function () use ($order, $transactionStatus, $paymentType, $transactionId, $fraudStatus, $request) {
            $paymentStatus = $order->payment_status;
            $orderStatus = $order->status;

            if ($transactionStatus === 'capture') {
                if ($paymentType === 'credit_card') {
                    if ($fraudStatus === 'challenge') {
                        $paymentStatus = 'challenge';
                        $orderStatus = 'pending';
                    } else if ($fraudStatus === 'accept') {
                        $paymentStatus = 'paid';
                        $orderStatus = 'processing';
                    }
                }
            } else if ($transactionStatus === 'settlement') {
                // Pembayaran sukses (settlement)
                $paymentStatus = 'paid';
                $orderStatus = 'processing';
            } else if ($transactionStatus === 'pending') {
                $paymentStatus = 'pending';
                $orderStatus = 'pending';
            } else if (in_array($transactionStatus, ['deny', 'expire', 'cancel'])) {
                // Pembayaran ditolak / kadaluarsa / dibatalkan
                $paymentStatus = ($transactionStatus === 'expire') ? 'expired' : 'failed';

                // Jika sebelumnya pesanan belum dibatalkan, kembalikan stok produk
                if ($order->status !== 'cancelled') {
                    foreach ($order->items as $item) {
                        Product::whereKey($item->product_id)->increment('stock', $item->qty);
                    }
                }

                $orderStatus = 'cancelled';
            }

            $order->update([
                'status' => $orderStatus,
                'payment_status' => $paymentStatus,
                'payment_type' => $paymentType,
                'midtrans_transaction_id' => $transactionId,
                'payment_response' => json_encode($request->all()),
            ]);
        });

        return response()->json([
            'status' => 'success',
            'message' => 'Notification processed successfully',
        ]);
    }
}
