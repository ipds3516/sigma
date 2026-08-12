<?php

namespace App\Http\Controllers;

use App\Models\SyncLog;
use App\Services\PriceAnalysisService;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(PriceAnalysisService $priceAnalysisService, \App\Services\IphService $iphService)
    {
        $latestDateStr = $priceAnalysisService->getLatestAvailableDate();
        
        $top3 = [];
        $trend = [];
        $summary = ['Aman' => 0, 'Waspada' => 0, 'Siaga' => 0];

        if ($latestDateStr) {
            $top3 = $priceAnalysisService->getTopDailyVolatility($latestDateStr, 3);
            if (!empty($top3)) {
                $variantIds = collect($top3)->pluck('variant_id')->toArray();
                $trend = $priceAnalysisService->getSevenDayTrend($latestDateStr, $variantIds);
            }
            $summary = $priceAnalysisService->getEarlyWarningSummary($latestDateStr);
        }
        
        $iphData = $iphService->getPrimaryIphChange();
        $iphComparison = $iphService->getLatestComparison();
        $iphTrend = $iphService->getHistoricalTrend();

        return view('dashboard', compact(
            'top3',
            'trend',
            'summary',
            'iphData',
            'iphComparison',
            'iphTrend'
        ));
    }
}
