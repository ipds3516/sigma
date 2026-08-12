<?php

namespace App\Http\Controllers;

use App\Models\SyncLog;
use App\Services\PriceAnalysisService;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(PriceAnalysisService $priceAnalysisService)
    {
        $latestDateStr = $priceAnalysisService->getLatestAvailableDate();
        
        $top3 = [];
        $trend = ['dates' => [], 'trends' => []];
        $summary = ['Aman' => 0, 'Waspada' => 0, 'Siaga' => 0];
        
        if ($latestDateStr) {
            $top3 = $priceAnalysisService->getTopDailyVolatility($latestDateStr);
            $trend = $priceAnalysisService->getSevenDayTrend();
            $summary = $priceAnalysisService->getEarlyWarningSummary($latestDateStr);
        }

        return view('dashboard', compact(
            'top3',
            'trend',
            'summary'
        ));
    }
}
