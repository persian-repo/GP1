<?php

namespace App\Services\Shipping;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ShippingCostService
{
    /**
     * محاسبه هزینه ارسال
     *
     * @param float      $destLat     عرض جغرافیایی
     * @param float      $destLng     طول جغرافیایی
     * @param int|null   $weightGrams وزن کل سبد (گرم) — برای برون‌شهری
     */
    public function calculate(float $destLat, float $destLng, ?int $weightGrams = null): array
    {
        $distanceKm = $this->fetchDistanceKm($destLat, $destLng);

        if ($distanceKm === null) {
            return $this->fallbackResult();
        }

        $maxIntra = (float) config('shipping.intra_city.max_km', 30);

        if ($distanceKm <= $maxIntra) {
            return $this->calculateIntraCity($distanceKm);
        }

        return $this->calculateInterCityPost($weightGrams);
    }

    /* ═══════════════════════════════════════════
       درون‌شهری — پلکانی
       ═══════════════════════════════════════════ */
    protected function calculateIntraCity(float $distanceKm): array
    {
        $baseFee  = (int) config('shipping.intra_city.base_fee', 80000);
        $bands    = config('shipping.intra_city.bands', []);
        $maxCost  = (int) config('shipping.intra_city.max_cost', 400000);

        $total     = $baseFee;
        $breakdown = ['base_fee' => $baseFee];
        $lastMax   = 0;

        foreach ($bands as $band) {
            $bandMax = (float) $band['max_km'];
            $rate    = (int) $band['per_km'];

            // بازه اول: پایه (per_km = 0) → اضافه نمی‌شود
            if ($rate === 0) {
                $lastMax = $bandMax;
                continue;
            }

            if ($distanceKm <= $lastMax) {
                break;
            }

            $kmInBand = min($distanceKm, $bandMax) - $lastMax;
            if ($kmInBand > 0) {
                $bandCost = $kmInBand * $rate;
                $total   += $bandCost;

                $breakdown["band_{$lastMax}-{$bandMax}"] = [
                    'km'     => round($kmInBand, 2),
                    'per_km' => $rate,
                    'cost'   => (int) round($bandCost),
                ];
            }

            $lastMax = $bandMax;
        }

        $total = (int) round($total);

        if ($total > $maxCost) {
            $total = $maxCost;
            $breakdown['cap_applied'] = $maxCost;
        }

        return [
            'cost'         => $total,
            'distance_km'  => round($distanceKm, 2),
            'duration_min' => null,
            'type'         => 'intra_city',
            'breakdown'    => $breakdown,
            'error'        => false,
        ];
    }

    /* ═══════════════════════════════════════════
       برون‌شهری — پست پیشتاز (وزن‌محور)
       ═══════════════════════════════════════════ */
    protected function calculateInterCityPost(?int $weightGrams): array
    {
        $cfg            = config('shipping.inter_city');
        $baseFee        = (int) ($cfg['base_fee'] ?? 60000);
        $baseWeight     = (int) ($cfg['base_weight_g'] ?? 500);
        $perKgFee       = (int) ($cfg['per_kg_fee'] ?? 25000);
        $maxCost        = (int) ($cfg['max_cost'] ?? 400000);
        $defaultWeight  = (int) ($cfg['default_weight_g'] ?? 500);

        $weight = $weightGrams ?? $defaultWeight;
        $weight = max($weight, 100); // حداقل ۱۰۰ گرم

        $total = $baseFee;

        if ($weight > $baseWeight) {
            $extraGrams = $weight - $baseWeight;
            $extraKg    = (int) ceil($extraGrams / 1000); // هر کیلوی شروع‌شده
            $total     += $extraKg * $perKgFee;
        }

        if ($total > $maxCost) {
            $total = $maxCost;
        }

        return [
            'cost'         => (int) $total,
            'distance_km'  => null,        // پست فاصله‌محور نیست
            'duration_min' => null,
            'type'         => 'inter_city_post',
            'breakdown'    => [
                'base_fee'    => $baseFee,
                'base_weight' => $baseWeight,
                'weight_g'    => $weight,
                'extra_kg'    => max(0, (int) ceil(($weight - $baseWeight) / 1000)),
                'per_kg_fee'  => $perKgFee,
            ],
            'error'        => false,
        ];
    }

    /* ═══════════════════════════════════════════
       Distance Matrix — نشان
       ═══════════════════════════════════════════ */
    protected function fetchDistanceKm(float $destLat, float $destLng): ?float
    {
        $originLat = (float) config('shipping.warehouse.latitude');
        $originLng = (float) config('shipping.warehouse.longitude');
        $apiKey    = config('services.neshan.key');

        if (!$apiKey) {
            Log::warning('Neshan API key missing.');
            return null;
        }

        try {
            $response = Http::withHeaders(['Api-Key' => $apiKey])
                ->timeout(8)
                ->get('https://api.neshan.org/v1/distance-matrix', [
                    'origins'      => "{$originLat},{$originLng}",
                    'destinations' => "{$destLat},{$destLng}",
                    'type'         => config('shipping.vehicle.type', 'car'),
                ]);

            if ($response->failed()) {
                Log::error('Neshan Distance Matrix failed', [
                    'status' => $response->status(),
                    'body'   => $response->body(),
                ]);
                return null;
            }

            $distanceMeters = $response->json('rows.0.elements.0.distance.value');
            if (!is_numeric($distanceMeters)) {
                return null;
            }

            return (float) $distanceMeters / 1000;

        } catch (\Throwable $e) {
            Log::error('Neshan Distance Matrix exception: ' . $e->getMessage());
            return null;
        }
    }

    protected function fallbackResult(): array
    {
        return [
            'cost'         => (int) config('shipping.fallback_cost', 50000),
            'distance_km'  => null,
            'duration_min' => null,
            'type'         => 'fallback',
            'breakdown'    => [],
            'error'        => true,
        ];
    }
}