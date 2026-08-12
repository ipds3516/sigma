<?php

namespace Tests\Feature;

use App\Models\DailyPrice;
use App\Models\Region;
use App\Models\Variant;
use App\Services\PriceAnalysisService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Tests\TestCase;

class PriceAnalysisServiceTest extends TestCase
{
    use RefreshDatabase;

    protected $region;
    protected $service;

    protected function setUp(): void
    {
        parent::setUp();

        $this->region = Region::create([
            'kode_provinsi' => '35',
            'kode_kab_kota' => '3516',
            'nama' => 'Kabupaten Mojokerto',
            'is_primary' => true,
        ]);
        
        Region::create([
            'kode_provinsi' => '35',
            'kode_kab_kota' => '3515',
            'nama' => 'Kabupaten Sidoarjo',
            'is_primary' => false,
        ]);

        Config::set('sigma.early_warning.thresholds.waspada', 1.0);
        Config::set('sigma.early_warning.thresholds.siaga', 3.0);

        $this->service = new PriceAnalysisService();
    }

    public function test_percentage_increase_and_decrease()
    {
        $variant = Variant::create(['sp2kp_variant_id' => '1', 'nama' => 'Item A', 'is_public' => true, 'is_active' => true]);

        DailyPrice::create(['variant_id' => $variant->id, 'region_id' => $this->region->id, 'tanggal' => '2026-08-01', 'harga' => 100]);
        DailyPrice::create(['variant_id' => $variant->id, 'region_id' => $this->region->id, 'tanggal' => '2026-08-02', 'harga' => 110]);

        $results = $this->service->getTopDailyVolatility('2026-08-02');
        $this->assertCount(1, $results);
        $this->assertEquals(10, $results[0]['percentage_change']);
        $this->assertEquals('Naik', $results[0]['direction']);
        $this->assertEquals('Siaga', $results[0]['warning_level']);

        DailyPrice::create(['variant_id' => $variant->id, 'region_id' => $this->region->id, 'tanggal' => '2026-08-03', 'harga' => 90]);
        $results = $this->service->getTopDailyVolatility('2026-08-03');
        $this->assertEquals(-18.181818181818, round($results[0]['percentage_change'], 12));
        $this->assertEquals('Turun', $results[0]['direction']);
    }

    public function test_volatility_ranking_uses_absolute_percentage_change()
    {
        $v1 = Variant::create(['sp2kp_variant_id' => '1', 'nama' => 'Item A', 'is_public' => true, 'is_active' => true]);
        $v2 = Variant::create(['sp2kp_variant_id' => '2', 'nama' => 'Item B', 'is_public' => true, 'is_active' => true]);

        // Item A: 10,000 -> 10,500 (+5%)
        DailyPrice::create(['variant_id' => $v1->id, 'region_id' => $this->region->id, 'tanggal' => '2026-08-01', 'harga' => 10000]);
        DailyPrice::create(['variant_id' => $v1->id, 'region_id' => $this->region->id, 'tanggal' => '2026-08-02', 'harga' => 10500]);

        // Item B: 100,000 -> 90,000 (-10%)
        DailyPrice::create(['variant_id' => $v2->id, 'region_id' => $this->region->id, 'tanggal' => '2026-08-01', 'harga' => 100000]);
        DailyPrice::create(['variant_id' => $v2->id, 'region_id' => $this->region->id, 'tanggal' => '2026-08-02', 'harga' => 90000]);

        $results = $this->service->getTopDailyVolatility('2026-08-02');
        
        $this->assertEquals('Item B', $results[0]['variant_name']);
        $this->assertEquals('Item A', $results[1]['variant_name']);
    }

    public function test_null_current_price_no_volatility_calculation()
    {
        $v1 = Variant::create(['sp2kp_variant_id' => '1', 'nama' => 'Item A', 'is_public' => true, 'is_active' => true]);
        
        DailyPrice::create(['variant_id' => $v1->id, 'region_id' => $this->region->id, 'tanggal' => '2026-08-01', 'harga' => 10000]);
        DailyPrice::create(['variant_id' => $v1->id, 'region_id' => $this->region->id, 'tanggal' => '2026-08-02', 'harga' => null]);

        $results = $this->service->getTopDailyVolatility('2026-08-02');
        $this->assertCount(0, $results);
    }

    public function test_null_previous_price_finds_previous_valid_price()
    {
        $v1 = Variant::create(['sp2kp_variant_id' => '1', 'nama' => 'Item A', 'is_public' => true, 'is_active' => true]);
        
        DailyPrice::create(['variant_id' => $v1->id, 'region_id' => $this->region->id, 'tanggal' => '2026-08-01', 'harga' => 10000]);
        DailyPrice::create(['variant_id' => $v1->id, 'region_id' => $this->region->id, 'tanggal' => '2026-08-02', 'harga' => null]);
        DailyPrice::create(['variant_id' => $v1->id, 'region_id' => $this->region->id, 'tanggal' => '2026-08-03', 'harga' => 10500]);

        $results = $this->service->getTopDailyVolatility('2026-08-03');
        $this->assertCount(1, $results);
        $this->assertEquals(10000, $results[0]['previous_price']);
        $this->assertEquals('2026-08-01', $results[0]['previous_date']);
    }

    public function test_region_isolation()
    {
        $v1 = Variant::create(['sp2kp_variant_id' => '1', 'nama' => 'Item A', 'is_public' => true, 'is_active' => true]);
        $otherRegionId = Region::where('kode_kab_kota', '3515')->first()->id;

        DailyPrice::create(['variant_id' => $v1->id, 'region_id' => $this->region->id, 'tanggal' => '2026-08-01', 'harga' => 10000]);
        DailyPrice::create(['variant_id' => $v1->id, 'region_id' => $this->region->id, 'tanggal' => '2026-08-02', 'harga' => 10500]);

        DailyPrice::create(['variant_id' => $v1->id, 'region_id' => $otherRegionId, 'tanggal' => '2026-08-01', 'harga' => 10000]);
        DailyPrice::create(['variant_id' => $v1->id, 'region_id' => $otherRegionId, 'tanggal' => '2026-08-02', 'harga' => 20000]);

        $results = $this->service->getTopDailyVolatility('2026-08-02');
        $this->assertCount(1, $results);
        $this->assertEquals(5, $results[0]['percentage_change']);
    }
    
    public function test_seven_day_trend()
    {
        $v1 = Variant::create(['sp2kp_variant_id' => '1', 'nama' => 'Item A', 'is_public' => true, 'is_active' => true]);

        for ($i = 1; $i <= 10; $i++) {
            DailyPrice::create([
                'variant_id' => $v1->id,
                'region_id' => $this->region->id,
                'tanggal' => '2026-08-' . str_pad($i, 2, '0', STR_PAD_LEFT),
                'harga' => in_array($i, [2, 4, 6]) ? null : 1000 * $i,
            ]);
        }

        $trend = $this->service->getSevenDayTrend();
        
        $this->assertCount(7, $trend['dates']);
        $this->assertEquals(['2026-08-01', '2026-08-03', '2026-08-05', '2026-08-07', '2026-08-08', '2026-08-09', '2026-08-10'], array_values($trend['dates']));
        
        $this->assertCount(1, $trend['trends']);
        $this->assertCount(7, $trend['trends'][0]['history']);
    }

    public function test_top_daily_and_seven_day_volatility_can_be_different()
    {
        $v1 = Variant::create(['sp2kp_variant_id' => '1', 'nama' => 'Daily High', 'is_public' => true, 'is_active' => true]);
        $v2 = Variant::create(['sp2kp_variant_id' => '2', 'nama' => 'Weekly High', 'is_public' => true, 'is_active' => true]);

        // Daily High: stable for 6 days, spikes on day 7 (10% change total)
        for ($i = 1; $i <= 6; $i++) {
            DailyPrice::create(['variant_id' => $v1->id, 'region_id' => $this->region->id, 'tanggal' => '2026-08-' . str_pad($i, 2, '0', STR_PAD_LEFT), 'harga' => 100]);
        }
        DailyPrice::create(['variant_id' => $v1->id, 'region_id' => $this->region->id, 'tanggal' => '2026-08-07', 'harga' => 110]); // +10%

        // Weekly High: changes 5% every day (5% * 6 changes = 30% total)
        $price = 100;
        for ($i = 1; $i <= 7; $i++) {
            DailyPrice::create(['variant_id' => $v2->id, 'region_id' => $this->region->id, 'tanggal' => '2026-08-' . str_pad($i, 2, '0', STR_PAD_LEFT), 'harga' => $price]);
            $price *= ($i % 2 == 0) ? 1.05 : 0.95; // fluctuate up and down ~5%
        }

        // Daily Top should be v1 (+10% today vs v2's ~5% today)
        $dailyTop = $this->service->getTopDailyVolatility('2026-08-07');
        $this->assertEquals('Daily High', $dailyTop[0]['variant_name']);

        // Seven Day Top should be v2 (30% total vs v1's 10% total)
        $sevenDayTop = $this->service->getTopSevenDayVolatility();
        $this->assertEquals('Weekly High', $sevenDayTop[0]['variant_name']);
    }
}
