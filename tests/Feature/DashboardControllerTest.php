<?php

namespace Tests\Feature;

use App\Models\DailyPrice;
use App\Models\Region;
use App\Models\SyncLog;
use App\Models\Variant;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Tests\TestCase;

class DashboardControllerTest extends TestCase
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
        
        Config::set('sigma.early_warning.thresholds.waspada', 1.0);
        Config::set('sigma.early_warning.thresholds.siaga', 3.0);
    }

    public function test_dashboard_is_accessible_without_authentication()
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('Sistem Informasi Gejolak Monitoring Harga');
        $response->assertSee('Belum ada data tersedia');
    }

    public function test_dashboard_displays_latest_available_date_and_top_3()
    {
        $v1 = Variant::create(['sp2kp_variant_id' => '1', 'nama' => 'Item A', 'is_public' => true, 'is_active' => true]);
        $regionId = Region::first()->id;

        DailyPrice::create(['variant_id' => $v1->id, 'region_id' => $regionId, 'tanggal' => '2026-08-01', 'harga' => 10000]);
        DailyPrice::create(['variant_id' => $v1->id, 'region_id' => $regionId, 'tanggal' => '2026-08-02', 'harga' => 15000]); // +50%

        SyncLog::create([
            'tanggal' => '2026-08-02',
            'status' => 'success',
            'started_at' => now(),
            'finished_at' => now(),
            'total_variant' => 1,
            'total_data' => 1,
        ]);

        $response = $this->get('/');
        
        $response->assertStatus(200);
        
        // Ensure "Data terakhir" is shown
        $response->assertSee('02 Agustus 2026');
        
        // Ensure the Top 3 cards are rendered
        $response->assertSee('Item A');
        $response->assertSee('Rp15.000');
        $response->assertSee('Rp5.000');
        $response->assertSee('50,00%');
        
        // Ensure Early Warning counts
        $response->assertSee('Status Siaga');
        $response->assertSee('1 <span class="text-sm font-normal text-gray-500">Komoditas</span>', false);
    }
    
    public function test_dashboard_handles_missing_today_data_gracefully()
    {
        Carbon::setTestNow(Carbon::parse('2026-08-03 10:00:00', 'Asia/Jakarta'));
        
        $v1 = Variant::create(['sp2kp_variant_id' => '1', 'nama' => 'Item A', 'is_public' => true, 'is_active' => true]);
        $regionId = Region::first()->id;

        // Latest data is yesterday
        DailyPrice::create(['variant_id' => $v1->id, 'region_id' => $regionId, 'tanggal' => '2026-08-01', 'harga' => 10000]);
        DailyPrice::create(['variant_id' => $v1->id, 'region_id' => $regionId, 'tanggal' => '2026-08-02', 'harga' => 15000]);

        $response = $this->get('/');
        
        $response->assertStatus(200);
        
        // Ensure it displays yesterday's date
        $response->assertSee('02 Agustus 2026');
        
        // Ensure the fallback message is rendered safely
        $response->assertSee('Data terbaru hari ini belum tersedia di SP2KP.');
    }
}
