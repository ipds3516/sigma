<?php

namespace App\Console\Commands;

use App\Models\DailyPrice;
use App\Models\Region;
use App\Models\SyncLog;
use App\Models\Variant;
use App\Services\Sp2kpService;
use Carbon\Carbon;
use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class ImportSp2kpPrices extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sp2kp:import-prices 
                            {--start=2025-01-01 : Start date (Y-m-d)} 
                            {--end= : End date (Y-m-d), defaults to today}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Import historical daily prices from SP2KP API';

    /**
     * Execute the console command.
     */
    public function handle(Sp2kpService $sp2kpService)
    {
        $startDateStr = $this->option('start');
        $endDateStr = $this->option('end') ?: Carbon::today()->format('Y-m-d');
        
        try {
            $globalStart = Carbon::parse($startDateStr)->startOfMonth();
        } catch (Exception $e) {
            $this->error("Invalid date format. Use Y-m-d.");
            return Command::FAILURE;
        }

        $region = Region::where('kode_kab_kota', '3516')->first();
        if (!$region) {
            $this->error("Primary region (Kabupaten Mojokerto - 3516) not found in database.");
            return Command::FAILURE;
        }

        $variants = Variant::where('is_public', true)->where('is_active', true)->get();
        
        if ($variants->isEmpty()) {
            $this->error("No active/public variants found in database. Run sp2kp:sync-variants first.");
            return Command::FAILURE;
        }

        $this->info("Starting historical SP2KP price import...");
        $this->info("Region: {$region->nama}");
        $this->info("Period: {$startDateStr} -> {$endDateStr}");
        $this->info("Variants: {$variants->count()}");
        
        $syncLog = SyncLog::create([
            'tanggal' => Carbon::today()->toDateString(),
            'status' => 'running',
            'started_at' => now(),
            'total_variant' => $variants->count(),
            'total_data' => 0,
        ]);

        $requestsSent = 0;
        $recordsReceived = 0;
        $recordsCreated = 0;
        $recordsUpdated = 0;
        $missingPrices = 0;
        $failedRequests = 0;
        
        $startTime = microtime(true);

        foreach ($variants as $index => $variant) {
            $this->info("\n[" . ($index + 1) . "/{$variants->count()}] {$variant->nama}");
            
            $currentMonth = $globalStart->copy();
            $actualEnd = Carbon::parse($endDateStr);
            $actualStart = Carbon::parse($startDateStr);
            
            while ($currentMonth->lte($actualEnd)) {
                $monthStart = $currentMonth->copy()->startOfMonth();
                $monthEnd = $currentMonth->copy()->endOfMonth();
                
                if ($monthStart->lt($actualStart)) {
                    $monthStart = $actualStart->copy();
                }

                if ($monthEnd->gt($actualEnd)) {
                    $monthEnd = $actualEnd->copy();
                }
                
                if ($monthStart->gt($monthEnd)) {
                    $currentMonth->addMonth();
                    continue;
                }

                $reqStart = $monthStart->format('Y-m-d');
                $reqEnd = $monthEnd->format('Y-m-d');
                
                $this->output->write("  {$currentMonth->format('Y-m')} ");
                
                try {
                    // Respect rate limit / backoff
                    usleep(300000); // 300ms
                    
                    $data = $sp2kpService->fetchDailyPrices(
                        $variant->sp2kp_variant_id,
                        $reqStart,
                        $reqEnd
                    );
                    
                    $requestsSent++;
                    $monthProcessed = 0;
                    
                    foreach ($data as $regionData) {
                        $daftarHarga = $regionData['daftarHarga'] ?? [];
                        
                        foreach ($daftarHarga as $priceData) {
                            $recordsReceived++;
                            $monthProcessed++;
                            
                            $dateStr = $priceData['date'] ?? null;
                            if (!$dateStr) continue;
                            
                            $rawHarga = $priceData['harga'] ?? null;
                            
                            // 0 means NULL
                            $harga = null;
                            if (is_numeric($rawHarga) && floatval($rawHarga) > 0) {
                                $harga = floatval($rawHarga);
                            } else {
                                $missingPrices++;
                            }

                            $existing = DailyPrice::where([
                                'variant_id' => $variant->id,
                                'region_id' => $region->id,
                                'tanggal' => $dateStr,
                            ])->first();

                            if ($existing) {
                                if ($existing->harga != $harga) {
                                    $existing->update([
                                        'harga' => $harga,
                                        'source' => 'SP2KP'
                                    ]);
                                    $recordsUpdated++;
                                }
                            } else {
                                DailyPrice::create([
                                    'variant_id' => $variant->id,
                                    'region_id' => $region->id,
                                    'tanggal' => $dateStr,
                                    'harga' => $harga,
                                    'source' => 'SP2KP'
                                ]);
                                $recordsCreated++;
                            }
                        }
                    }
                    
                    $this->info("✓ ({$monthProcessed} records)");
                    
                } catch (Exception $e) {
                    $failedRequests++;
                    $this->error("✗ Failed: " . $e->getMessage());
                    Log::error("Failed to fetch prices for {$variant->nama} ({$reqStart}-{$reqEnd}): " . $e->getMessage());
                    
                    sleep(2);
                }
                
                $currentMonth->addMonth();
            }
        }

        $duration = round(microtime(true) - $startTime, 2);

        $this->info("\n--- Import Summary ---");
        $this->info("Variants processed : {$variants->count()}");
        $this->info("Requests sent      : {$requestsSent}");
        $this->info("Records received   : {$recordsReceived}");
        $this->info("Records created    : {$recordsCreated}");
        $this->info("Records updated    : {$recordsUpdated}");
        $this->info("Missing/NULL prices: {$missingPrices}");
        $this->info("Failed requests    : {$failedRequests}");
        $this->info("Total duration     : {$duration}s");

        $status = 'success';
        if ($failedRequests > 0) {
            $status = ($recordsReceived > 0) ? 'partial' : 'failed';
        }

        $syncLog->update([
            'status' => $status,
            'total_data' => $recordsCreated + $recordsUpdated,
            'finished_at' => now(),
            'error_message' => $failedRequests > 0 ? "Encountered {$failedRequests} failed requests." : null,
        ]);

        return ($status === 'failed') ? Command::FAILURE : Command::SUCCESS;
    }
}
