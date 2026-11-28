<?php

namespace App\Services;

use App\Models\IphIndex;
use App\Models\Region;
use Illuminate\Support\Collection;

class IphService
{
    /**
     * Get the latest IPH record for the primary region (Mojokerto 3516).
     */
    public function getLatestForPrimaryRegion(): ?IphIndex
    {
        return IphIndex::with('region')
            ->whereHas('region', function ($q) {
                $q->where('kode_kab_kota', '3516');
            })
            ->orderBy('tahun', 'desc')
            ->orderBy('bulan', 'desc')
            ->orderBy('minggu', 'desc')
            ->orderBy('id', 'desc')
            ->first();
    }
    
    /**
     * Get the previous IPH record for the primary region to calculate change.
     */
    public function getPreviousForPrimaryRegion(?IphIndex $currentRecord = null): ?IphIndex
    {
        if (!$currentRecord) {
            $currentRecord = $this->getLatestForPrimaryRegion();
        }
        
        if (!$currentRecord) {
            return null;
        }

        return IphIndex::with('region')
            ->whereHas('region', function ($q) {
                $q->where('kode_kab_kota', '3516');
            })
            ->where(function ($q) use ($currentRecord) {
                $q->where('tahun', '<', $currentRecord->tahun)
                  ->orWhere(function ($q2) use ($currentRecord) {
                      $q2->where('tahun', $currentRecord->tahun)
                         ->where('bulan', '<', $currentRecord->bulan);
                  })
                  ->orWhere(function ($q3) use ($currentRecord) {
                      $q3->where('tahun', $currentRecord->tahun)
                         ->where('bulan', $currentRecord->bulan)
                         ->where('minggu', '<', $currentRecord->minggu);
                  });
            })
            ->orderBy('tahun', 'desc')
            ->orderBy('bulan', 'desc')
            ->orderBy('minggu', 'desc')
            ->orderBy('id', 'desc')
            ->first();
    }

    /**
     * Get the primary IPH change data.
     */
    public function getPrimaryIphChange(): array
    {
        $current = $this->getLatestForPrimaryRegion();
        
        if (!$current) {
            return [
                'current' => null,
                'previous' => null,
                'change' => null,
                'has_data' => false,
            ];
        }

        $previous = $this->getPreviousForPrimaryRegion($current);
        
        $change = null;
        if ($previous) {
            $change = (float) $current->perubahan_iph - (float) $previous->perubahan_iph;
        }

        return [
            'current' => $current,
            'previous' => $previous,
            'change' => $change,
            'has_data' => true,
        ];
    }

    /**
     * Get latest IPH for the four configured regions for comparison.
     * It uses the exact SAME tahun, bulan, minggu as the primary region's latest record.
     */
    public function getLatestComparison(): Collection
    {
        $targetKodes = ['3515', '3516', '3517', '3576'];
        $regions = Region::whereIn('kode_kab_kota', $targetKodes)->get();
        
        $primaryLatest = $this->getLatestForPrimaryRegion();
        
        $comparison = collect();

        foreach ($regions as $region) {
            $latestIph = null;
            
            if ($primaryLatest) {
                $latestIph = IphIndex::with(['commodities' => function($q) {
                    $q->orderBy('urutan', 'asc');
                }])->where('region_id', $region->id)
                    ->where('tahun', $primaryLatest->tahun)
                    ->where('bulan', $primaryLatest->bulan)
                    ->where('minggu', $primaryLatest->minggu)
                    ->first();
            }
                
            $comparison->push([
                'region' => $region,
                'is_primary' => $region->kode_kab_kota === '3516',
                'iph' => $latestIph,
                'has_data' => $latestIph !== null,
            ]);
        }

        return $comparison;
    }

    /**
     * Get historical trend for the primary region (and optionally others).
     * Limit to the most recent $limit periods.
     */
    public function getHistoricalTrend(int $limit = 12): array
    {
        $primaryRegion = Region::where('kode_kab_kota', '3516')->first();
        if (!$primaryRegion) return ['dates' => [], 'series' => []];

        $targetKodes = ['3515', '3516', '3517', '3576'];
        
        // Find latest unique periods
        $periods = IphIndex::whereHas('region', function ($q) use ($targetKodes) {
                $q->whereIn('kode_kab_kota', $targetKodes);
            })
            ->select('tahun', 'bulan', 'minggu')
            ->distinct()
            ->orderBy('tahun', 'desc')
            ->orderBy('bulan', 'desc')
            ->orderBy('minggu', 'desc')
            ->limit($limit)
            ->get()
            ->toArray();
            
        // We want chronologically ascending for the chart
        $periods = array_reverse($periods);

        $regions = Region::whereIn('kode_kab_kota', $targetKodes)
            // Ensure Mojokerto is first or visually emphasized in data order
            ->orderByRaw("CASE kode_kab_kota WHEN '3516' THEN 1 WHEN '3515' THEN 2 WHEN '3517' THEN 3 WHEN '3576' THEN 4 ELSE 5 END")
            ->get();
            
        $series = [];
        foreach ($regions as $region) {
            $data = [];
            foreach ($periods as $period) {
                $record = IphIndex::where('region_id', $region->id)
                    ->where('tahun', $period['tahun'])
                    ->where('bulan', $period['bulan'])
                    ->where('minggu', $period['minggu'])
                    ->first();
                    
                $data[] = $record ? (float) $record->perubahan_iph : null;
            }
            
            $series[] = [
                'name' => $region->nama,
                'data' => $data,
                'kode' => $region->kode_kab_kota,
            ];
        }

        // Format labels for display
        $formattedDates = array_map(function($period) {
            $bulanNames = [
                1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
                5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
                9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des'
            ];
            $bulanName = $bulanNames[$period['bulan']] ?? $period['bulan'];
            return "M" . $period['minggu'] . " " . $bulanName . " " . $period['tahun'];
        }, $periods);

        return [
            'dates' => $formattedDates,
            'series' => $series,
            'raw_dates' => $periods,
        ];
    }
}
