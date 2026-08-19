<?php

namespace Tests\Feature;

use App\Models\DailyPrice;
use App\Models\Variant;
use App\Services\PriceInsightService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Tests\TestCase;

class PriceInsightTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Config::set('sigma.insights.stable_daily_change_percent', 1.0);
        Config::set('sigma.insights.minimum_consecutive_trend_days', 3);
        Config::set('sigma.insights.minimum_observations', 3);
        Config::set('sigma.insights.minimum_volatile_direction_changes', 2);
    }

    private function createVariantPrices($variant, $prices)
    {
        $date = Carbon::now()->subDays(count($prices));
        foreach ($prices as $price) {
            DailyPrice::create([
                'variant_id' => $variant->id,
                'tanggal' => $date->format('Y-m-d'),
                'harga' => $price,
            ]);
            $date->addDay();
        }
    }

    public function test_it_detects_upward_trend()
    {
        $variant = Variant::factory()->create(['nama' => 'Cabai', 'is_public' => true, 'is_active' => true]);
        // 4 observations = 3 consecutive increases
        $this->createVariantPrices($variant, [10000, 10500, 11000, 12000]);

        $service = new PriceInsightService();
        $insights = $service->generateInsights();

        $this->assertCount(1, $insights);
        $this->assertEquals('upward', $insights[0]['type']);
        $this->assertStringContainsString('kenaikan', $insights[0]['description']);
    }

    public function test_it_detects_downward_trend()
    {
        $variant = Variant::factory()->create(['nama' => 'Bawang', 'is_public' => true, 'is_active' => true]);
        // 4 observations = 3 consecutive decreases
        $this->createVariantPrices($variant, [12000, 11000, 10500, 10000]);

        $service = new PriceInsightService();
        $insights = $service->generateInsights();

        $this->assertCount(1, $insights);
        $this->assertEquals('downward', $insights[0]['type']);
        $this->assertStringContainsString('penurunan', $insights[0]['description']);
    }

    public function test_it_detects_volatile_movement()
    {
        $variant = Variant::factory()->create(['nama' => 'Daging', 'is_public' => true, 'is_active' => true]);
        // Up, Down, Up (2 direction changes)
        $this->createVariantPrices($variant, [10000, 12000, 11000, 13000]);

        $service = new PriceInsightService();
        $insights = $service->generateInsights();

        $this->assertCount(1, $insights);
        $this->assertEquals('volatile', $insights[0]['type']);
        $this->assertStringContainsString('fluktuatif', $insights[0]['description']);
    }

    public function test_it_detects_stable_movement()
    {
        $variant = Variant::factory()->create(['nama' => 'Beras', 'is_public' => true, 'is_active' => true]);
        // Very small changes <= 1%
        $this->createVariantPrices($variant, [10000, 10050, 10000, 10025]);

        $service = new PriceInsightService();
        $insights = $service->generateInsights();

        $this->assertCount(1, $insights);
        $this->assertEquals('stable', $insights[0]['type']);
        $this->assertStringContainsString('stabil', $insights[0]['description']);
    }

    public function test_it_prioritizes_diverse_insights()
    {
        // 3 stable variants
        for ($i = 0; $i < 3; $i++) {
            $variant = Variant::factory()->create(['is_public' => true, 'is_active' => true]);
            $this->createVariantPrices($variant, [10000, 10000, 10000, 10000]);
        }
        // 1 volatile
        $vVolatile = Variant::factory()->create(['is_public' => true, 'is_active' => true]);
        $this->createVariantPrices($vVolatile, [10000, 12000, 11000, 13000]);

        $service = new PriceInsightService();
        $insights = $service->generateInsights();

        // Should return 3 insights total
        $this->assertCount(3, $insights);
        
        $types = collect($insights)->pluck('type');
        $this->assertContains('volatile', $types);
        $this->assertContains('stable', $types);
    }

    public function test_it_handles_insufficient_data()
    {
        $variant = Variant::factory()->create(['nama' => 'Garam', 'is_public' => true, 'is_active' => true]);
        // Only 2 observations
        $this->createVariantPrices($variant, [10000, 11000]);

        $service = new PriceInsightService();
        $insights = $service->generateInsights();

        // Not enough data (minimum is 3)
        $this->assertCount(0, $insights);
    }
}
