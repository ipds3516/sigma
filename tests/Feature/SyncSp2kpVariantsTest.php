<?php

namespace Tests\Feature;

use App\Models\Variant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class SyncSp2kpVariantsTest extends TestCase
{
    use RefreshDatabase;

    public function test_successful_synchronization_creates_variants()
    {
        Http::fake([
            'api-sp2kp.kemendag.go.id/*' => Http::response([
                'data' => [
                    [
                        'id' => 13,
                        'kode' => '122001',
                        'nama' => 'Bawang Merah',
                        'komoditas' => ['nama' => 'Bawang'],
                        'satuan' => ['display' => 'kg'],
                        'is_public' => true,
                        'is_active' => true,
                    ],
                    [
                        'id' => 38,
                        'nama' => 'Bawang Putih Honan',
                    ],
                ],
            ], 200),
        ]);

        $this->artisan('sp2kp:sync-variants')
            ->expectsOutputToContain('Received 2 variants')
            ->expectsOutputToContain('Created: 2, Updated: 0')
            ->assertSuccessful();

        $this->assertDatabaseCount('variants', 2);
        $this->assertDatabaseHas('variants', [
            'sp2kp_variant_id' => '13',
            'nama' => 'Bawang Merah',
            'komoditas' => 'Bawang',
            'satuan' => 'kg',
            'is_public' => 1,
            'is_active' => 1,
        ]);
        $this->assertDatabaseHas('variants', [
            'sp2kp_variant_id' => '38',
            'nama' => 'Bawang Putih Honan',
            'komoditas' => null,
            'satuan' => null,
            'is_public' => 1,
            'is_active' => 1,
        ]);
    }

    public function test_repeated_synchronization_updates_variants()
    {
        Variant::create([
            'sp2kp_variant_id' => '13',
            'nama' => 'Bawang Merah Lama',
            'komoditas' => 'Sayuran',
            'satuan' => 'ons',
            'is_public' => false,
            'is_active' => false,
        ]);

        Http::fake([
            'api-sp2kp.kemendag.go.id/*' => Http::response([
                'data' => [
                    [
                        'id' => 13,
                        'kode' => '122001',
                        'nama' => 'Bawang Merah',
                        'komoditas' => ['nama' => 'Bawang'],
                        'satuan' => ['display' => 'kg'],
                        'is_public' => true,
                        'is_active' => true,
                    ],
                ],
            ], 200),
        ]);

        $this->artisan('sp2kp:sync-variants')
            ->expectsOutputToContain('Created: 0, Updated: 1')
            ->assertSuccessful();

        $this->assertDatabaseCount('variants', 1);
        $this->assertDatabaseHas('variants', [
            'sp2kp_variant_id' => '13',
            'nama' => 'Bawang Merah',
            'komoditas' => 'Bawang',
            'satuan' => 'kg',
            'is_public' => 1,
            'is_active' => 1,
        ]);
    }

    public function test_api_failure_does_not_modify_database()
    {
        Variant::create([
            'sp2kp_variant_id' => '13',
            'nama' => 'Bawang Merah',
        ]);

        Http::fake([
            'api-sp2kp.kemendag.go.id/*' => Http::response('Server Error', 500),
        ]);

        $this->artisan('sp2kp:sync-variants')
            ->expectsOutputToContain('Failed to fetch variants')
            ->assertFailed();

        $this->assertDatabaseCount('variants', 1);
    }

    public function test_empty_data_handled_safely()
    {
        Http::fake([
            'api-sp2kp.kemendag.go.id/*' => Http::response([
                'data' => [],
            ], 200),
        ]);

        $this->artisan('sp2kp:sync-variants')
            ->expectsOutputToContain('Received 0 variants')
            ->assertSuccessful();

        $this->assertDatabaseCount('variants', 0);
    }

    public function test_null_data_handled_as_failure()
    {
        Http::fake([
            'api-sp2kp.kemendag.go.id/*' => Http::response([
                'data' => null,
            ], 200),
        ]);

        $this->artisan('sp2kp:sync-variants')
            ->expectsOutputToContain('Failed to fetch variants')
            ->assertFailed();

        $this->assertDatabaseCount('variants', 0);
    }
}
