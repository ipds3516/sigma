<?php

namespace Tests\Feature;

use App\Models\Region;
use App\Models\IphIndex;
use App\Models\User;
use App\Services\IphService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Carbon\Carbon;

class IphTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        $user = User::factory()->create();

        $this->region3515 = Region::create(['kode_provinsi' => '35', 'kode_kab_kota' => '3515', 'nama' => 'Kabupaten Sidoarjo', 'is_primary' => false]);
        $this->region3516 = Region::create(['kode_provinsi' => '35', 'kode_kab_kota' => '3516', 'nama' => 'Kabupaten Mojokerto', 'is_primary' => true]);
        $this->region3517 = Region::create(['kode_provinsi' => '35', 'kode_kab_kota' => '3517', 'nama' => 'Kabupaten Jombang', 'is_primary' => false]);
        $this->region3576 = Region::create(['kode_provinsi' => '35', 'kode_kab_kota' => '3576', 'nama' => 'Kota Mojokerto', 'is_primary' => false]);
        $this->regionOther = Region::create(['kode_provinsi' => '35', 'kode_kab_kota' => '3599', 'nama' => 'Other Region', 'is_primary' => false]);

        IphIndex::create([
            'region_id' => $this->region3516->id,
            'tahun' => 2026,
            'bulan' => 8,
            'minggu' => 1,
            'perubahan_iph' => -0.5,
            'created_by' => $user->id,
        ]);
        
        IphIndex::create([
            'region_id' => $this->region3516->id,
            'tahun' => 2026,
            'bulan' => 8,
            'minggu' => 2,
            'perubahan_iph' => -0.2,
            'created_by' => $user->id,
        ]);

        IphIndex::create([
            'region_id' => $this->region3515->id,
            'tahun' => 2026,
            'bulan' => 8,
            'minggu' => 2,
            'perubahan_iph' => 1.5,
            'created_by' => $user->id,
        ]);
        
        IphIndex::create([
            'region_id' => $this->regionOther->id,
            'tahun' => 2026,
            'bulan' => 8,
            'minggu' => 2,
            'perubahan_iph' => 2.5,
            'created_by' => $user->id,
        ]);
    }

    public function test_primary_iph_retrieves_mojokerto_latest()
    {
        $service = new IphService();
        $latest = $service->getLatestForPrimaryRegion();
        
        $this->assertNotNull($latest);
        $this->assertEquals('3516', $latest->region->kode_kab_kota);
        $this->assertEquals(-0.2, $latest->perubahan_iph);
    }
    
    public function test_primary_iph_change_calculates_correctly()
    {
        $service = new IphService();
        $data = $service->getPrimaryIphChange();
        
        $this->assertTrue($data['has_data']);
        $this->assertEquals(-0.2, $data['current']->perubahan_iph);
        $this->assertEquals(-0.5, $data['previous']->perubahan_iph);
        $this->assertEquals(0.3, round($data['change'], 1));
    }

    public function test_comparison_returns_only_four_regions()
    {
        $service = new IphService();
        $comparison = $service->getLatestComparison();
        
        $this->assertCount(4, $comparison);
        
        $kodes = $comparison->pluck('region.kode_kab_kota')->toArray();
        $this->assertTrue(in_array('3515', $kodes));
        $this->assertTrue(in_array('3516', $kodes));
        $this->assertTrue(in_array('3517', $kodes));
        $this->assertTrue(in_array('3576', $kodes));
        $this->assertFalse(in_array('3599', $kodes));
        
        // Jombang has no data
        $jombang = $comparison->firstWhere('region.kode_kab_kota', '3517');
        $this->assertFalse($jombang['has_data']);
        $this->assertNull($jombang['iph']);
    }

    public function test_public_dashboard_loads_with_iph()
    {
        $response = $this->get('/');
        $response->assertStatus(200);
    }
    
    public function test_public_iph_page_loads()
    {
        $response = $this->get('/iph');
        $response->assertStatus(200);
    }
    
    public function test_iph_can_have_multiple_commodities()
    {
        $iph = IphIndex::where('region_id', $this->region3516->id)->first();
        
        $iph->commodities()->create([
            'nama_komoditas' => 'Beras',
            'andil' => 0.05,
            'urutan' => 1
        ]);
        
        $iph->commodities()->create([
            'nama_komoditas' => 'Cabai',
            'andil' => 0.02,
            'urutan' => 2
        ]);
        
        $this->assertCount(2, $iph->commodities);
        $this->assertEquals('Beras', $iph->commodities->first()->nama_komoditas);
    }
    
    public function test_iph_page_filters_by_month_range()
    {
        $response = $this->get('/iph?start_periode=2026-08&end_periode=2026-08');
        $response->assertStatus(200);
        $response->assertInertia(fn (\Inertia\Testing\AssertableInertia $page) => $page
            ->component('Iph')
            ->where('startPeriode', '2026-08')
            ->where('endPeriode', '2026-08')
            ->has('analyticalMatrix', 2)
        );
    }

    public function test_iph_stores_and_retrieves_ranking_correctly()
    {
        $iph = IphIndex::where('region_id', $this->region3516->id)
            ->orderByDesc('minggu')
            ->first();
        $iph->update([
            'ranking_nasional' => 15,
            'ranking_se_jawa' => 5,
            'ranking_jawa_timur' => 2
        ]);

        $retrieved = IphIndex::find($iph->id);
        $this->assertEquals(15, $retrieved->ranking_nasional);
        $this->assertEquals(5, $retrieved->ranking_se_jawa);
        $this->assertEquals(2, $retrieved->ranking_jawa_timur);

        // Test display on dashboard
        $response = $this->get('/');
        $response->assertInertia(fn (\Inertia\Testing\AssertableInertia $page) => $page
            ->component('Dashboard')
            ->where('iphData.current.ranking_nasional', 15)
            ->where('iphData.current.ranking_se_jawa', 5)
            ->where('iphData.current.ranking_jawa_timur', 2)
        );

        // Test display on IPH page
        $response = $this->get('/iph');
        $response->assertInertia(fn (\Inertia\Testing\AssertableInertia $page) => $page
            ->component('Iph')
            ->where('iphData.current.ranking_nasional', 15)
        );
    }
}
