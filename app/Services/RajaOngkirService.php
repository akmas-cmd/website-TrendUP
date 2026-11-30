<?php

namespace App\Services;

use App\Models\Setting;
use Exception;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class RajaOngkirService
{
    protected string $apiKey;
    protected string $package;
    protected string $baseUrl;
    protected int $originCityId;
    protected string $originCityName;

    public function __construct()
    {
        $this->apiKey = (string) (Setting::get('rajaongkir_api_key') ?: config('rajaongkir.api_key', ''));
        $this->package = (string) (Setting::get('rajaongkir_package') ?: config('rajaongkir.package', 'starter'));
        $this->baseUrl = match ($this->package) {
            'basic' => 'https://api.rajaongkir.com/basic/',
            'pro' => 'https://pro.rajaongkir.com/api/',
            default => 'https://api.rajaongkir.com/starter/',
        };
        $this->originCityId = (int) (Setting::get('rajaongkir_origin_city_id') ?: config('rajaongkir.origin_city_id', 256));
        $this->originCityName = (string) (Setting::get('rajaongkir_origin_city_name') ?: config('rajaongkir.origin_city_name', 'Kota Malang'));
    }

    public function getOriginCityId(): int
    {
        return $this->originCityId;
    }

    public function getOriginCityName(): string
    {
        return $this->originCityName;
    }

    public function isConfigured(): bool
    {
        return ! empty($this->apiKey);
    }

    /**
     * Mengambil daftar seluruh provinsi di Indonesia.
     * Menggunakan cache 7 hari agar hemat kuota API.
     */
    public function getProvinces(): array
    {
        return Cache::remember('rajaongkir_provinces', 60 * 60 * 24 * 7, function () {
            if ($this->isConfigured()) {
                try {
                    $response = Http::withoutVerifying()
                        ->timeout(5)
                        ->withHeaders(['key' => $this->apiKey])
                        ->get($this->baseUrl . 'province');

                    if ($response->successful()) {
                        $data = $response->json();
                        $results = $data['rajaongkir']['results'] ?? [];
                        if (! empty($results)) {
                            return array_map(function ($p) {
                                return [
                                    'id' => (int) $p['province_id'],
                                    'name' => $p['province'],
                                ];
                            }, $results);
                        }
                    } else {
                        Log::warning('RajaOngkir getProvinces API returned error: ' . $response->body());
                    }
                } catch (Exception $e) {
                    Log::warning('RajaOngkir getProvinces connection failed: ' . $e->getMessage());
                }
            }

            // Fallback list resmi RajaOngkir (34 provinsi)
            return $this->fallbackProvinces();
        });
    }

    /**
     * Mengambil daftar kota/kabupaten berdasarkan ID provinsi.
     */
    public function getCities(int $provinceId): array
    {
        return Cache::remember("rajaongkir_cities_{$provinceId}", 60 * 60 * 24 * 7, function () use ($provinceId) {
            if ($this->isConfigured()) {
                try {
                    $response = Http::withoutVerifying()
                        ->timeout(5)
                        ->withHeaders(['key' => $this->apiKey])
                        ->get($this->baseUrl . 'city', [
                            'province' => $provinceId,
                        ]);

                    if ($response->successful()) {
                        $data = $response->json();
                        $results = $data['rajaongkir']['results'] ?? [];
                        if (! empty($results)) {
                            return array_map(function ($c) {
                                return [
                                    'id' => (int) $c['city_id'],
                                    'province_id' => (int) $c['province_id'],
                                    'province' => $c['province'],
                                    'type' => $c['type'],
                                    'name' => $c['type'] . ' ' . $c['city_name'],
                                    'city_name' => $c['city_name'],
                                    'postal_code' => $c['postal_code'] ?? '',
                                ];
                            }, $results);
                        }
                    } else {
                        Log::warning("RajaOngkir getCities({$provinceId}) API error: " . $response->body());
                    }
                } catch (Exception $e) {
                    Log::warning("RajaOngkir getCities({$provinceId}) connection failed: " . $e->getMessage());
                }
            }

            // Fallback kota untuk provinsi yang dipilih
            return $this->fallbackCities($provinceId);
        });
    }

    /**
     * Menghitung ongkir dari kota asal ke kota tujuan untuk kurir tertentu.
     *
     * @param int $destinationCityId ID kota tujuan
     * @param int $weightInGrams Berat dalam gram (min. 1000g)
     * @param string $courier Kode kurir: 'jne', 'pos', 'tiki'
     * @return array Daftar opsi layanan kurir beserta tarif dan estimasi
     */
    public function calculateCost(int $destinationCityId, int $weightInGrams, string $courier): array
    {
        $courier = strtolower(trim($courier));
        $validCouriers = array_keys(config('rajaongkir.couriers', ['jne' => 'JNE', 'pos' => 'POS', 'tiki' => 'TIKI']));
        if (! in_array($courier, $validCouriers)) {
            $courier = 'jne';
        }

        $minWeight = (int) config('rajaongkir.min_weight', 1000);
        $weight = max($weightInGrams, $minWeight);

        if ($this->isConfigured()) {
            try {
                $response = Http::withoutVerifying()
                    ->timeout(5)
                    ->asForm()
                    ->withHeaders(['key' => $this->apiKey])
                    ->post($this->baseUrl . 'cost', [
                        'origin' => $this->originCityId,
                        'destination' => $destinationCityId,
                        'weight' => $weight,
                        'courier' => $courier,
                    ]);

                if ($response->successful()) {
                    $data = $response->json();
                    $courierResults = $data['rajaongkir']['results'][0] ?? null;

                    if ($courierResults && ! empty($courierResults['costs'])) {
                        $courierName = $courierResults['name'] ?? strtoupper($courier);
                        $formattedCosts = [];

                        foreach ($courierResults['costs'] as $costItem) {
                            $firstCost = $costItem['cost'][0] ?? null;
                            if ($firstCost && isset($firstCost['value'])) {
                                $etd = $firstCost['etd'] ?? '-';
                                if ($etd !== '-' && ! str_contains(strtolower($etd), 'hari')) {
                                    $etd .= ' hari';
                                }

                                $formattedCosts[] = [
                                    'courier' => $courier,
                                    'courier_name' => $courierName,
                                    'service' => $costItem['service'],
                                    'description' => $costItem['description'] ?? $costItem['service'],
                                    'cost' => (int) $firstCost['value'],
                                    'etd' => $etd,
                                    'label' => "{$courierName} - {$costItem['service']} (" . ($firstCost['value'] > 0 ? 'Rp ' . number_format($firstCost['value'], 0, ',', '.') : 'Gratis') . ", {$etd})",
                                ];
                            }
                        }

                        if (! empty($formattedCosts)) {
                            return $formattedCosts;
                        }
                    }
                } else {
                    Log::warning("RajaOngkir cost API error (dest: {$destinationCityId}, courier: {$courier}): " . $response->body());
                }
            } catch (Exception $e) {
                Log::warning("RajaOngkir cost calculation failed: " . $e->getMessage());
            }
        }

        // Fallback realistis bila API key belum diset atau ada gangguan jaringan
        return $this->fallbackCosts($destinationCityId, $weight, $courier);
    }

    /**
     * Fallback 34 provinsi standar RajaOngkir.
     */
    private function fallbackProvinces(): array
    {
        return [
            ['id' => 1, 'name' => 'Bali'],
            ['id' => 2, 'name' => 'Bangka Belitung'],
            ['id' => 3, 'name' => 'Banten'],
            ['id' => 4, 'name' => 'Bengkulu'],
            ['id' => 5, 'name' => 'DI Yogyakarta'],
            ['id' => 6, 'name' => 'DKI Jakarta'],
            ['id' => 7, 'name' => 'Gorontalo'],
            ['id' => 8, 'name' => 'Jambi'],
            ['id' => 9, 'name' => 'Jawa Barat'],
            ['id' => 10, 'name' => 'Jawa Tengah'],
            ['id' => 11, 'name' => 'Jawa Timur'],
            ['id' => 12, 'name' => 'Kalimantan Barat'],
            ['id' => 13, 'name' => 'Kalimantan Selatan'],
            ['id' => 14, 'name' => 'Kalimantan Tengah'],
            ['id' => 15, 'name' => 'Kalimantan Timur'],
            ['id' => 16, 'name' => 'Kalimantan Utara'],
            ['id' => 17, 'name' => 'Kepulauan Riau'],
            ['id' => 18, 'name' => 'Lampung'],
            ['id' => 19, 'name' => 'Maluku'],
            ['id' => 20, 'name' => 'Maluku Utara'],
            ['id' => 21, 'name' => 'Nanggroe Aceh Darussalam (NAD)'],
            ['id' => 22, 'name' => 'Nusa Tenggara Barat (NTB)'],
            ['id' => 23, 'name' => 'Nusa Tenggara Timur (NTT)'],
            ['id' => 24, 'name' => 'Papua'],
            ['id' => 25, 'name' => 'Papua Barat'],
            ['id' => 26, 'name' => 'Riau'],
            ['id' => 27, 'name' => 'Sulawesi Barat'],
            ['id' => 28, 'name' => 'Sulawesi Selatan'],
            ['id' => 29, 'name' => 'Sulawesi Tengah'],
            ['id' => 30, 'name' => 'Sulawesi Tenggara'],
            ['id' => 31, 'name' => 'Sulawesi Utara'],
            ['id' => 32, 'name' => 'Sumatera Barat'],
            ['id' => 33, 'name' => 'Sumatera Selatan'],
            ['id' => 34, 'name' => 'Sumatera Utara'],
        ];
    }

    /**
     * Fallback kota/kabupaten dengan ID resmi RajaOngkir.
     */
    private function fallbackCities(int $provinceId): array
    {
        $allCities = [
            // Jawa Timur (11)
            11 => [
                ['id' => 256, 'type' => 'Kota', 'name' => 'Kota Malang', 'city_name' => 'Malang', 'postal_code' => '65112'],
                ['id' => 255, 'type' => 'Kabupaten', 'name' => 'Kabupaten Malang', 'city_name' => 'Malang', 'postal_code' => '65163'],
                ['id' => 444, 'type' => 'Kota', 'name' => 'Kota Surabaya', 'city_name' => 'Surabaya', 'postal_code' => '60119'],
                ['id' => 419, 'type' => 'Kabupaten', 'name' => 'Kabupaten Sidoarjo', 'city_name' => 'Sidoarjo', 'postal_code' => '61219'],
                ['id' => 74,  'type' => 'Kota', 'name' => 'Kota Blitar', 'city_name' => 'Blitar', 'postal_code' => '66124'],
                ['id' => 75,  'type' => 'Kabupaten', 'name' => 'Kabupaten Blitar', 'city_name' => 'Blitar', 'postal_code' => '66171'],
                ['id' => 178, 'type' => 'Kota', 'name' => 'Kota Kediri', 'city_name' => 'Kediri', 'postal_code' => '64125'],
                ['id' => 179, 'type' => 'Kabupaten', 'name' => 'Kabupaten Kediri', 'city_name' => 'Kediri', 'postal_code' => '64184'],
                ['id' => 58,  'type' => 'Kota', 'name' => 'Kota Batu', 'city_name' => 'Batu', 'postal_code' => '65311'],
                ['id' => 344, 'type' => 'Kota', 'name' => 'Kota Pasuruan', 'city_name' => 'Pasuruan', 'postal_code' => '67118'],
                ['id' => 345, 'type' => 'Kabupaten', 'name' => 'Kabupaten Pasuruan', 'city_name' => 'Pasuruan', 'postal_code' => '67153'],
                ['id' => 364, 'type' => 'Kota', 'name' => 'Kota Probolinggo', 'city_name' => 'Probolinggo', 'postal_code' => '67215'],
                ['id' => 247, 'type' => 'Kota', 'name' => 'Kota Madiun', 'city_name' => 'Madiun', 'postal_code' => '63122'],
                ['id' => 160, 'type' => 'Kabupaten', 'name' => 'Kabupaten Jember', 'city_name' => 'Jember', 'postal_code' => '68113'],
                ['id' => 42,  'type' => 'Kabupaten', 'name' => 'Kabupaten Banyuwangi', 'city_name' => 'Banyuwangi', 'postal_code' => '68416'],
                ['id' => 133, 'type' => 'Kabupaten', 'name' => 'Kabupaten Gresik', 'city_name' => 'Gresik', 'postal_code' => '61115'],
                ['id' => 289, 'type' => 'Kota', 'name' => 'Kota Mojokerto', 'city_name' => 'Mojokerto', 'postal_code' => '61316'],
                ['id' => 290, 'type' => 'Kabupaten', 'name' => 'Kabupaten Mojokerto', 'city_name' => 'Mojokerto', 'postal_code' => '61382'],
            ],
            // DKI Jakarta (6)
            6 => [
                ['id' => 151, 'type' => 'Kota', 'name' => 'Kota Jakarta Barat', 'city_name' => 'Jakarta Barat', 'postal_code' => '11220'],
                ['id' => 152, 'type' => 'Kota', 'name' => 'Kota Jakarta Pusat', 'city_name' => 'Jakarta Pusat', 'postal_code' => '10540'],
                ['id' => 153, 'type' => 'Kota', 'name' => 'Kota Jakarta Selatan', 'city_name' => 'Jakarta Selatan', 'postal_code' => '12120'],
                ['id' => 154, 'type' => 'Kota', 'name' => 'Kota Jakarta Timur', 'city_name' => 'Jakarta Timur', 'postal_code' => '13330'],
                ['id' => 155, 'type' => 'Kota', 'name' => 'Kota Jakarta Utara', 'city_name' => 'Jakarta Utara', 'postal_code' => '14140'],
                ['id' => 150, 'type' => 'Kabupaten', 'name' => 'Kabupaten Kepulauan Seribu', 'city_name' => 'Kepulauan Seribu', 'postal_code' => '14550'],
            ],
            // Jawa Barat (9)
            9 => [
                ['id' => 22,  'type' => 'Kota', 'name' => 'Kota Bandung', 'city_name' => 'Bandung', 'postal_code' => '40111'],
                ['id' => 23,  'type' => 'Kabupaten', 'name' => 'Kabupaten Bandung', 'city_name' => 'Bandung', 'postal_code' => '40311'],
                ['id' => 78,  'type' => 'Kota', 'name' => 'Kota Bogor', 'city_name' => 'Bogor', 'postal_code' => '16119'],
                ['id' => 79,  'type' => 'Kabupaten', 'name' => 'Kabupaten Bogor', 'city_name' => 'Bogor', 'postal_code' => '16911'],
                ['id' => 54,  'type' => 'Kota', 'name' => 'Kota Bekasi', 'city_name' => 'Bekasi', 'postal_code' => '17121'],
                ['id' => 55,  'type' => 'Kabupaten', 'name' => 'Kabupaten Bekasi', 'city_name' => 'Bekasi', 'postal_code' => '17837'],
                ['id' => 115, 'type' => 'Kota', 'name' => 'Kota Depok', 'city_name' => 'Depok', 'postal_code' => '16416'],
                ['id' => 108, 'type' => 'Kota', 'name' => 'Kota Cirebon', 'city_name' => 'Cirebon', 'postal_code' => '45116'],
                ['id' => 107, 'type' => 'Kota', 'name' => 'Kota Cimahi', 'city_name' => 'Cimahi', 'postal_code' => '40512'],
                ['id' => 468, 'type' => 'Kota', 'name' => 'Kota Tasikmalaya', 'city_name' => 'Tasikmalaya', 'postal_code' => '46116'],
                ['id' => 440, 'type' => 'Kota', 'name' => 'Kota Sukabumi', 'city_name' => 'Sukabumi', 'postal_code' => '43114'],
            ],
            // Jawa Tengah (10)
            10 => [
                ['id' => 399, 'type' => 'Kota', 'name' => 'Kota Semarang', 'city_name' => 'Semarang', 'postal_code' => '50135'],
                ['id' => 400, 'type' => 'Kabupaten', 'name' => 'Kabupaten Semarang', 'city_name' => 'Semarang', 'postal_code' => '50511'],
                ['id' => 427, 'type' => 'Kota', 'name' => 'Kota Surakarta (Solo)', 'city_name' => 'Surakarta', 'postal_code' => '57113'],
                ['id' => 249, 'type' => 'Kota', 'name' => 'Kota Magelang', 'city_name' => 'Magelang', 'postal_code' => '56133'],
                ['id' => 349, 'type' => 'Kota', 'name' => 'Kota Pekalongan', 'city_name' => 'Pekalongan', 'postal_code' => '51122'],
                ['id' => 473, 'type' => 'Kota', 'name' => 'Kota Tegal', 'city_name' => 'Tegal', 'postal_code' => '52114'],
                ['id' => 41,  'type' => 'Kabupaten', 'name' => 'Kabupaten Banyumas', 'city_name' => 'Banyumas', 'postal_code' => '53114'],
                ['id' => 196, 'type' => 'Kabupaten', 'name' => 'Kabupaten Kudus', 'city_name' => 'Kudus', 'postal_code' => '59311'],
            ],
            // DI Yogyakarta (5)
            5 => [
                ['id' => 501, 'type' => 'Kota', 'name' => 'Kota Yogyakarta', 'city_name' => 'Yogyakarta', 'postal_code' => '55111'],
                ['id' => 419, 'type' => 'Kabupaten', 'name' => 'Kabupaten Sleman', 'city_name' => 'Sleman', 'postal_code' => '55513'],
                ['id' => 39,  'type' => 'Kabupaten', 'name' => 'Kabupaten Bantul', 'city_name' => 'Bantul', 'postal_code' => '55715'],
                ['id' => 135, 'type' => 'Kabupaten', 'name' => 'Kabupaten Gunungkidul', 'city_name' => 'Gunung Kidul', 'postal_code' => '55812'],
                ['id' => 210, 'type' => 'Kabupaten', 'name' => 'Kabupaten Kulon Progo', 'city_name' => 'Kulon Progo', 'postal_code' => '55611'],
            ],
            // Banten (3)
            3 => [
                ['id' => 455, 'type' => 'Kota', 'name' => 'Kota Tangerang', 'city_name' => 'Tangerang', 'postal_code' => '15111'],
                ['id' => 457, 'type' => 'Kota', 'name' => 'Kota Tangerang Selatan', 'city_name' => 'Tangerang Selatan', 'postal_code' => '15332'],
                ['id' => 456, 'type' => 'Kabupaten', 'name' => 'Kabupaten Tangerang', 'city_name' => 'Tangerang', 'postal_code' => '15914'],
                ['id' => 402, 'type' => 'Kota', 'name' => 'Kota Serang', 'city_name' => 'Serang', 'postal_code' => '42111'],
                ['id' => 106, 'type' => 'Kota', 'name' => 'Kota Cilegon', 'city_name' => 'Cilegon', 'postal_code' => '42417'],
            ],
            // Bali (1)
            1 => [
                ['id' => 114, 'type' => 'Kota', 'name' => 'Kota Denpasar', 'city_name' => 'Denpasar', 'postal_code' => '80227'],
                ['id' => 17,  'type' => 'Kabupaten', 'name' => 'Kabupaten Badung', 'city_name' => 'Badung', 'postal_code' => '80351'],
                ['id' => 161, 'type' => 'Kabupaten', 'name' => 'Kabupaten Gianyar', 'city_name' => 'Gianyar', 'postal_code' => '80511'],
                ['id' => 447, 'type' => 'Kabupaten', 'name' => 'Kabupaten Tabanan', 'city_name' => 'Tabanan', 'postal_code' => '82119'],
                ['id' => 81,  'type' => 'Kabupaten', 'name' => 'Kabupaten Buleleng', 'city_name' => 'Buleleng', 'postal_code' => '81111'],
            ],
            // Sumatera Utara (34)
            34 => [
                ['id' => 278, 'type' => 'Kota', 'name' => 'Kota Medan', 'city_name' => 'Medan', 'postal_code' => '20111'],
                ['id' => 116, 'type' => 'Kota', 'name' => 'Kota Binjai', 'city_name' => 'Binjai', 'postal_code' => '20712'],
                ['id' => 334, 'type' => 'Kota', 'name' => 'Kota Pematang Siantar', 'city_name' => 'Pematang Siantar', 'postal_code' => '21122'],
            ],
            // Sumatera Barat (32)
            32 => [
                ['id' => 318, 'type' => 'Kota', 'name' => 'Kota Padang', 'city_name' => 'Padang', 'postal_code' => '25112'],
                ['id' => 93,  'type' => 'Kota', 'name' => 'Kota Bukittinggi', 'city_name' => 'Bukittinggi', 'postal_code' => '26115'],
            ],
            // Riau (26)
            26 => [
                ['id' => 350, 'type' => 'Kota', 'name' => 'Kota Pekanbaru', 'city_name' => 'Pekanbaru', 'postal_code' => '28112'],
                ['id' => 120, 'type' => 'Kota', 'name' => 'Kota Dumai', 'city_name' => 'Dumai', 'postal_code' => '28811'],
            ],
            // Kepulauan Riau (17)
            17 => [
                ['id' => 48,  'type' => 'Kota', 'name' => 'Kota Batam', 'city_name' => 'Batam', 'postal_code' => '29432'],
                ['id' => 460, 'type' => 'Kota', 'name' => 'Kota Tanjung Pinang', 'city_name' => 'Tanjung Pinang', 'postal_code' => '29111'],
            ],
            // Sumatera Selatan (33)
            33 => [
                ['id' => 327, 'type' => 'Kota', 'name' => 'Kota Palembang', 'city_name' => 'Palembang', 'postal_code' => '30111'],
            ],
            // Lampung (18)
            18 => [
                ['id' => 21,  'type' => 'Kota', 'name' => 'Kota Bandar Lampung', 'city_name' => 'Bandar Lampung', 'postal_code' => '35112'],
            ],
            // Sulawesi Selatan (28)
            28 => [
                ['id' => 254, 'type' => 'Kota', 'name' => 'Kota Makassar', 'city_name' => 'Makassar', 'postal_code' => '90111'],
            ],
            // Kalimantan Timur (15)
            15 => [
                ['id' => 387, 'type' => 'Kota', 'name' => 'Kota Samarinda', 'city_name' => 'Samarinda', 'postal_code' => '75111'],
                ['id' => 19,  'type' => 'Kota', 'name' => 'Kota Balikpapan', 'city_name' => 'Balikpapan', 'postal_code' => '76111'],
            ],
            // Kalimantan Barat (12)
            12 => [
                ['id' => 365, 'type' => 'Kota', 'name' => 'Kota Pontianak', 'city_name' => 'Pontianak', 'postal_code' => '78112'],
            ],
            // Kalimantan Selatan (13)
            13 => [
                ['id' => 272, 'type' => 'Kota', 'name' => 'Kota Banjarmasin', 'city_name' => 'Banjarmasin', 'postal_code' => '70111'],
            ],
        ];

        $cities = $allCities[$provinceId] ?? [
            ['id' => $provinceId * 10 + 1, 'type' => 'Kota', 'name' => 'Kota Pusat Wilayah', 'city_name' => 'Pusat Wilayah', 'postal_code' => '10000'],
        ];

        return array_map(function ($c) use ($provinceId) {
            $c['province_id'] = $provinceId;
            return $c;
        }, $cities);
    }

    /**
     * Fallback perhitungan ongkir jika API key belum aktif atau offline.
     */
    private function fallbackCosts(int $destinationCityId, int $weight, string $courier): array
    {
        // Hitung pengali berat (per kg atau pecahan)
        $weightMultiplier = max(1, ceil($weight / 1000));

        // Estimasi tarif dasar dari Malang (256)
        if ($destinationCityId === 256 || $destinationCityId === 255) {
            // Sesama Malang (Lokal)
            $baseCost = 9000;
            $etdDays = '1-2';
        } elseif (in_array($destinationCityId, [444, 419, 74, 75, 178, 179, 58, 344, 345, 364, 247, 160, 42, 133, 289, 290])) {
            // Jawa Timur
            $baseCost = 14000;
            $etdDays = '1-3';
        } elseif (in_array($destinationCityId, [151, 152, 153, 154, 155, 22, 23, 78, 79, 54, 55, 115, 108, 107, 399, 400, 427, 249, 349, 473, 501, 419, 455, 457, 456, 402, 106])) {
            // Pulau Jawa & DIY
            $baseCost = 21000;
            $etdDays = '2-4';
        } elseif (in_array($destinationCityId, [114, 17, 161, 447, 81])) {
            // Bali
            $baseCost = 26000;
            $etdDays = '2-3';
        } else {
            // Luar Jawa
            $baseCost = 38000;
            $etdDays = '3-5';
        }

        $courierName = match ($courier) {
            'pos' => 'POS Indonesia',
            'tiki' => 'TIKI',
            default => 'JNE Express',
        };

        if ($courier === 'jne') {
            return [
                [
                    'courier' => 'jne',
                    'courier_name' => 'JNE Express',
                    'service' => 'OKE',
                    'description' => 'Ongkos Kirim Ekonomis',
                    'cost' => (int) round(($baseCost * 0.85) * $weightMultiplier, -3),
                    'etd' => '3-5 hari',
                    'label' => "JNE - OKE (Rp " . number_format((int) round(($baseCost * 0.85) * $weightMultiplier, -3), 0, ',', '.') . ", 3-5 hari)",
                ],
                [
                    'courier' => 'jne',
                    'courier_name' => 'JNE Express',
                    'service' => 'REG',
                    'description' => 'Layanan Reguler',
                    'cost' => (int) round($baseCost * $weightMultiplier, -3),
                    'etd' => $etdDays . ' hari',
                    'label' => "JNE - REG (Rp " . number_format((int) round($baseCost * $weightMultiplier, -3), 0, ',', '.') . ", {$etdDays} hari)",
                ],
                [
                    'courier' => 'jne',
                    'courier_name' => 'JNE Express',
                    'service' => 'YES',
                    'description' => 'Yakin Esok Sampai',
                    'cost' => (int) round(($baseCost * 1.6) * $weightMultiplier, -3),
                    'etd' => '1-2 hari',
                    'label' => "JNE - YES (Rp " . number_format((int) round(($baseCost * 1.6) * $weightMultiplier, -3), 0, ',', '.') . ", 1-2 hari)",
                ],
            ];
        }

        if ($courier === 'pos') {
            return [
                [
                    'courier' => 'pos',
                    'courier_name' => 'POS Indonesia',
                    'service' => 'Pos Reguler',
                    'description' => 'Pos Reguler Domestik',
                    'cost' => (int) round(($baseCost * 0.9) * $weightMultiplier, -3),
                    'etd' => '2-4 hari',
                    'label' => "POS - Reguler (Rp " . number_format((int) round(($baseCost * 0.9) * $weightMultiplier, -3), 0, ',', '.') . ", 2-4 hari)",
                ],
                [
                    'courier' => 'pos',
                    'courier_name' => 'POS Indonesia',
                    'service' => 'Pos Nextday',
                    'description' => 'Pos Nextday Domestik',
                    'cost' => (int) round(($baseCost * 1.5) * $weightMultiplier, -3),
                    'etd' => '1 hari',
                    'label' => "POS - Nextday (Rp " . number_format((int) round(($baseCost * 1.5) * $weightMultiplier, -3), 0, ',', '.') . ", 1 hari)",
                ],
            ];
        }

        // TIKI
        return [
            [
                'courier' => 'tiki',
                'courier_name' => 'TIKI',
                'service' => 'ECO',
                'description' => 'Economy Service',
                'cost' => (int) round(($baseCost * 0.85) * $weightMultiplier, -3),
                'etd' => '3-5 hari',
                'label' => "TIKI - ECO (Rp " . number_format((int) round(($baseCost * 0.85) * $weightMultiplier, -3), 0, ',', '.') . ", 3-5 hari)",
            ],
            [
                'courier' => 'tiki',
                'courier_name' => 'TIKI',
                'service' => 'REG',
                'description' => 'Regular Service',
                'cost' => (int) round($baseCost * $weightMultiplier, -3),
                'etd' => $etdDays . ' hari',
                'label' => "TIKI - REG (Rp " . number_format((int) round($baseCost * $weightMultiplier, -3), 0, ',', '.') . ", {$etdDays} hari)",
            ],
            [
                'courier' => 'tiki',
                'courier_name' => 'TIKI',
                'service' => 'ONS',
                'description' => 'Over Night Services',
                'cost' => (int) round(($baseCost * 1.55) * $weightMultiplier, -3),
                'etd' => '1 hari',
                'label' => "TIKI - ONS (Rp " . number_format((int) round(($baseCost * 1.55) * $weightMultiplier, -3), 0, ',', '.') . ", 1 hari)",
            ],
        ];
    }
}
