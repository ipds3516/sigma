<?php

namespace App\Http\Controllers;

use App\Services\IphService;
use App\Services\PriceAnalysisService;
use App\Services\PriceInsightService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    /**
     * Menampilkan halaman utama Dashboard SIGMA (ringkasan Early Warning,
     * Top 3 komoditas paling bergejolak, tren 7 hari, insight harga, dan IPH).
     * Mendukung parameter query `?date=YYYY-MM-DD` untuk mode pratinjau riwayat.
     */
    public function index(
        Request $request,
        PriceAnalysisService $priceAnalysisService,
        IphService $iphService,
        PriceInsightService $priceInsightService
    ): Response {
        $targetDate = $request->query('date');
        $latestDateStr = $targetDate ?: $priceAnalysisService->getLatestAvailableDate();

        $top3 = [];
        $trend = [];
        $summary = ['Aman' => 0, 'Waspada' => 0, 'Siaga' => 0];

        if ($latestDateStr) {
            $top3 = array_map(fn ($item) => $this->attachIconUrl($item), $priceAnalysisService->getTopDailyVolatility($latestDateStr, 3));
            if (! empty($top3)) {
                $trend = $priceAnalysisService->getSevenDayTrend($latestDateStr);
            }
            $summary = $priceAnalysisService->getEarlyWarningSummary($latestDateStr);
        }

        $iphData = $iphService->getPrimaryIphChange();
        $iphComparison = $iphService->getLatestComparison();
        $iphTrend = $iphService->getHistoricalTrend();
        $insights = $priceInsightService->generateInsights($latestDateStr);

        return Inertia::render('Dashboard', [
            'top3' => array_values($top3),
            'trend' => $trend,
            'summary' => $summary,
            'iphData' => $iphData,
            'iphComparison' => $iphComparison->values(),
            'iphTrend' => $iphTrend,
            'insights' => array_values($insights),
            'latestDateStr' => $latestDateStr,
            'selectedDate' => $targetDate,
        ]);
    }

    /**
     * Menampilkan daftar lengkap komoditas yang mengalami perubahan harga harian,
     * dikelompokkan berdasarkan ambang batas Siaga, Waspada, dan Aman.
     */
    public function priceChanges(Request $request, PriceAnalysisService $priceAnalysisService): Response
    {
        $targetDate = $request->query('date');
        $latestDateStr = $targetDate ?: $priceAnalysisService->getLatestAvailableDate();

        $siaga = [];
        $waspada = [];
        $aman = [];

        if ($latestDateStr) {
            $all = $priceAnalysisService->getAllDailyVolatility($latestDateStr);

            foreach ($all as $item) {
                if ($item['delta_price'] == 0) {
                    continue;
                }

                $formatted = $this->attachIconUrl($item);

                if ($item['warning_level'] === 'Siaga') {
                    $siaga[] = $formatted;
                } elseif ($item['warning_level'] === 'Waspada') {
                    $waspada[] = $formatted;
                } else {
                    $aman[] = $formatted;
                }
            }
        }

        return Inertia::render('PerubahanHarga', [
            'siaga' => $siaga,
            'waspada' => $waspada,
            'aman' => $aman,
            'latestDateStr' => $latestDateStr,
            'selectedDate' => $targetDate,
        ]);
    }

    /**
     * Melampirkan URL publik ikon komoditas dari storage serta menormalisasi
     * format tanggal pembanding ke zona waktu Asia/Jakarta (Y-m-d).
     */
    private function attachIconUrl(array $item): array
    {
        $item['icon_url'] = ! empty($item['icon_path'])
            ? Storage::url($item['icon_path'])
            : null;

        if (! empty($item['previous_date'])) {
            $item['previous_date'] = \Carbon\Carbon::parse($item['previous_date'])
                ->timezone('Asia/Jakarta')
                ->format('Y-m-d');
        }

        return $item;
    }
}
