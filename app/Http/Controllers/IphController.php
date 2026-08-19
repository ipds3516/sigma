<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\IphService;

class IphController extends Controller
{
    public function index(Request $request, IphService $iphService)
    {
        // Existing Dashboard data
        $iphData = $iphService->getPrimaryIphChange();
        $iphComparison = $iphService->getLatestComparison();
        $iphTrend = $iphService->getHistoricalTrend();

        // New Analytical Table Data
        $startPeriode = $request->input('start_periode', \Carbon\Carbon::now()->subMonths(3)->format('Y-m'));
        $endPeriode = $request->input('end_periode', \Carbon\Carbon::now()->format('Y-m'));

        $startYear = (int) substr($startPeriode, 0, 4);
        $startMonth = (int) substr($startPeriode, 5, 2);
        
        $endYear = (int) substr($endPeriode, 0, 4);
        $endMonth = (int) substr($endPeriode, 5, 2);

        $query = \App\Models\IphIndex::with(['region', 'commodities' => function($q) {
            $q->orderBy('urutan', 'asc');
        }])
        ->where(function($q) use ($startYear, $startMonth, $endYear, $endMonth) {
            $q->where(function($q2) use ($startYear, $startMonth, $endYear, $endMonth) {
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
            $key = $record->tahun . '-' . str_pad($record->bulan, 2, '0', STR_PAD_LEFT) . '-' . $record->minggu;
            
            if (!isset($analyticalMatrix[$key])) {
                $analyticalMatrix[$key] = [
                    'tahun' => $record->tahun,
                    'bulan' => $record->bulan,
                    'minggu' => $record->minggu,
                    'regions' => [],
                    'commodities' => collect(),
                ];
            }
            
            $analyticalMatrix[$key]['regions'][$record->region->kode_kab_kota] = $record->perubahan_iph;
            
            if ($record->region->kode_kab_kota === '3516') {
                if ($record->commodities->isNotEmpty()) {
                    $analyticalMatrix[$key]['commodities'] = $record->commodities;
                }
                
                $analyticalMatrix[$key]['ranking_nasional'] = $record->ranking_nasional;
                $analyticalMatrix[$key]['ranking_se_jawa'] = $record->ranking_se_jawa;
                $analyticalMatrix[$key]['ranking_jawa_timur'] = $record->ranking_jawa_timur;
            }
        }

        return view('iph', compact(
            'iphData',
            'iphComparison',
            'iphTrend',
            'analyticalMatrix',
            'startPeriode',
            'endPeriode'
        ));
    }
}
