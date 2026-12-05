<?php

namespace App\Http\Controllers;

use App\Models\DailyPrice;
use App\Models\Region;
use App\Models\Variant;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Inertia\Inertia;
use Inertia\Response;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Common\Entity\Style\Border;
use OpenSpout\Common\Entity\Style\BorderPart;
use OpenSpout\Common\Entity\Style\CellAlignment;
use OpenSpout\Common\Entity\Style\CellVerticalAlignment;
use OpenSpout\Common\Entity\Style\Style;
use OpenSpout\Writer\XLSX\Options as XlsxOptions;
use OpenSpout\Writer\XLSX\Writer as XlsxWriter;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PriceDataController extends Controller
{
    /**
     * Menampilkan matriks data harga harian, perubahan nominal (Delta Rp),
     * dan persentase perubahan (Delta %) untuk wilayah utama (kode BPS: 3516).
     * Untuk adaptasi daerah lain, sesuaikan nilai kode_kab_kota di bawah.
     */
    public function index(Request $request): Response|StreamedResponse|BinaryFileResponse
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
            $datesQuery->whereDate('tanggal', '>=', $startDate)
                ->whereDate('tanggal', '<=', $endDate)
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

        if (! empty($variantIds)) {
            $variantsQuery->whereIn('id', $variantIds);
        }

        if ($request->has('export')) {
            $exportVariants = (clone $variantsQuery)->get();

            if ($request->input('export') === 'xlsx') {
                return $this->exportMatrixXlsx($exportVariants, $region, $latestDates);
            }

            if ($request->input('export') === 'csv') {
                return $this->exportMatrixCsv($exportVariants, $region, $latestDates);
            }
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

    /**
     * Menyiapkan header dan baris matriks harga harian untuk ekspor Excel/CSV
     * dengan susunan tanggal menyamping sesuai tampilan tabel web.
     *
     * @return array{columns: array<int, string>, rows: array<int, array<int, int|float|string>>}
     */
    protected function buildMatrixExportData(Collection $variants, Region $region, array $dates): array
    {
        $dateHeaders = array_map(
            fn (string $date) => Carbon::parse($date)->locale('id')->translatedFormat('j M Y'),
            $dates
        );
        $columns = array_merge(['No', 'Komoditas', 'Satuan'], $dateHeaders);

        $variantIds = $variants->pluck('id')->toArray();
        $pricesByVariant = (! empty($variantIds) && ! empty($dates))
            ? DailyPrice::where('region_id', $region->id)
                ->whereIn('variant_id', $variantIds)
                ->whereDate('tanggal', '>=', min($dates))
                ->whereDate('tanggal', '<=', max($dates))
                ->get()
                ->groupBy('variant_id')
            : collect();

        $rows = [];
        foreach ($variants->values() as $index => $variant) {
            $variantPrices = isset($pricesByVariant[$variant->id])
                ? $pricesByVariant[$variant->id]->keyBy(
                    fn ($p) => $p->tanggal instanceof Carbon ? $p->tanggal->format('Y-m-d') : (string) $p->tanggal
                )
                : collect();

            $row = [
                $index + 1,
                $variant->nama ?? '-',
                $variant->satuan ?? '-',
            ];

            foreach ($dates as $date) {
                $record = $variantPrices->get($date);
                $harga = $record?->harga;
                $row[] = $harga !== null
                    ? ((float) $harga == (int) $harga ? (int) $harga : (float) $harga)
                    : '-';
            }

            $rows[] = $row;
        }

        return [
            'columns' => $columns,
            'rows' => $rows,
        ];
    }

    /**
     * Mengunduh hasil filter data harga harian dalam format Excel (.xlsx)
     * yang rapi, terformat angka, dan tanggal tersusun menyamping.
     */
    public function exportMatrixXlsx(Collection $variants, Region $region, array $dates): BinaryFileResponse
    {
        $filename = 'data_harga_mojokerto_' . now()->format('YmdHis') . '.xlsx';
        $tempPath = tempnam(sys_get_temp_dir(), 'sigma_xlsx_') . '.xlsx';

        $data = $this->buildMatrixExportData($variants, $region, $dates);
        $columns = $data['columns'];
        $rows = $data['rows'];

        $options = new XlsxOptions();
        $options->setColumnWidth(6, 1);
        $options->setColumnWidth(32, 2);
        $options->setColumnWidth(11, 3);
        if (count($columns) > 3) {
            $options->setColumnWidthForRange(15, 4, count($columns));
        }

        $thinBorder = new Border(
            new BorderPart(Border::TOP, 'D4D4D8', Border::WIDTH_THIN, Border::STYLE_SOLID),
            new BorderPart(Border::RIGHT, 'D4D4D8', Border::WIDTH_THIN, Border::STYLE_SOLID),
            new BorderPart(Border::BOTTOM, 'D4D4D8', Border::WIDTH_THIN, Border::STYLE_SOLID),
            new BorderPart(Border::LEFT, 'D4D4D8', Border::WIDTH_THIN, Border::STYLE_SOLID),
        );

        $titleStyle = (new Style())
            ->setFontBold()
            ->setFontSize(13)
            ->setFontColor('C15100');

        $subtitleStyle = (new Style())
            ->setFontSize(10)
            ->setFontColor('52525B');

        $headerStyle = (new Style())
            ->setFontBold()
            ->setFontSize(11)
            ->setFontColor('FFFFFF')
            ->setBackgroundColor('EC7303')
            ->setCellAlignment(CellAlignment::CENTER)
            ->setCellVerticalAlignment(CellVerticalAlignment::CENTER)
            ->setBorder($thinBorder);

        $centerStyle = (new Style())
            ->setCellAlignment(CellAlignment::CENTER)
            ->setCellVerticalAlignment(CellVerticalAlignment::CENTER)
            ->setBorder($thinBorder);

        $textLeftStyle = (new Style())
            ->setCellAlignment(CellAlignment::LEFT)
            ->setCellVerticalAlignment(CellVerticalAlignment::CENTER)
            ->setBorder($thinBorder);

        $priceStyle = (new Style())
            ->setCellAlignment(CellAlignment::RIGHT)
            ->setCellVerticalAlignment(CellVerticalAlignment::CENTER)
            ->setFormat('#,##0')
            ->setBorder($thinBorder);

        $writer = new XlsxWriter($options);
        $writer->openToFile($tempPath);

        $writer->addRow(Row::fromValues(
            ['SIGMA — Data Harga Harian Komoditas Pangan (' . ($region->nama ?? 'Kabupaten Mojokerto') . ')'],
            $titleStyle
        ));

        $periodText = ! empty($dates)
            ? Carbon::parse(min($dates))->locale('id')->translatedFormat('d F Y')
                . ' s.d. '
                . Carbon::parse(max($dates))->locale('id')->translatedFormat('d F Y')
            : '-';
        $writer->addRow(Row::fromValues(
            ['Sumber: SP2KP Kemendag RI | Periode: ' . $periodText . ' | Satuan Harga: Rupiah (Rp)'],
            $subtitleStyle
        ));
        $writer->addRow(Row::fromValues([]));
        $writer->addRow(Row::fromValues($columns, $headerStyle));

        $columnStyles = [
            0 => $centerStyle,
            1 => $textLeftStyle,
            2 => $centerStyle,
        ];
        for ($colIdx = 3; $colIdx < count($columns); $colIdx++) {
            $columnStyles[$colIdx] = $priceStyle;
        }

        foreach ($rows as $rowValues) {
            $writer->addRow(Row::fromValuesWithStyles($rowValues, null, $columnStyles));
        }

        $writer->close();

        return response()->download($tempPath, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend(true);
    }

    /**
     * Mengunduh hasil filter data harga harian dalam format matriks CSV
     * dengan susunan tanggal menyamping sesuai tampilan tabel web.
     */
    public function exportMatrixCsv(Collection $variants, Region $region, array $dates): StreamedResponse
    {
        $filename = 'data_harga_mojokerto_' . now()->format('YmdHis') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=$filename",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $data = $this->buildMatrixExportData($variants, $region, $dates);

        $callback = function () use ($data) {
            $file = fopen('php://output', 'w');
            // Tambahkan UTF-8 BOM agar Microsoft Excel membaca karakter & pemisah dengan rapi
            fwrite($file, "\xEF\xBB\xBF");
            fputcsv($file, $data['columns']);

            foreach ($data['rows'] as $row) {
                fputcsv($file, $row);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
