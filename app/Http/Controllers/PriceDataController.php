<?php

namespace App\Http\Controllers;

use App\Models\DailyPrice;
use App\Models\Region;
use App\Models\Variant;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PriceDataController extends Controller
{
    public function index(Request $request): Response|StreamedResponse
    {
        $region = Region::where('kode_kab_kota', '3516')->first();

        $variantsQuery = Variant::where('is_active', true)
            ->where('is_public', true)
            ->orderBy('nama');

        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $perPage = (int) $request->input('per_page', 20);
        if (! in_array($perPage, [10, 20, 50, 100], true)) {
            $perPage = 20;
        }

        $variantIds = $request->input('variant_id');
        if (! is_array($variantIds)) {
            $variantIds = $variantIds ? [$variantIds] : [];
        }
        $variantIds = array_values(array_filter(array_map('intval', $variantIds)));

        $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'variant_id' => 'nullable',
            'variant_id.*' => 'exists:variants,id',
        ]);

        if (! $region) {
            $today = now()->format('Y-m-d');

            return Inertia::render('DataHarga', [
                'variantsPaginated' => [
                    'data' => [],
                    'current_page' => 1,
                    'last_page' => 1,
                    'per_page' => $perPage,
                    'total' => 0,
                    'from' => 0,
                ],
                'allVariantsList' => [],
                'matrix' => [],
                'latestDates' => [],
                'startDate' => $startDate ?: $today,
                'endDate' => $endDate ?: $today,
                'variantIds' => $variantIds,
            ]);
        }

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
            sort($latestDates);
        }

        $latestDates = array_map(function ($date) {
            return $date instanceof Carbon ? $date->format('Y-m-d') : (string) $date;
        }, $latestDates);

        if (! empty($latestDates)) {
            if (! $endDate) {
                $endDate = max($latestDates);
            }
            if (! $startDate) {
                $startDate = min($latestDates);
            }
        } else {
            $startDate = $startDate ?: now()->format('Y-m-d');
            $endDate = $endDate ?: now()->format('Y-m-d');
        }

        if ($request->has('export') && $request->input('export') === 'csv') {
            $exportQuery = DailyPrice::with('variant')
                ->where('region_id', $region->id)
                ->whereDate('tanggal', '>=', $startDate)
                ->whereDate('tanggal', '<=', $endDate);

            if (! empty($variantIds)) {
                $exportQuery->whereIn('variant_id', $variantIds);
            }

            $exportQuery->orderBy('tanggal', 'desc')->orderBy('variant_id', 'asc');

            return $this->exportCsv($exportQuery->get());
        }

        if (! empty($variantIds)) {
            $variantsQuery->whereIn('id', $variantIds);
        }

        $variantsPaginated = $variantsQuery->paginate($perPage)->withQueryString();
        $allVariantsList = Variant::where('is_active', true)
            ->where('is_public', true)
            ->orderBy('nama')
            ->get(['id', 'nama', 'satuan']);

        $matrix = [];
        $paginatedVariantIds = $variantsPaginated->pluck('id')->toArray();

        if (! empty($paginatedVariantIds) && ! empty($latestDates)) {
            $minDate = min($latestDates);

            $pricesInRange = DailyPrice::where('region_id', $region->id)
                ->whereIn('variant_id', $paginatedVariantIds)
                ->whereIn('tanggal', $latestDates)
                ->get()
                ->groupBy('variant_id');

            $previousPrices = DailyPrice::where('region_id', $region->id)
                ->whereIn('variant_id', $paginatedVariantIds)
                ->where('tanggal', '<', $minDate)
                ->whereNotNull('harga')
                ->orderBy('tanggal', 'desc')
                ->get()
                ->groupBy('variant_id');

            foreach ($variantsPaginated as $variant) {
                $variantPrices = isset($pricesInRange[$variant->id])
                    ? $pricesInRange[$variant->id]->keyBy(fn ($p) => $p->tanggal instanceof Carbon ? $p->tanggal->format('Y-m-d') : (string) $p->tanggal)
                    : collect();

                $lastKnownPrice = isset($previousPrices[$variant->id])
                    ? $previousPrices[$variant->id]->first()->harga
                    : null;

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

        return Inertia::render('DataHarga', [
            'variantsPaginated' => [
                'data' => $variantsPaginated->items(),
                'current_page' => $variantsPaginated->currentPage(),
                'last_page' => $variantsPaginated->lastPage(),
                'per_page' => $variantsPaginated->perPage(),
                'total' => $variantsPaginated->total(),
                'from' => $variantsPaginated->firstItem() ?? 0,
            ],
            'allVariantsList' => $allVariantsList,
            'matrix' => $matrix,
            'latestDates' => $latestDates,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'variantIds' => $variantIds,
        ]);
    }

    public function exportCsv($data): StreamedResponse
    {
        $filename = 'data_harga_mojokerto_' . now()->format('YmdHis') . '.csv';

        $headers = [
            'Content-type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=$filename",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $columns = ['Tanggal', 'Komoditas', 'Harga', 'Satuan'];

        $callback = function () use ($data, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($data as $row) {
                fputcsv($file, [
                    $row->tanggal instanceof Carbon ? $row->tanggal->format('Y-m-d') : $row->tanggal,
                    $row->variant->nama ?? '-',
                    $row->harga !== null
                        ? ((float) $row->harga == (int) $row->harga ? (int) $row->harga : $row->harga)
                        : '-',
                    $row->variant->satuan ?? '-',
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
