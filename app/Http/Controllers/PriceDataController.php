<?php

namespace App\Http\Controllers;

use App\Models\DailyPrice;
use App\Models\Region;
use App\Models\Variant;
use Illuminate\Http\Request;

class PriceDataController extends Controller
{
    public function index(Request $request)
    {
        $region = Region::where('kode_kab_kota', '3516')->firstOrFail();
        
        // Base query for all active variants
        $variantsQuery = Variant::where('is_active', true)
            ->where('is_public', true)
            ->orderBy('nama');
            
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $variantIds = $request->input('variant_id'); // Now an array
        if (!is_array($variantIds)) {
            $variantIds = $variantIds ? [$variantIds] : [];
        }
        
        $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'variant_id' => 'nullable|array',
            'variant_id.*' => 'exists:variants,id',
        ]);
        
        // Determine the dates to display
        $datesQuery = DailyPrice::where('region_id', $region->id)
            ->whereNotNull('harga')
            ->select('tanggal')
            ->distinct();

        if ($startDate && $endDate) {
            $datesQuery->whereBetween('tanggal', [$startDate, $endDate])
                ->orderBy('tanggal', 'asc');
            $latestDates = $datesQuery->pluck('tanggal')->toArray();
        } else {
            $datesQuery->orderBy('tanggal', 'desc')->limit(7);
            $latestDates = $datesQuery->pluck('tanggal')->toArray();
            // Sort ascending for display (oldest to newest)
            sort($latestDates);
        }
        
        $latestDates = array_map(function($date) {
            return $date instanceof \Carbon\Carbon ? $date->format('Y-m-d') : (string) $date;
        }, $latestDates);

        if (!empty($latestDates)) {
            if (!$endDate) $endDate = max($latestDates);
            if (!$startDate) $startDate = min($latestDates);
        } else {
            $startDate = now()->format('Y-m-d');
            $endDate = now()->format('Y-m-d');
        }

        // CSV Export logic
        if ($request->has('export') && $request->input('export') === 'csv') {
            $exportQuery = DailyPrice::with('variant')
                ->where('region_id', $region->id)
                ->whereBetween('tanggal', [$startDate, $endDate]);
                
            if (!empty($variantIds)) {
                $exportQuery->whereIn('variant_id', $variantIds);
            }
            
            $exportQuery->orderBy('tanggal', 'desc')->orderBy('variant_id', 'asc');
            return $this->exportCsv($exportQuery->get());
        }

        // Apply variant filter
        if (!empty($variantIds)) {
            $variantsQuery->whereIn('id', $variantIds);
        }
        
        // Paginate variants
        $variantsPaginated = $variantsQuery->paginate(20)->withQueryString();
        $allVariantsList = Variant::where('is_active', true)->where('is_public', true)->orderBy('nama')->get();
        
        // Build the matrix for paginated variants
        $matrix = [];
        $paginatedVariantIds = $variantsPaginated->pluck('id')->toArray();
        
        if (!empty($paginatedVariantIds) && !empty($latestDates)) {
            $minDate = min($latestDates);
            
            // Fetch all prices for these variants within the date range
            $pricesInRange = DailyPrice::where('region_id', $region->id)
                ->whereIn('variant_id', $paginatedVariantIds)
                ->whereIn('tanggal', $latestDates)
                ->get()
                ->groupBy('variant_id');
                
            // Fetch the immediate previous price for each variant before the minDate
            // This is needed to calculate the delta for the first column
            $previousPrices = DailyPrice::where('region_id', $region->id)
                ->whereIn('variant_id', $paginatedVariantIds)
                ->where('tanggal', '<', $minDate)
                ->whereNotNull('harga')
                ->orderBy('tanggal', 'desc')
                ->get()
                ->groupBy('variant_id');
                
            foreach ($variantsPaginated as $variant) {
                $variantPrices = isset($pricesInRange[$variant->id]) ? $pricesInRange[$variant->id]->keyBy(function($p) { return $p->tanggal instanceof \Carbon\Carbon ? $p->tanggal->format('Y-m-d') : $p->tanggal; }) : collect();
                
                // Get the latest available price before the minimum date
                $lastKnownPrice = isset($previousPrices[$variant->id]) ? $previousPrices[$variant->id]->first()->harga : null;
                
                $matrixRow = [];
                
                foreach ($latestDates as $date) {
                    $currentPriceRecord = $variantPrices->get($date);
                    $currentPrice = $currentPriceRecord ? $currentPriceRecord->harga : null;
                    
                    $deltaRp = null;
                    $deltaPct = null;
                    
                    if ($currentPrice !== null && $lastKnownPrice !== null) {
                        $deltaRp = $currentPrice - $lastKnownPrice;
                        $deltaPct = $lastKnownPrice > 0 ? ($deltaRp / $lastKnownPrice) * 100 : 0;
                    }
                    
                    $matrixRow[$date] = [
                        'harga' => $currentPrice,
                        'delta_rp' => $deltaRp,
                        'delta_pct' => $deltaPct,
                    ];
                    
                    if ($currentPrice !== null) {
                        $lastKnownPrice = $currentPrice;
                    }
                }
                
                $matrix[$variant->id] = $matrixRow;
            }
        }
        
        return view('data-harga', compact('variantsPaginated', 'allVariantsList', 'matrix', 'latestDates', 'startDate', 'endDate', 'variantIds'));
    }
    
    protected function exportCsv($data)
    {
        $filename = "data_harga_mojokerto_" . now()->format('YmdHis') . ".csv";
        
        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];
        
        $columns = ['Tanggal', 'Komoditas', 'Harga', 'Satuan'];
        
        $callback = function() use ($data, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);
            
            foreach ($data as $row) {
                fputcsv($file, [
                    $row->tanggal instanceof \Carbon\Carbon ? $row->tanggal->format('Y-m-d') : $row->tanggal,
                    $row->variant->nama ?? '-',
                    $row->harga !== null ? $row->harga : '-',
                    $row->variant->satuan ?? '-'
                ]);
            }
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }
}
