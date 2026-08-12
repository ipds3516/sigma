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
        
        $variants = Variant::where('is_active', true)->where('is_public', true)->orderBy('nama')->get();
        
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $variantId = $request->input('variant_id');
        
        $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'variant_id' => 'nullable|exists:variants,id',
        ]);
        
        if (!$startDate || !$endDate) {
            $latestDates = DailyPrice::where('region_id', $region->id)
                ->whereNotNull('harga')
                ->select('tanggal')
                ->distinct()
                ->orderBy('tanggal', 'desc')
                ->limit(7)
                ->pluck('tanggal')
                ->toArray();
                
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
        }
        
        $query = DailyPrice::with('variant')
            ->where('region_id', $region->id)
            ->whereBetween('tanggal', [$startDate, $endDate]);
            
        if ($variantId) {
            $query->where('variant_id', $variantId);
        }
        
        $query->orderBy('tanggal', 'desc')->orderBy('variant_id', 'asc');
        
        if ($request->has('export') && $request->input('export') === 'csv') {
            return $this->exportCsv($query->get());
        }
        
        $prices = $query->paginate(50)->withQueryString();
        
        return view('data-harga', compact('prices', 'variants', 'startDate', 'endDate', 'variantId'));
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
