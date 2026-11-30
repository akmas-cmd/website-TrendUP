<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class OrderHistorySeeder extends Seeder
{
    public function run(): void
    {
        $users = User::where('role', '!=', 'admin')->get();
        if ($users->isEmpty()) {
            $users = User::all();
        }

        $products = Product::all();

        if ($users->isEmpty() || $products->isEmpty()) {
            $this->command?->warn('Pastikan tabel users dan products sudah memiliki data sebelum menjalankan OrderHistorySeeder.');

            return;
        }

        $regularProducts = $products->filter(fn (Product $p) => $p->price > 0 && $p->price <= 10_000_000)->values();
        if ($regularProducts->isEmpty()) {
            $regularProducts = $products->filter(fn (Product $p) => $p->price > 0)->values();
        }

        $now = Carbon::now();
        $cities = [
            ['city' => 'Kota Malang', 'province' => 'Jawa Timur', 'zip' => '65111'],
            ['city' => 'Kota Surabaya', 'province' => 'Jawa Timur', 'zip' => '60241'],
            ['city' => 'Jakarta Selatan', 'province' => 'DKI Jakarta', 'zip' => '12190'],
            ['city' => 'Kota Bandung', 'province' => 'Jawa Barat', 'zip' => '40111'],
            ['city' => 'Kota Yogyakarta', 'province' => 'DI Yogyakarta', 'zip' => '55221'],
        ];
        $couriers = [
            ['courier' => 'jne', 'service' => 'REG', 'fee' => 20000],
            ['courier' => 'jne', 'service' => 'YES', 'fee' => 35000],
            ['courier' => 'tiki', 'service' => 'ONS', 'fee' => 28000],
            ['courier' => 'pos', 'service' => 'Reguler', 'fee' => 18000],
        ];
        $paymentMethods = ['transfer', 'midtrans', 'ewallet'];

        $batchTag = now()->format('ymdHis');
        $seq = 1;

        DB::transaction(function () use (
            $now,
            $users,
            $products,
            $regularProducts,
            $cities,
            $couriers,
            $paymentMethods,
            $batchTag,
            &$seq
        ) {
            // Hapus data seeder lama agar tidak menumpuk saat dijalankan ulang
            Order::where('order_number', 'like', 'ORD-HIST-%')->delete();

            // 1. 7 hari terakhir (Harian): tiap hari total <= Rp 25jt (target Rp 8jt - 14jt/hari)
            //    Total 7 hari ini otomatis menjadi ~Rp 56jt - 98jt (masuk rentang mingguan 50 - 100jt)
            for ($d = 0; $d < 7; $d++) {
                $dayTarget = random_int(8_000_000, 14_000_000);
                $ordersToday = random_int(1, 2);
                $remaining = $dayTarget;

                for ($i = 0; $i < $ordersToday; $i++) {
                    $isLast = ($i === $ordersToday - 1);
                    $orderTarget = $isLast ? $remaining : (int) round($remaining * random_int(40, 65) / 100);
                    $orderTarget = min($orderTarget, 24_500_000);
                    $remaining -= $orderTarget;

                    $createdAt = $now->copy()->subDays($d)->setTime(random_int(9, 21), random_int(0, 59), random_int(0, 59));
                    $this->createSeededOrder(
                        $createdAt,
                        $users->random(),
                        $regularProducts,
                        $orderTarget,
                        min(24_500_000, $orderTarget + 500_000),
                        $cities[array_rand($cities)],
                        $couriers[array_rand($couriers)],
                        $paymentMethods[array_rand($paymentMethods)],
                        sprintf('ORD-HIST-%s-%03d', $batchTag, $seq++)
                    );
                }
            }

            // 2. 3 minggu sebelumnya (Mingguan): masing-masing total Rp 50jt - 100jt (target Rp 55jt - 95jt/minggu)
            for ($w = 1; $w <= 3; $w++) {
                $weekTarget = random_int(55_000_000, 95_000_000);
                $ordersInWeek = random_int(5, 6);
                $remaining = $weekTarget;

                for ($i = 0; $i < $ordersInWeek; $i++) {
                    $isLast = ($i === $ordersInWeek - 1);
                    $orderTarget = $isLast
                        ? $remaining
                        : (int) round($remaining / ($ordersInWeek - $i) * (random_int(80, 120) / 100));
                    $remaining -= $orderTarget;

                    $dayOffset = ($w * 7) + ($i % 7);
                    $createdAt = $now->copy()->subDays($dayOffset)->setTime(random_int(9, 21), random_int(0, 59), random_int(0, 59));
                    $this->createSeededOrder(
                        $createdAt,
                        $users->random(),
                        $regularProducts,
                        $orderTarget,
                        $orderTarget + 2_000_000,
                        $cities[array_rand($cities)],
                        $couriers[array_rand($couriers)],
                        $paymentMethods[array_rand($paymentMethods)],
                        sprintf('ORD-HIST-%s-%03d', $batchTag, $seq++)
                    );
                }
            }

            // 3. 11 bulan sebelumnya (Bulanan): masing-masing di atas Rp 500jt (target Rp 520jt - 850jt/bulan)
            for ($m = 1; $m <= 11; $m++) {
                $monthStart = $now->copy()->subMonthsNoOverflow($m)->startOfMonth();
                $daysInMonth = $monthStart->daysInMonth;
                $monthTarget = random_int(520_000_000, 850_000_000);
                $ordersInMonth = random_int(5, 7);
                $remaining = $monthTarget;

                for ($i = 0; $i < $ordersInMonth; $i++) {
                    $isLast = ($i === $ordersInMonth - 1);
                    $orderTarget = $isLast
                        ? $remaining
                        : (int) round($remaining / ($ordersInMonth - $i) * (random_int(80, 120) / 100));
                    $remaining -= $orderTarget;

                    // Hindari menimpa hari yang sudah masuk rentang 4 minggu terakhir (28 hari terakhir)
                    $maxAllowedDay = $monthStart->copy()->addDays($daysInMonth - 1);
                    $fourWeeksCutoff = $now->copy()->subDays(28)->startOfDay();
                    if ($maxAllowedDay->gte($fourWeeksCutoff)) {
                        $maxAllowedDay = $fourWeeksCutoff->copy()->subDay();
                    }
                    if ($maxAllowedDay->lt($monthStart)) {
                        continue;
                    }

                    $maxDayIdx = $monthStart->diffInDays($maxAllowedDay);
                    $createdAt = $monthStart->copy()
                        ->addDays(random_int(0, $maxDayIdx))
                        ->setTime(random_int(9, 21), random_int(0, 59), random_int(0, 59));

                    $this->createSeededOrder(
                        $createdAt,
                        $users->random(),
                        $products,
                        $orderTarget,
                        $orderTarget + 25_000_000,
                        $cities[array_rand($cities)],
                        $couriers[array_rand($couriers)],
                        $paymentMethods[array_rand($paymentMethods)],
                        sprintf('ORD-HIST-%s-%03d', $batchTag, $seq++)
                    );
                }
            }
        });

        $totalCreated = $seq - 1;
        $this->command?->info("Berhasil membuat {$totalCreated} transaksi historis selesai sesuai target harian/mingguan/bulanan.");
    }

    private function createSeededOrder(
        Carbon $createdAt,
        User $user,
        Collection $productPool,
        int $targetTotal,
        int $hardMaxTotal,
        array $location,
        array $shipping,
        string $paymentMethod,
        string $orderNumber
    ): void {
        $shippingFee = (int) $shipping['fee'];
        $targetSubtotal = max(100_000, $targetTotal - $shippingFee);
        $maxSubtotal = max($targetSubtotal, $hardMaxTotal - $shippingFee);

        $itemsMap = [];
        $subtotal = 0;
        $safety = 0;

        while ($subtotal < $targetSubtotal && $safety < 60) {
            $safety++;
            $candidates = $productPool->filter(fn (Product $p) => ($subtotal + $p->price) <= $maxSubtotal);
            if ($candidates->isEmpty()) {
                break;
            }

            $remainingBudget = $targetSubtotal - $subtotal;
            $highValueCandidates = $remainingBudget >= 50_000_000
                ? $candidates->filter(fn (Product $p) => $p->price >= 1_000_000)
                : collect();

            /** @var Product $product */
            $product = $highValueCandidates->isNotEmpty()
                ? $highValueCandidates->random()
                : $candidates->random();

            $maxQtyByCap = (int) floor(($maxSubtotal - $subtotal) / max(1, $product->price));
            $desiredQty = max(1, (int) ceil($remainingBudget / max(1, $product->price)));
            $qty = min($desiredQty, max(1, min($maxQtyByCap, 25)));

            if ($qty <= 0 || ($subtotal + ($product->price * $qty)) > $maxSubtotal) {
                break;
            }

            $subtotal += (int) $product->price * $qty;

            if (isset($itemsMap[$product->id])) {
                $itemsMap[$product->id]['qty'] += $qty;
            } else {
                $itemsMap[$product->id] = [
                    'product_id' => $product->id,
                    'name' => $product->name,
                    'price' => (int) $product->price,
                    'qty' => $qty,
                    'icon' => $product->icon,
                    'image' => $product->image,
                ];
            }
        }

        if (empty($itemsMap)) {
            /** @var Product $fallback */
            $fallback = $productPool->sortBy('price')->first();
            $itemsMap[$fallback->id] = [
                'product_id' => $fallback->id,
                'name' => $fallback->name,
                'price' => (int) $fallback->price,
                'qty' => 1,
                'icon' => $fallback->icon,
                'image' => $fallback->image,
            ];
            $subtotal = (int) $fallback->price;
        }

        $order = new Order([
            'user_id' => $user->id,
            'order_number' => $orderNumber,
            'name' => $user->name,
            'phone' => $user->phone ?? '081234567890',
            'email' => $user->email,
            'address' => $user->address ?? 'Jl. Soekarno Hatta No. 10',
            'province' => $location['province'],
            'city' => $location['city'],
            'zip' => $location['zip'],
            'payment_method' => $paymentMethod,
            'subtotal' => $subtotal,
            'shipping_fee' => $shippingFee,
            'courier' => $shipping['courier'],
            'courier_service' => $shipping['service'],
            'weight' => 1000,
            'total' => $subtotal + $shippingFee,
            'status' => 'completed',
            'payment_status' => 'paid',
        ]);
        $order->timestamps = false;
        $order->created_at = $createdAt;
        $order->updated_at = $createdAt;
        $order->save();

        foreach ($itemsMap as $itemData) {
            $item = new OrderItem(array_merge($itemData, [
                'order_id' => $order->id,
            ]));
            $item->timestamps = false;
            $item->created_at = $createdAt;
            $item->updated_at = $createdAt;
            $item->save();
        }
    }
}
