<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Variant;
use App\Models\DailyPrice;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class BulogController extends Controller
{
    public function index()
    {
        $variantIds = [
            'premium' => 7,
            'medium'  => 6,
            'sphp'    => 8,
            'minyakita' => 47
        ];

        // 1. Get Latest Date Available in DB
        $latestDate = DailyPrice::whereIn('variant_id', array_values($variantIds))
            ->max('tanggal');
            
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
            ->where('tanggal', $latestDate)
            ->get()->keyBy('variant_id');
            
        // To find previous prices safely (might not be exactly yesterday if weekends are skipped)
        $previousPrices = DailyPrice::whereIn('variant_id', array_values($variantIds))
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
            if ($id == 8 || $id == 6) $het = 12500; // SPHP & Medium
            if ($id == 7) $het = 14900; // Premium
            if ($id == 47) $het = 15700; // Minyakita

            $summary[$key] = [
                'name' => $variant->nama,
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

        // Prepare response
        return view('laporan-bulog', compact('latestDate', 'dates', 'summary', 'chartData'));
    }
}
