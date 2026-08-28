<?php

namespace App\Console\Commands;

use App\Models\Variant;
use App\Services\Sp2kpService;
use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class SyncSp2kpVariants extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sp2kp:sync-variants';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Synchronize master variants from SP2KP API';

    /**
     * Execute the console command.
     */
    public function handle(Sp2kpService $sp2kpService)
    {
        $this->info('Starting SP2KP variants synchronization...');
        Log::info('Synchronization started for SP2KP variants.');

        try {
            $apiVariants = $sp2kpService->fetchVariants();
        } catch (Exception $e) {
            $this->error('Failed to fetch variants: ' . $e->getMessage());
            Log::error('SP2KP synchronization failed: ' . $e->getMessage());
            return Command::FAILURE;
        }

        $totalReceived = count($apiVariants);
        $this->info("Received {$totalReceived} variants from API.");
        Log::info("Received {$totalReceived} variants from SP2KP API.");

        $createdCount = 0;
        $updatedCount = 0;

        foreach ($apiVariants as $variantData) {
            $sp2kpId = (string) ($variantData['id'] ?? '');
            
            if (empty($sp2kpId)) {
                Log::warning('Skipping variant with empty ID', ['data' => $variantData]);
                continue;
            }

            $nama = trim(strip_tags($variantData['nama'] ?? ''));
            
            if (empty($nama)) {
                Log::warning('Skipping variant with empty or invalid name', ['data' => $variantData]);
                continue;
            }

            $kode = $variantData['kode'] ?? null;
            $komoditas = $variantData['komoditas']['nama'] ?? null;
            $satuan = $variantData['satuan']['display'] ?? null;
            
            $isPublic = isset($variantData['is_public']) ? (bool) $variantData['is_public'] : true;
            $isActive = isset($variantData['is_active']) ? (bool) $variantData['is_active'] : true;

            $existingVariant = Variant::where('sp2kp_variant_id', $sp2kpId)->first();

            if ($existingVariant) {
                // Determine if an update is needed to avoid unnecessary writes (excluding is_active and is_public so user's manual changes are preserved)
                $needsUpdate = $existingVariant->nama !== $nama ||
                    $existingVariant->kode !== $kode ||
                    $existingVariant->komoditas !== $komoditas ||
                    $existingVariant->satuan !== $satuan;

                if ($needsUpdate) {
                    $existingVariant->update([
                        'nama' => $nama,
                        'kode' => $kode,
                        'komoditas' => $komoditas,
                        'satuan' => $satuan,
                    ]);
                    $updatedCount++;
                }
            } else {
                Variant::create([
                    'sp2kp_variant_id' => $sp2kpId,
                    'nama' => $nama,
                    'kode' => $kode,
                    'komoditas' => $komoditas,
                    'satuan' => $satuan,
                    'is_public' => $isPublic,
                    'is_active' => $isActive,
                ]);
                $createdCount++;
            }
        }

        $this->info("Synchronization completed. Created: {$createdCount}, Updated: {$updatedCount}.");
        Log::info("SP2KP variants synchronization completed.", [
            'total_received' => $totalReceived,
            'created' => $createdCount,
            'updated' => $updatedCount,
        ]);

        return Command::SUCCESS;
    }
}
