<?php

namespace Tests\Feature;

use App\Models\DailyPrice;
use App\Models\Region;
use App\Models\SyncLog;
use App\Models\Variant;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Inertia\Testing\AssertableInertia as Assert;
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
        $response->assertInertia(fn (Assert $page) => $page
            ->component('Dashboard')
            ->has('top3', 0)
            ->where('summary.Aman', 0)
            ->where('summary.Waspada', 0)
            ->where('summary.Siaga', 0)
        );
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
        $response->assertInertia(fn (Assert $page) => $page
            ->component('Dashboard')
            ->where('appMeta.latestDateFormatted', '02 Agustus 2026')
            ->has('top3', 1)
            ->where('top3.0.variant_name', 'Item A')
            ->where('top3.0.current_price', fn ($val) => (int) $val === 15000)
            ->where('top3.0.delta_price', fn ($val) => (int) $val === 5000)
            ->where('top3.0.percentage_change', fn ($val) => round((float) $val, 2) === 50.0)
            ->where('summary.Siaga', 1)
        );
    }

    public function test_dashboard_handles_missing_today_data_gracefully()
    {
        Carbon::setTestNow(Carbon::parse('2026-08-03 10:00:00', 'Asia/Jakarta'));

        $v1 = Variant::create(['sp2kp_variant_id' => '1', 'nama' => 'Item A', 'is_public' => true, 'is_active' => true]);
        $regionId = Region::first()->id;

        DailyPrice::create(['variant_id' => $v1->id, 'region_id' => $regionId, 'tanggal' => '2026-08-01', 'harga' => 10000]);
        DailyPrice::create(['variant_id' => $v1->id, 'region_id' => $regionId, 'tanggal' => '2026-08-02', 'harga' => 15000]);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertInertia(fn (Assert $page) => $page
            ->component('Dashboard')
            ->where('appMeta.latestDateFormatted', '02 Agustus 2026')
            ->where('appMeta.isDataNotYetAvailable', true)
        );
    }

    public function test_all_public_inertia_pages_render_successfully()
    {
        $this->get('/perubahan-harga')
            ->assertStatus(200)
            ->assertInertia(fn (Assert $page) => $page->component('PerubahanHarga'));

        $this->get('/laporan-bulog')
            ->assertStatus(200)
            ->assertInertia(fn (Assert $page) => $page->component('LaporanBulog'));

        $this->get('/tentang')
            ->assertStatus(200)
            ->assertInertia(fn (Assert $page) => $page->component('Tentang'));

        $this->get('/pengembangan')
            ->assertStatus(200)
            ->assertInertia(fn (Assert $page) => $page->component('Pengembangan'));
    }
}
