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
            'periode_mulai' => '2026-08-01',
            'periode_akhir' => '2026-08-07',
            'nilai_iph' => -0.5,
            'created_by' => $user->id,
        ]);
        
        IphIndex::create([
            'region_id' => $this->region3516->id,
            'periode_mulai' => '2026-08-08',
            'periode_akhir' => '2026-08-14',
            'nilai_iph' => -0.2,
            'created_by' => $user->id,
        ]);

        IphIndex::create([
            'region_id' => $this->region3515->id,
            'periode_mulai' => '2026-08-08',
            'periode_akhir' => '2026-08-14',
            'nilai_iph' => 1.5,
            'created_by' => $user->id,
        ]);
        
        IphIndex::create([
            'region_id' => $this->regionOther->id,
            'periode_mulai' => '2026-08-08',
            'periode_akhir' => '2026-08-14',
            'nilai_iph' => 2.5,
            'created_by' => $user->id,
        ]);
    }

    public function test_primary_iph_retrieves_mojokerto_latest()
    {
        $service = new IphService();
        $latest = $service->getLatestForPrimaryRegion();
        
        $this->assertNotNull($latest);
        $this->assertEquals('3516', $latest->region->kode_kab_kota);
        $this->assertEquals(-0.2, $latest->nilai_iph);
    }
    
    public function test_primary_iph_change_calculates_correctly()
    {
        $service = new IphService();
        $data = $service->getPrimaryIphChange();
        
        $this->assertTrue($data['has_data']);
        $this->assertEquals(-0.2, $data['current']->nilai_iph);
        $this->assertEquals(-0.5, $data['previous']->nilai_iph);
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
}
