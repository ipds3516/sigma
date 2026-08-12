<?php

namespace Tests\Feature;

use App\Models\DailyPrice;
use App\Models\Region;
use App\Models\Variant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ImportSp2kpPricesTest extends TestCase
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

    public function test_successful_price_response()
    {
        Http::fake([
            'api-sp2kp.kemendag.go.id/*' => Http::response([
                'status' => 'success',
                'data' => [
                    [
                        'kode' => '3516',
                        'wilayah' => 'Kabupaten Mojokerto',
                        'daftarHarga' => [
                            ['date' => '2025-01-02', 'harga' => 26000],
                            ['date' => '2025-01-03', 'harga' => 26500],
                        ]
                    ]
                ]
            ], 200)
        ]);

        $this->artisan('sp2kp:import-prices', ['--start' => '2025-01-01', '--end' => '2025-01-31'])
            ->assertSuccessful();

        $this->assertDatabaseCount('daily_prices', 2);
        $this->assertDatabaseHas('daily_prices', [
            'tanggal' => '2025-01-02',
            'harga' => 26000,
            'source' => 'SP2KP',
        ]);
        $this->assertDatabaseHas('daily_prices', [
            'tanggal' => '2025-01-03',
            'harga' => 26500,
        ]);
    }

    public function test_zero_price_becomes_null()
    {
        Http::fake([
            'api-sp2kp.kemendag.go.id/*' => Http::response([
                'status' => 'success',
                'data' => [
                    [
                        'daftarHarga' => [
                            ['date' => '2025-01-02', 'harga' => 0],
                        ]
                    ]
                ]
            ], 200)
        ]);

        $this->artisan('sp2kp:import-prices', ['--start' => '2025-01-01', '--end' => '2025-01-31'])
            ->assertSuccessful();

        $this->assertDatabaseHas('daily_prices', [
            'tanggal' => '2025-01-02',
            'harga' => null,
        ]);
    }

    public function test_duplicate_execution()
    {
        Http::fake([
            'api-sp2kp.kemendag.go.id/*' => Http::response([
                'status' => 'success',
                'data' => [
                    [
                        'daftarHarga' => [
                            ['date' => '2025-01-02', 'harga' => 26000],
                        ]
                    ]
                ]
            ], 200)
        ]);

        $this->artisan('sp2kp:import-prices', ['--start' => '2025-01-01', '--end' => '2025-01-31'])
            ->assertSuccessful();

        $this->artisan('sp2kp:import-prices', ['--start' => '2025-01-01', '--end' => '2025-01-31'])
            ->assertSuccessful();

        // Still only 1 record
        $this->assertDatabaseCount('daily_prices', 1);
    }

    public function test_api_failure()
    {
        Http::fake([
            'api-sp2kp.kemendag.go.id/*' => Http::response('Server Error', 500)
        ]);

        $this->artisan('sp2kp:import-prices', ['--start' => '2025-01-01', '--end' => '2025-01-31'])
            ->assertFailed();

        $this->assertDatabaseCount('daily_prices', 0);
    }

    public function test_null_data()
    {
        Http::fake([
            'api-sp2kp.kemendag.go.id/*' => Http::response([
                'status' => 'success',
                'data' => null
            ], 200)
        ]);

        $this->artisan('sp2kp:import-prices', ['--start' => '2025-01-01', '--end' => '2025-01-31'])
            ->assertSuccessful();

        $this->assertDatabaseCount('daily_prices', 0);
    }
}
