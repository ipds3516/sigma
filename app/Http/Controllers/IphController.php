<?php

namespace App\Http\Controllers;

use App\Models\IphIndex;
use App\Services\IphService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class IphController extends Controller
{
    /**
     * Menampilkan ringkasan Indeks Perkembangan Harga (IPH), perbandingan antar wilayah,
     * tren historis, komoditas penyumbang inflasi, serta tabel rincian mingguan.
     * Wilayah utama menggunakan kode BPS 3516 (Kabupaten Mojokerto).
     */
    public function index(Request $request, IphService $iphService): Response
    {
        $iphData = $iphService->getPrimaryIphChange();
        $iphComparison = $iphService->getLatestComparison();
        $iphTrend = $iphService->getHistoricalTrend();

        $startPeriode = $request->input('start_periode', Carbon::now()->subMonths(3)->format('Y-m'));
        $endPeriode = $request->input('end_periode', Carbon::now()->format('Y-m'));

        $startYear = (int) substr($startPeriode, 0, 4);
        $startMonth = (int) substr($startPeriode, 5, 2);

        $endYear = (int) substr($endPeriode, 0, 4);
        $endMonth = (int) substr($endPeriode, 5, 2);

        $query = IphIndex::with(['region', 'commodities' => function ($q) {
            $q->orderBy('urutan', 'asc');
        }])
            ->where(function ($q) use ($startYear, $startMonth, $endYear, $endMonth) {
                $q->where(function ($q2) use ($startYear, $startMonth, $endYear, $endMonth) {
                    if ($startYear === $endYear) {
                        $q2->where('tahun', $startYear)
                            ->whereBetween('bulan', [$startMonth, $endMonth]);
                    } else {
                        $q2->where('tahun', $startYear)->where('bulan', '>=', $startMonth)
                            ->orWhere('tahun', $endYear)->where('bulan', '<=', $endMonth)
                            ->orWhereBetween('tahun', [$startYear + 1, $endYear - 1]);
                    }
                });
            })
            ->orderBy('tahun', 'desc')
            ->orderBy('bulan', 'desc')
            ->orderBy('minggu', 'desc')
            ->get();

        $analyticalMatrix = [];
        foreach ($query as $record) {
            $key = $record->tahun . '-' . str_pad((string) $record->bulan, 2, '0', STR_PAD_LEFT) . '-' . $record->minggu;

            if (! isset($analyticalMatrix[$key])) {
                $analyticalMatrix[$key] = [
                    'key' => $key,
                    'tahun' => $record->tahun,
                    'bulan' => $record->bulan,
                    'minggu' => $record->minggu,
                    'regions' => [],
                    'commodities' => [],
                    'ranking_nasional' => null,
                    'ranking_se_jawa' => null,
                    'ranking_jawa_timur' => null,
                ];
            }

            $analyticalMatrix[$key]['regions'][$record->region->kode_kab_kota] = $record->perubahan_iph;

            if ($record->region->kode_kab_kota === '3516') {
                if ($record->commodities->isNotEmpty()) {
                    $analyticalMatrix[$key]['commodities'] = $record->commodities->values()->toArray();
                }

                $analyticalMatrix[$key]['ranking_nasional'] = $record->ranking_nasional;
                $analyticalMatrix[$key]['ranking_se_jawa'] = $record->ranking_se_jawa;
                $analyticalMatrix[$key]['ranking_jawa_timur'] = $record->ranking_jawa_timur;
            }
        }

        return Inertia::render('Iph', [
            'iphData' => $iphData,
            'iphComparison' => $iphComparison->values(),
            'iphTrend' => $iphTrend,
            'analyticalMatrix' => array_values($analyticalMatrix),
            'startPeriode' => $startPeriode,
            'endPeriode' => $endPeriode,
        ]);
    }
}
