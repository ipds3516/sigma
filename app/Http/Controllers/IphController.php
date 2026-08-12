<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\IphService;

class IphController extends Controller
{
    public function index(IphService $iphService)
    {
        $iphData = $iphService->getPrimaryIphChange();
        $iphComparison = $iphService->getLatestComparison();
        $iphTrend = $iphService->getHistoricalTrend();

        return view('iph', compact(
            'iphData',
            'iphComparison',
            'iphTrend'
        ));
    }
}
