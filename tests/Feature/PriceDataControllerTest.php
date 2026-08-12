<?php

namespace Tests\Feature;

use App\Models\DailyPrice;
use App\Models\Region;
use App\Models\Variant;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PriceDataControllerTest extends TestCase
{
    use RefreshDatabase;

    protected $region;
    protected $variant;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->region = Region::create([
            'kode_provinsi' => '35',
            'kode_kab_kota' => '3516',
            'nama' => 'Kabupaten Mojokerto',
            'is_primary' => true,
        ]);
        
        $this->variant = Variant::create([
            'sp2kp_variant_id' => '1',
            'nama' => 'Item A',
            'satuan' => 'kg',
            'is_public' => true,
            'is_active' => true,
        ]);
    }

    public function test_data_harga_page_accessible()
    {
        $response = $this->get('/data-harga');
        $response->assertStatus(200);
        $response->assertSee('Data Harga Harian');
    }

    public function test_default_date_range_uses_latest_7_available_dates()
    {
        // 10 calendar days, prices only on odd days
        for ($i = 1; $i <= 20; $i++) {
            DailyPrice::create([
                'variant_id' => $this->variant->id,
                'region_id' => $this->region->id,
                'tanggal' => '2026-08-' . str_pad($i, 2, '0', STR_PAD_LEFT),
                'harga' => $i % 2 !== 0 ? 1000 * $i : null,
            ]);
        }

        $response = $this->get('/data-harga');
        $response->assertStatus(200);
        
        // Latest 7 available days (harga not null) are 19, 17, 15, 13, 11, 9, 7
        $response->assertSee('value="2026-08-07"', false); // Start Date
        $response->assertSee('value="2026-08-19"', false); // End Date
    }

    public function test_filtering_and_pagination_works()
    {
        for ($i = 1; $i <= 60; $i++) {
            DailyPrice::create([
                'variant_id' => $this->variant->id,
                'region_id' => $this->region->id,
                'tanggal' => Carbon::parse('2026-08-01')->addDays($i)->format('Y-m-d'),
                'harga' => 10000,
            ]);
        }

        $response = $this->get('/data-harga?start_date=2026-08-01&end_date=2026-10-01&variant_id=' . $this->variant->id);
        
        $response->assertStatus(200);
        
        // Pagination logic: we should see a next page link
        $response->assertSee('rel="next"');
    }

    public function test_null_price_display()
    {
        DailyPrice::create([
            'variant_id' => $this->variant->id,
            'region_id' => $this->region->id,
            'tanggal' => '2026-08-01',
            'harga' => null,
        ]);

        $response = $this->get('/data-harga?start_date=2026-08-01&end_date=2026-08-01');
        $response->assertStatus(200);
        
        $response->assertSee('Tidak Tersedia');
        $response->assertDontSee('Rp0');
    }

    public function test_csv_export()
    {
        DailyPrice::create([
            'variant_id' => $this->variant->id,
            'region_id' => $this->region->id,
            'tanggal' => '2026-08-01',
            'harga' => 15000,
        ]);

        $response = $this->get('/data-harga?start_date=2026-08-01&end_date=2026-08-01&export=csv');
        $response->assertStatus(200);
        $response->assertHeader('Content-type', 'text/csv; charset=UTF-8');
        
        $csv = $response->streamedContent();
        $this->assertStringContainsString('Tanggal,Komoditas,Harga,Satuan', $csv);
        $this->assertStringContainsString('2026-08-01,"Item A",15000,kg', $csv);
    }
}
