<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class BackfillBulogPrices extends Command
{
    protected $signature = 'sp2kp:backfill-bulog {--days=30}';

    protected $description = 'Backfill Bulog data for surrounding regions';

    public function handle(\App\Services\Sp2kpService $sp2kpService)
    {
        $days = (int) $this->option('days');
        $variants = \App\Models\Variant::whereIn('id', [6, 7, 8, 47])->get();
        $regions = \App\Models\Region::whereIn('kode_kab_kota', ['3515', '3517', '3576'])->get();
        
        $startDate = now()->subDays($days)->format('Y-m-d');
        $endDate = now()->format('Y-m-d');

        $this->info("Fetching historical data for {$regions->count()} regions, {$variants->count()} variants from {$startDate} to {$endDate}...");

        foreach ($regions as $region) {
            $this->info("Region: {$region->nama}");
            foreach ($variants as $variant) {
                $this->line("  - Variant: {$variant->nama}");
                try {
                    usleep(300000);
                    $data = $sp2kpService->fetchDailyPrices(
                        $variant->sp2kp_variant_id,
                        $startDate,
                        $endDate,
                        $region->kode_kab_kota
                    );

                    foreach ($data as $regionData) {
                        $daftarHarga = $regionData['daftarHarga'] ?? [];
                        foreach ($daftarHarga as $priceData) {
                            $date = $priceData['date'] ?? null;
                            $rawHarga = $priceData['harga'] ?? null;
                            if ($date && is_numeric($rawHarga) && floatval($rawHarga) > 0) {
                                \App\Models\DailyPrice::updateOrCreate(
                                    [
                                        'variant_id' => $variant->id,
                                        'region_id' => $region->id,
                                        'tanggal' => $date,
                                    ],
                                    [
                                        'harga' => floatval($rawHarga),
                                        'source' => 'SP2KP'
                                    ]
                                );
                            }
                        }
                    }
                } catch (\Exception $e) {
                    $this->error("Error: " . $e->getMessage());
                }
            }
        }
        $this->info("Backfill complete!");
    }
}
