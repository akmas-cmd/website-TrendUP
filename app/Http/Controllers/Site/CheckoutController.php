<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Setting;
use App\Services\MidtransService;
use App\Services\RajaOngkirService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    protected MidtransService $midtransService;
    protected RajaOngkirService $rajaOngkirService;

    public function __construct(MidtransService $midtransService, RajaOngkirService $rajaOngkirService)
    {
        $this->midtransService = $midtransService;
        $this->rajaOngkirService = $rajaOngkirService;
    }

    private function defaultShippingFee(): int
    {
        return (int) Setting::get('ongkir_default', 15000);
    }

    public function index(Request $request): View
    {
        return view('site.checkout', [
            'buyer' => $request->user(),
            'defaultShippingFee' => $this->defaultShippingFee(),
            'provinces' => $this->rajaOngkirService->getProvinces(),
            'couriers' => config('rajaongkir.couriers', ['jne' => 'JNE Express', 'pos' => 'POS Indonesia', 'tiki' => 'TIKI']),
            'originCityName' => $this->rajaOngkirService->getOriginCityName(),
            'originCityId' => $this->rajaOngkirService->getOriginCityId(),
            'clientKey' => config('midtrans.client_key'),
            'snapUrl' => config('midtrans.snap_url'),
        ]);
    }

    /**
     * Endpoint AJAX untuk mengambil daftar provinsi RajaOngkir.
     */
    public function provinces(): JsonResponse
    {
        $provinces = $this->rajaOngkirService->getProvinces();

        return response()->json([
            'status' => 'success',
            'data' => $provinces,
        ]);
    }

    /**
     * Endpoint AJAX untuk mengambil daftar kota/kabupaten berdasarkan ID provinsi.
     */
    public function cities(int $province): JsonResponse
    {
        $cities = $this->rajaOngkirService->getCities($province);

        return response()->json([
            'status' => 'success',
            'data' => $cities,
        ]);
    }

    /**
     * Endpoint AJAX untuk menghitung ongkir otomatis menggunakan RajaOngkir.
     */
    public function shippingCost(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'city_id' => ['required', 'integer'],
            'courier' => ['required', 'string'],
            'weight' => ['nullable', 'integer', 'min:1'],
            'items' => ['nullable', 'array'],
        ]);

        $defaultWeightPerItem = (int) config('rajaongkir.default_weight_per_item', 250);
        $minWeight = (int) config('rajaongkir.min_weight', 1000);

        if (! empty($validated['items'])) {
            $totalWeight = collect($validated['items'])->sum(function ($item) use ($defaultWeightPerItem) {
                $qty = (int) ($item['qty'] ?? 1);
                $weight = (int) ($item['weight'] ?? $defaultWeightPerItem);
                return $qty * $weight;
            });
        } else {
            $totalWeight = (int) ($validated['weight'] ?? $minWeight);
        }

        $totalWeight = max($totalWeight, $minWeight);

        $costs = $this->rajaOngkirService->calculateCost(
            (int) $validated['city_id'],
            $totalWeight,
            $validated['courier']
        );

        return response()->json([
            'status' => 'success',
            'weight' => $totalWeight,
            'origin' => $this->rajaOngkirService->getOriginCityName(),
            'costs' => $costs,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:255'],
            'phone' => ['required', 'string', 'min:10', 'max:14'],
            'email' => ['required', 'email'],
            'address' => ['required', 'string', 'min:10'],
            'province' => ['required', 'string'],
            'province_id' => ['nullable', 'integer'],
            'city' => ['required', 'string', 'min:2'],
            'city_id' => ['nullable', 'integer'],
            'zip' => ['required', 'string', 'min:4'],
            'courier' => ['required', 'string'],
            'courier_service' => ['required', 'string'],
            'shipping_fee' => ['required', 'integer', 'min:0'],
            'payment_method' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.id' => ['required', 'integer'],
            'items.*.name' => ['required', 'string'],
            'items.*.price' => ['required', 'integer', 'min:0'],
            'items.*.qty' => ['required', 'integer', 'min:1'],
            'items.*.icon' => ['nullable', 'string'],
            'items.*.img' => ['nullable', 'string'],
        ]);

        $subtotal = collect($validated['items'])->sum(fn ($i) => $i['price'] * $i['qty']);
        $shippingFee = (int) $validated['shipping_fee'];
        $total = $subtotal + $shippingFee;

        // Hitung total berat pesanan (gram)
        $defaultWeightPerItem = (int) config('rajaongkir.default_weight_per_item', 250);
        $minWeight = (int) config('rajaongkir.min_weight', 1000);
        $totalWeight = collect($validated['items'])->sum(fn ($i) => ((int) $i['qty']) * $defaultWeightPerItem);
        $totalWeight = max($totalWeight, $minWeight);

        $order = DB::transaction(function () use ($request, $validated, $subtotal, $shippingFee, $total, $totalWeight) {
            // --- CEK & KURANGI STOK PRODUK ---
            foreach ($validated['items'] as $item) {
                $product = Product::whereKey($item['id'])->lockForUpdate()->first();

                if (! $product) {
                    throw ValidationException::withMessages([
                        'items' => "Produk \"{$item['name']}\" tidak ditemukan.",
                    ]);
                }

                if ($product->stock < $item['qty']) {
                    throw ValidationException::withMessages([
                        'items' => "Stok \"{$product->name}\" tidak mencukupi. Sisa stok: {$product->stock}.",
                    ]);
                }
            }

            $order = Order::create([
                'user_id' => $request->user()->id,
                'order_number' => $this->generateOrderNumber(),
                'name' => $validated['name'],
                'phone' => $validated['phone'],
                'email' => $validated['email'],
                'address' => $validated['address'],
                'province' => $validated['province'],
                'province_id' => $validated['province_id'] ?? null,
                'city' => $validated['city'],
                'city_id' => $validated['city_id'] ?? null,
                'zip' => $validated['zip'],
                'courier' => strtoupper($validated['courier']),
                'courier_service' => $validated['courier_service'],
                'weight' => $totalWeight,
                'payment_method' => $validated['payment_method'] ?? 'Midtrans',
                'subtotal' => $subtotal,
                'shipping_fee' => $shippingFee,
                'total' => $total,
                'status' => 'pending',
                'payment_status' => 'pending',
            ]);

            foreach ($validated['items'] as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['id'],
                    'name' => $item['name'],
                    'price' => $item['price'],
                    'qty' => $item['qty'],
                    'icon' => $item['icon'] ?? null,
                    'image' => $item['img'] ?? null,
                ]);

                // Kurangi stok produk sesuai jumlah yang dipesan.
                Product::whereKey($item['id'])->decrement('stock', $item['qty']);
            }

            return $order;
        });

        // Jika bukan COD, generate Snap Token Midtrans
        $snapToken = null;
        if ($order->payment_method !== 'COD') {
            try {
                // Muat relasi items untuk detail transaksi Midtrans
                $order->load('items');
                $snapToken = $this->midtransService->createSnapToken($order);
                $order->update(['snap_token' => $snapToken]);
            } catch (Exception $e) {
                Log::error('Checkout Midtrans error: ' . $e->getMessage());
                return response()->json([
                    'message' => 'Gagal menghubungkan ke sistem pembayaran Midtrans: ' . $e->getMessage(),
                ], 500);
            }
        }

        return response()->json([
            'snap_token' => $snapToken,
            'order_number' => $order->order_number,
            'redirect' => route('checkout.success', $order->order_number),
        ]);
    }

    public function success(Order $order): View
    {
        abort_unless($order->user_id === auth()->id(), 403);

        return view('site.order-success', [
            'order' => $order->load('items'),
            'clientKey' => config('midtrans.client_key'),
            'snapUrl' => config('midtrans.snap_url'),
        ]);
    }

    private function generateOrderNumber(): string
    {
        do {
            $number = 'TRD-'.now()->format('Ymd').'-'.str_pad((string) random_int(0, 9999), 4, '0', STR_PAD_LEFT);
        } while (Order::where('order_number', $number)->exists());

        return $number;
    }
}
