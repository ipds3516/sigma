<?php

namespace App\Http\Controllers;

use App\Models\SyncLog;
use App\Services\PriceAnalysisService;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(
        \Illuminate\Http\Request $request,
        PriceAnalysisService $priceAnalysisService, 
        \App\Services\IphService $iphService,
        \App\Services\PriceInsightService $priceInsightService
    ) {
        $targetDate = $request->query('date');
        $latestDateStr = $targetDate ?: $priceAnalysisService->getLatestAvailableDate();
        
        $top3 = [];
        $trend = [];
        $summary = ['Aman' => 0, 'Waspada' => 0, 'Siaga' => 0];

        if ($latestDateStr) {
            $top3 = $priceAnalysisService->getTopDailyVolatility($latestDateStr, 3);
            if (!empty($top3)) {
                $trend = $priceAnalysisService->getSevenDayTrend($latestDateStr);
            }
            $summary = $priceAnalysisService->getEarlyWarningSummary($latestDateStr);
        }
        
        $iphData = $iphService->getPrimaryIphChange();
        $iphComparison = $iphService->getLatestComparison();
        $iphTrend = $iphService->getHistoricalTrend();
        
        $insights = $priceInsightService->generateInsights($latestDateStr);

        return view('dashboard', compact(
            'top3',
            'trend',
            'summary',
            'iphData',
            'iphComparison',
            'iphTrend',
            'insights',
            'latestDateStr'
        ));
    }

    public function priceChanges(\Illuminate\Http\Request $request, PriceAnalysisService $priceAnalysisService)
    {
        $targetDate = $request->query('date');
        $latestDateStr = $targetDate ?: $priceAnalysisService->getLatestAvailableDate();
        
        $siaga = [];
        $waspada = [];
        $aman = [];

        if ($latestDateStr) {
            $all = $priceAnalysisService->getAllDailyVolatility($latestDateStr);
            
            foreach ($all as $item) {
                // Hanya ambil yang harganya berubah (tidak stagnan)
                if ($item['delta_price'] == 0) {
                    continue;
                }

                if ($item['warning_level'] === 'Siaga') {
                    $siaga[] = $item;
                } elseif ($item['warning_level'] === 'Waspada') {
                    $waspada[] = $item;
                } else {
                    $aman[] = $item;
                }
            }
        }

        return view('perubahan-harga', compact('siaga', 'waspada', 'aman', 'latestDateStr'));
    }
}
