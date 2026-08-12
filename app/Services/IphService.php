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
            ->orderBy('periode_akhir', 'desc')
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
            ->where('periode_akhir', '<', $currentRecord->periode_akhir)
            ->orderBy('periode_akhir', 'desc')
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
            $change = (float) $current->nilai_iph - (float) $previous->nilai_iph;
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
     */
    public function getLatestComparison(): Collection
    {
        $targetKodes = ['3515', '3516', '3517', '3576'];
        $regions = Region::whereIn('kode_kab_kota', $targetKodes)->get();
        
        $comparison = collect();

        foreach ($regions as $region) {
            $latestIph = IphIndex::where('region_id', $region->id)
                ->orderBy('periode_akhir', 'desc')
                ->orderBy('id', 'desc')
                ->first();
                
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

        // Fetch distinct latest periods across all targeted regions to build a unified timeline
        $targetKodes = ['3515', '3516', '3517', '3576'];
        
        // Find latest unique periode_akhir dates
        $periods = IphIndex::whereHas('region', function ($q) use ($targetKodes) {
                $q->whereIn('kode_kab_kota', $targetKodes);
            })
            ->select('periode_akhir')
            ->distinct()
            ->orderBy('periode_akhir', 'desc')
            ->limit($limit)
            ->pluck('periode_akhir')
            ->toArray();
            
        // We want chronologically ascending for the chart
        $periods = array_reverse($periods);

        $regions = Region::whereIn('kode_kab_kota', $targetKodes)
            // Ensure Mojokerto is first or visually emphasized in data order
            ->orderByRaw("FIELD(kode_kab_kota, '3516', '3515', '3517', '3576')")
            ->get();
            
        $series = [];
        foreach ($regions as $region) {
            $data = [];
            foreach ($periods as $period) {
                $record = IphIndex::where('region_id', $region->id)
                    ->where('periode_akhir', $period)
                    ->first();
                    
                $data[] = $record ? (float) $record->nilai_iph : null;
            }
            
            $series[] = [
                'name' => $region->nama,
                'data' => $data,
                'kode' => $region->kode_kab_kota,
            ];
        }

        // Format dates for display
        $formattedDates = array_map(function($date) {
            return \Carbon\Carbon::parse($date)->locale('id')->translatedFormat('d M Y');
        }, $periods);

        return [
            'dates' => $formattedDates,
            'series' => $series,
            'raw_dates' => $periods,
        ];
    }
}
