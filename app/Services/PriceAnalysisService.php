<?php

namespace App\Services;

use App\Models\DailyPrice;
use App\Models\Region;
use Illuminate\Support\Facades\Config;

class PriceAnalysisService
{
    protected $regionId;

    public function __construct()
    {
        $region = Region::where('kode_kab_kota', '3516')->first();
        if ($region) {
            $this->regionId = $region->id;
        }
    }

    /**
     * Get the classification level based on percentage change.
     */
    protected function getWarningLevel(float $absoluteChange): string
    {
        $waspada = Config::get('sigma.early_warning.thresholds.waspada', 1.0);
        $siaga = Config::get('sigma.early_warning.thresholds.siaga', 3.0);

        if ($absoluteChange >= $siaga) {
            return Config::get('sigma.early_warning.levels.siaga', 'Siaga');
        } elseif ($absoluteChange >= $waspada) {
            return Config::get('sigma.early_warning.levels.waspada', 'Waspada');
        }

        return Config::get('sigma.early_warning.levels.aman', 'Aman');
    }

    /**
     * Get the latest available date for the primary region.
     */
    public function getLatestAvailableDate(): ?string
    {
        if (!$this->regionId) {
            return null;
        }

        return DailyPrice::where('region_id', $this->regionId)
            ->whereNotNull('harga')
            ->max('tanggal');
    }

    /**
     * Get Volatility for all commodities.
     */
    public function getAllDailyVolatility($date = null): array
    {
        if (!$this->regionId) {
            return [];
        }

        $targetDate = $date ?: $this->getLatestAvailableDate();
        if (!$targetDate) {
            return [];
        }

        $currentPrices = DailyPrice::with('variant')
            ->where('region_id', $this->regionId)
            ->where('tanggal', $targetDate)
            ->whereNotNull('harga')
            ->get()
            ->keyBy('variant_id');

        if ($currentPrices->isEmpty()) {
            return [];
        }

        $results = [];

        foreach ($currentPrices as $variantId => $currentRecord) {
            $previousRecord = DailyPrice::where('region_id', $this->regionId)
                ->where('variant_id', $variantId)
                ->where('tanggal', '<', $targetDate)
                ->whereNotNull('harga')
                ->orderBy('tanggal', 'desc')
                ->first();

            if (!$previousRecord || $previousRecord->harga <= 0) {
                continue;
            }

            $currentPrice = (float) $currentRecord->harga;
            $previousPrice = (float) $previousRecord->harga;

            $deltaPrice = $currentPrice - $previousPrice;
            $percentageChange = ($deltaPrice / $previousPrice) * 100;
            $absoluteVolatility = abs($percentageChange);

            $direction = 'Tidak Berubah';
            if ($deltaPrice > 0) {
                $direction = 'Naik';
            } elseif ($deltaPrice < 0) {
                $direction = 'Turun';
            }

            $results[] = [
                'variant_id' => $currentRecord->variant_id,
                'variant_name' => $currentRecord->variant->nama ?? '',
                'unit' => $currentRecord->variant->satuan ?? '',
                'icon_path' => $currentRecord->variant->icon_path ?? null,
                'date' => $targetDate,
                'current_price' => $currentPrice,
                'previous_date' => $previousRecord->tanggal,
                'previous_price' => $previousPrice,
                'delta_price' => $deltaPrice,
                'percentage_change' => $percentageChange,
                'absolute_volatility' => $absoluteVolatility,
                'direction' => $direction,
                'warning_level' => $this->getWarningLevel($absoluteVolatility),
            ];
        }

        usort($results, function ($a, $b) {
            return $b['absolute_volatility'] <=> $a['absolute_volatility'];
        });

        return $results;
    }

    /**
     * Get Top 3 Volatile commodities.
     */
    public function getTopDailyVolatility($date = null): array
    {
        $all = $this->getAllDailyVolatility($date);
        return array_slice($all, 0, 3);
    }

    /**
     * Get Early Warning Summary counts.
     */
    public function getEarlyWarningSummary($date = null): array
    {
        $all = $this->getAllDailyVolatility($date);
        
        $summary = [
            'Aman' => 0,
            'Waspada' => 0,
            'Siaga' => 0,
        ];

        foreach ($all as $item) {
            $level = $item['warning_level'];
            if (isset($summary[$level])) {
                $summary[$level]++;
            }
        }

        return $summary;
    }

    /**
     * Get Top 3 Volatile commodities over the last 7 available dates.
     */
    public function getTopSevenDayVolatility(): array
    {
        if (!$this->regionId) {
            return [];
        }

        $dates = DailyPrice::where('region_id', $this->regionId)
            ->whereNotNull('harga')
            ->select('tanggal')
            ->distinct()
            ->orderBy('tanggal', 'desc')
            ->limit(7)
            ->pluck('tanggal')
            ->toArray();
            
        $dates = array_map(function($date) {
            return $date instanceof \Carbon\Carbon ? $date->format('Y-m-d') : (string) $date;
        }, $dates);
        
        if (count($dates) < 2) {
            return [];
        }

        $prices = DailyPrice::with('variant')
            ->where('region_id', $this->regionId)
            ->whereIn('tanggal', $dates)
            ->whereNotNull('harga')
            ->orderBy('tanggal', 'asc')
            ->get();

        $variantData = [];

        foreach ($prices as $price) {
            $variantId = $price->variant_id;
            if (!isset($variantData[$variantId])) {
                $variantData[$variantId] = [
                    'variant_id' => $variantId,
                    'variant_name' => $price->variant->nama ?? '',
                    'prices' => [],
                    'total_volatility' => 0
                ];
            }
            $variantData[$variantId]['prices'][] = (float) $price->harga;
        }

        foreach ($variantData as $variantId => &$data) {
            $totalVolatility = 0;
            $pricesArray = $data['prices'];
            $count = count($pricesArray);
            
            if ($count > 1) {
                for ($i = 1; $i < $count; $i++) {
                    $prevPrice = $pricesArray[$i - 1];
                    $currPrice = $pricesArray[$i];
                    
                    if ($prevPrice > 0) {
                        $percentChange = abs(($currPrice - $prevPrice) / $prevPrice) * 100;
                        $totalVolatility += $percentChange;
                    }
                }
            }
            
            $data['total_volatility'] = $totalVolatility;
        }

        usort($variantData, function ($a, $b) {
            return $b['total_volatility'] <=> $a['total_volatility'];
        });

        return array_slice($variantData, 0, 3);
    }

    /**
     * Get seven available data dates (not seven calendar dates).
     */
    public function getSevenDayTrend(?string $endDate = null): array
    {
        if (!$this->regionId) {
            return [];
        }

        $dates = DailyPrice::where('region_id', $this->regionId)
            ->whereNotNull('harga')
            ->select('tanggal')
            ->distinct()
            ->when($endDate, function($query) use ($endDate) {
                return $query->where('tanggal', '<=', $endDate);
            })
            ->orderBy('tanggal', 'desc')
            ->limit(7)
            ->pluck('tanggal')
            ->toArray();
            
        $dates = array_map(function($date) {
            return $date instanceof \Carbon\Carbon ? $date->format('Y-m-d') : (string) $date;
        }, $dates);
        $dates = array_reverse($dates);
        
        if (empty($dates)) {
            return [];
        }
        
        $latestDate = end($dates);
        $topCommodities = $this->getTopSevenDayVolatility();
        
        $trendData = [];
        foreach ($topCommodities as $commodity) {
            $variantId = $commodity['variant_id'];
            
            $prices = DailyPrice::where('region_id', $this->regionId)
                ->where('variant_id', $variantId)
                ->whereIn('tanggal', $dates)
                ->whereNotNull('harga')
                ->orderBy('tanggal', 'asc')
                ->get()
                ->keyBy(function ($item) {
                    return $item->tanggal instanceof \Carbon\Carbon ? $item->tanggal->format('Y-m-d') : $item->tanggal;
                });
                
            $historical = [];
            foreach ($dates as $date) {
                if (isset($prices[$date])) {
                    $historical[] = [
                        'date' => $date,
                        'price' => (float) $prices[$date]->harga
                    ];
                }
            }
            
            $trendData[] = [
                'variant_id' => $variantId,
                'variant_name' => $commodity['variant_name'],
                'history' => $historical
            ];
        }

        return [
            'dates' => $dates,
            'trends' => $trendData
        ];
    }
}
