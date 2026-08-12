<?php

namespace Tests\Feature;

use App\Models\DailyPrice;
use App\Models\Region;
use App\Models\Variant;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class SyncSp2kpPricesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Region::create([
            'kode_provinsi' => '35',
            'kode_kab_kota' => '3516',
            'nama' => 'Kabupaten Mojokerto',
            'is_primary' => true,
        ]);

        Variant::create([
            'sp2kp_variant_id' => '13',
            'nama' => 'Bawang Merah',
            'is_public' => true,
            'is_active' => true,
        ]);
    }

    public function test_weekend_execution_is_skipped()
    {
        // Mock a weekend date (e.g. Saturday)
        Carbon::setTestNow(Carbon::parse('2026-08-15 10:15:00', 'Asia/Jakarta'));

        $this->artisan('sp2kp:sync-prices')
            ->expectsOutputToContain('Today is a weekend. Skipping synchronization.')
            ->assertSuccessful();

        $this->assertDatabaseCount('daily_prices', 0);
    }

    public function test_data_already_synchronized()
    {
        Carbon::setTestNow(Carbon::parse('2026-08-12 10:15:00', 'Asia/Jakarta')); // Wednesday

        $region = Region::first();
        $variant = Variant::first();
        
        DailyPrice::create([
            'variant_id' => $variant->id,
            'region_id' => $region->id,
            'tanggal' => '2026-08-12',
            'harga' => 25000,
        ]);

        $this->artisan('sp2kp:sync-prices')
            ->expectsOutputToContain('Data for 2026-08-12 is already fully synchronized.')
            ->assertSuccessful();
    }

    public function test_data_not_yet_available()
    {
        Carbon::setTestNow(Carbon::parse('2026-08-12 10:15:00', 'Asia/Jakarta'));

        // API returns data, but not for today
        Http::fake([
            'api-sp2kp.kemendag.go.id/*' => Http::response([
                'status' => 'success',
                'data' => [
                    [
                        'daftarHarga' => [
                            ['date' => '2026-08-11', 'harga' => 25000], // Yesterday's data
                        ]
                    ]
                ]
            ], 200)
        ]);

        $this->artisan('sp2kp:sync-prices')
            ->assertFailed();

        $this->assertDatabaseHas('sync_logs', [
            'status' => 'failed',
            'error_message' => 'Data not yet available on SP2KP for some variants.',
        ]);
    }

    public function test_data_available_and_inserted()
    {
        Carbon::setTestNow(Carbon::parse('2026-08-12 10:15:00', 'Asia/Jakarta'));

        Http::fake([
            'api-sp2kp.kemendag.go.id/*' => Http::response([
                'status' => 'success',
                'data' => [
                    [
                        'daftarHarga' => [
                            ['date' => '2026-08-12', 'harga' => 26000],
                        ]
                    ]
                ]
            ], 200)
        ]);

        $this->artisan('sp2kp:sync-prices')
            ->expectsOutputToContain('Daily sync completed. Created: 1')
            ->assertSuccessful();

        $this->assertDatabaseHas('daily_prices', [
            'tanggal' => '2026-08-12',
            'harga' => 26000,
        ]);
    }

    public function test_http_429_handled_with_failure()
    {
        Carbon::setTestNow(Carbon::parse('2026-08-12 10:15:00', 'Asia/Jakarta'));

        Http::fake([
            'api-sp2kp.kemendag.go.id/*' => Http::response('Too Many Requests', 429)
        ]);

        $this->artisan('sp2kp:sync-prices')
            ->assertFailed();

        $this->assertDatabaseHas('sync_logs', [
            'status' => 'failed',
            'error_message' => 'Encountered 1 failed API requests.',
        ]);
    }
}
