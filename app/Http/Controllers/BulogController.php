<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Variant;
use App\Models\DailyPrice;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class BulogController extends Controller
{
    public function index(\Illuminate\Http\Request $request)
    {
        $bulogConfigs = \App\Models\BulogCommodity::with('variant')->get()->keyBy('variant_id');
        
        $variantIds = [];
        foreach ($bulogConfigs as $config) {
            $variantIds[$config->key_name] = $config->variant_id;
        }

        // Fallback in case settings are deleted/empty (optional but safe)
        if (empty($variantIds)) {
            $variantIds = [
                'premium' => 7,
                'medium'  => 6,
                'sphp'    => 8,
                'minyakita' => 47
            ];
        }

        $primaryRegionId = \App\Models\Region::where('kode_kab_kota', '3516')->first()->id ?? 2;
        $targetDate = $request->query('date');

        // 1. Get Latest Date Available in DB
        $latestDate = $targetDate;
        if (!$latestDate) {
            $latestDate = DailyPrice::whereIn('variant_id', array_values($variantIds))
                ->where('region_id', $primaryRegionId)
                ->whereNotNull('harga')
                ->max('tanggal');
        }
            
        if (!$latestDate) {
            $latestDate = Carbon::now()->format('Y-m-d');
        }

        // 30 Days trend
        $startDate = Carbon::parse($latestDate)->subDays(29)->format('Y-m-d');
        
        $dates = [];
        $current = Carbon::parse($startDate);
        $end = Carbon::parse($latestDate);
        while ($current <= $end) {
            $dates[] = $current->format('Y-m-d');
            $current->addDay();
        }

        // 2. Get Summary for Today vs Yesterday for the 4 variants
        $summary = [];
        $variantsData = Variant::whereIn('id', array_values($variantIds))->get()->keyBy('id');
        
        $latestPrices = DailyPrice::whereIn('variant_id', array_values($variantIds))
            ->where('region_id', $primaryRegionId)
            ->whereNotNull('harga')
            ->where('tanggal', $latestDate)
            ->get()->keyBy('variant_id');
            
        // To find previous prices safely (might not be exactly yesterday if weekends are skipped)
        $previousPrices = DailyPrice::whereIn('variant_id', array_values($variantIds))
            ->where('region_id', $primaryRegionId)
            ->whereNotNull('harga')
            ->where('tanggal', '<', $latestDate)
            ->where('tanggal', '>=', Carbon::parse($latestDate)->subDays(7)->format('Y-m-d'))
            ->orderBy('tanggal', 'desc')
            ->get()
            ->groupBy('variant_id')
            ->map(function ($group) {
                return $group->first(); // Get the most recent one before $latestDate
            });

        foreach ($variantIds as $key => $id) {
            $variant = $variantsData->get($id);
            if(!$variant) continue;
            
            $currentPrice = $latestPrices->has($id) ? (float) $latestPrices->get($id)->harga : 0;
            $prev = $previousPrices->has($id) ? $previousPrices->get($id) : null;
            $previousPrice = $prev ? (float) $prev->harga : $currentPrice;
            
            $delta = $currentPrice - $previousPrice;
            
            $status = 'Aman';
            $color = 'green';
            if ($delta > 0) {
                $status = 'Naik';
                $color = 'red';
            } elseif ($delta < 0) {
                $status = 'Turun';
                $color = 'blue';
            }
            
            $het = 0;
            if (isset($bulogConfigs[$id])) {
                $het = (float) $bulogConfigs[$id]->het;
            }

            $summary[$key] = [
                'name' => isset($bulogConfigs[$id]) ? $bulogConfigs[$id]->alias_name : $variant->nama,
                'current_price' => $currentPrice,
                'previous_price' => $previousPrice,
                'delta' => $delta,
                'status' => $status,
                'color' => $color,
                'het' => $het,
                'is_above_het' => $het > 0 && $currentPrice > $het
            ];
        }

        // 3. Get Trend Data for Charts
        // Fetch all prices in the 30-day window
        $historical = DailyPrice::whereIn('variant_id', array_values($variantIds))
            ->where('region_id', $primaryRegionId)
            ->whereNotNull('harga')
            ->where('tanggal', '>=', $startDate)
            ->where('tanggal', '<=', $latestDate)
            ->orderBy('tanggal', 'asc')
            ->get();
            
        // Group by variant ID
        $historyByVariant = $historical->groupBy('variant_id');
        
        $chartData = [];
        foreach ($variantIds as $key => $id) {
            $variantHistory = $historyByVariant->get($id, collect([]));
            
            $dataMap = [];
            foreach ($variantHistory as $vh) {
                $dateKey = Carbon::parse($vh->tanggal)->format('Y-m-d');
                $dataMap[$dateKey] = $vh->harga;
            }
            
            $seriesData = [];
            // Fill gaps with previous known price (forward fill)
            $lastKnown = 0;
            foreach ($dates as $date) {
                if (isset($dataMap[$date])) {
                    $lastKnown = (float) $dataMap[$date];
                }
                $seriesData[] = $lastKnown > 0 ? $lastKnown : null;
            }
            
            $chartData[$key] = [
                'name' => $variantsData->has($id) ? $variantsData->get($id)->nama : $key,
                'data' => $seriesData
            ];
        }

        // 4. Cross-Region Comparison Matrix
        $targetRegions = \App\Models\Region::whereIn('kode_kab_kota', ['3516', '3515', '3517', '3576'])
            ->get()
            ->sortBy(function ($region) {
                $order = ['3516' => 1, '3515' => 2, '3517' => 3, '3576' => 4];
                return $order[$region->kode_kab_kota] ?? 99;
            });
            
        $recentPrices = DailyPrice::whereIn('variant_id', array_values($variantIds))
            ->whereIn('region_id', $targetRegions->pluck('id'))
            ->whereNotNull('harga')
            ->where('tanggal', '>=', Carbon::parse($latestDate)->subDays(7)->format('Y-m-d'))
            ->orderBy('tanggal', 'desc')
            ->get();
            
        $comparisonMatrix = [];
        foreach ($variantIds as $key => $id) {
            $variant = $variantsData->get($id);
            if (!$variant) continue;
            
            $het = 0;
            if (isset($bulogConfigs[$id])) {
                $het = (float) $bulogConfigs[$id]->het;
            }
            
            $comparisonMatrix[$key] = [
                'nama' => $variant->nama,
                'het' => $het,
                'regions' => []
            ];
            
            foreach ($targetRegions as $reg) {
                // Get most recent price for this variant + region
                $priceRecord = $recentPrices->where('variant_id', $id)->where('region_id', $reg->id)->first();
                $comparisonMatrix[$key]['regions'][$reg->kode_kab_kota] = [
                    'nama_region' => $reg->nama,
                    'harga' => $priceRecord ? (float) $priceRecord->harga : null,
                    'is_above_het' => $priceRecord && $het > 0 && $priceRecord->harga > $het
                ];
            }
        }

        // Prepare response
        return view('laporan-bulog', compact('latestDate', 'dates', 'summary', 'chartData', 'targetRegions', 'comparisonMatrix'));
    }
}
