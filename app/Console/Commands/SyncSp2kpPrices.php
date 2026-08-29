<?php

namespace App\Console\Commands;

use App\Models\DailyPrice;
use App\Models\Region;
use App\Models\SyncLog;
use App\Models\Variant;
use App\Services\Sp2kpService;
use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class SyncSp2kpPrices extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sp2kp:sync-prices';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Automated daily synchronization for SP2KP prices';

    /**
     * Execute the console command.
     */
    public function handle(Sp2kpService $sp2kpService)
    {
        $now = now()->timezone('Asia/Jakarta');
        
        if ($now->isWeekend()) {
            $this->info("Today is a weekend. Skipping synchronization.");
            return Command::SUCCESS;
        }

        $targetDate = $now->format('Y-m-d');
        
        $region = Region::where('kode_kab_kota', '3516')->first();
        if (!$region) {
            $this->error("Primary region (Kabupaten Mojokerto - 3516) not found.");
            return Command::FAILURE;
        }

        $variants = Variant::where('is_public', true)->where('is_active', true)->get();
        if ($variants->isEmpty()) {
            $this->error("No active/public variants found.");
            return Command::FAILURE;
        }

        // Check if data is already fully synchronized for today (only count non-null prices).
        $existingCount = DailyPrice::where('region_id', $region->id)
            ->where('tanggal', $targetDate)
            ->whereNotNull('harga')
            ->whereIn('variant_id', $variants->pluck('id'))
            ->count();
            
        if ($existingCount >= $variants->count()) {
            $this->info("Data for {$targetDate} is already fully synchronized.");
            
            // Log that it was already up to date if we want, but requirement says "Do nothing"
            // So we just exit without API calls.
            return Command::SUCCESS;
        }

        $this->info("Starting automated daily sync for {$targetDate}...");
        
        $syncLog = SyncLog::create([
            'tanggal' => $targetDate,
            'status' => 'running',
            'started_at' => now(),
            'total_variant' => $variants->count(), // Estimate
            'total_data' => 0,
        ]);

        $recordsCreated = 0;
        $recordsUpdated = 0;
        $missingPrices = 0;
        $failedRequests = 0;
        $dataNotYetAvailable = false;
        
        // Define regions and variants to pull
        // 1. Kab Mojokerto (3516): ALL variants
        // 2. Sidoarjo (3515), Jombang (3517), Kota Mojokerto (3576): BULOG variants only (6, 7, 8, 47)
        $regionsToPull = [
            '3516' => $variants,
            '3515' => $variants->whereIn('id', [6, 7, 8, 47]),
            '3517' => $variants->whereIn('id', [6, 7, 8, 47]),
            '3576' => $variants->whereIn('id', [6, 7, 8, 47]),
        ];
        
        $allRegions = Region::all()->keyBy('kode_kab_kota');

        foreach ($regionsToPull as $kodeKabKota => $regionVariants) {
            $currentRegion = $allRegions->get($kodeKabKota);
            if (!$currentRegion) continue;
            
            $this->info("Pulling data for {$currentRegion->nama} ({$kodeKabKota})...");
            
            foreach ($regionVariants as $variant) {
                $existing = DailyPrice::where('variant_id', $variant->id)
                    ->where('region_id', $currentRegion->id)
                    ->where('tanggal', $targetDate)
                    ->first();
                    
                if ($existing && $existing->harga !== null) {
                    continue; 
                }

                try {
                    usleep(300000); // 300ms backoff
                    
                    $data = $sp2kpService->fetchDailyPrices(
                        $variant->sp2kp_variant_id,
                        $targetDate,
                        $targetDate,
                        $kodeKabKota
                    );

                    $foundDataForToday = false;
                    
                    foreach ($data as $regionData) {
                        $daftarHarga = $regionData['daftarHarga'] ?? [];
                        
                        foreach ($daftarHarga as $priceData) {
                            if (($priceData['date'] ?? null) === $targetDate) {
                                $foundDataForToday = true;
                                
                                $rawHarga = $priceData['harga'] ?? null;
                                $harga = null;
                                
                                if (is_numeric($rawHarga) && floatval($rawHarga) > 0) {
                                    $harga = floatval($rawHarga);
                                } else {
                                    $missingPrices++;
                                }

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
                                        'region_id' => $currentRegion->id,
                                        'tanggal' => $targetDate,
                                        'harga' => $harga,
                                        'source' => 'SP2KP'
                                    ]);
                                    $recordsCreated++;
                                }
                            }
                        }
                    }
                    
                    if (!$foundDataForToday && $kodeKabKota === '3516') {
                        $dataNotYetAvailable = true;
                    }

                } catch (Exception $e) {
                    $failedRequests++;
                    Log::error("Daily sync failed for {$variant->nama} in {$kodeKabKota}: " . $e->getMessage());
                    sleep(2);
                }
            }
        }

        $status = 'success';
        $errorMessage = null;

        if ($failedRequests > 0) {
            $status = ($recordsCreated > 0 || $recordsUpdated > 0) ? 'partial' : 'failed';
            $errorMessage = "Encountered {$failedRequests} failed API requests.";
        } elseif ($dataNotYetAvailable) {
            $status = ($recordsCreated > 0 || $recordsUpdated > 0) ? 'partial' : 'failed';
            $errorMessage = "Data not yet available on SP2KP for some variants.";
        }

        $syncLog->update([
            'status' => $status,
            'total_data' => $recordsCreated + $recordsUpdated,
            'finished_at' => now(),
            'error_message' => $errorMessage,
        ]);

        $this->info("Daily sync completed. Created: {$recordsCreated}, Updated: {$recordsUpdated}.");
        
        return ($status === 'failed' && $failedRequests > 0) ? Command::FAILURE : Command::SUCCESS;
    }
}
