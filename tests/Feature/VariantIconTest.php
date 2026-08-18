<?php

namespace Tests\Feature;

use App\Models\Variant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VariantIconTest extends TestCase
{
    use RefreshDatabase;

    public function test_variant_can_have_nullable_icon_path()
    {
        $variant = Variant::create([
            'sp2kp_variant_id' => '1000',
            'nama' => 'Test Variant',
            'kode' => 'TEST',
            'komoditas' => 'Test Komoditas',
            'satuan' => 'kg',
            'is_public' => true,
            'is_active' => true,
        ]);

        $this->assertNull($variant->icon_path);

        $variant->update(['icon_path' => 'commodity-icons/test.svg']);
        $this->assertEquals('commodity-icons/test.svg', $variant->fresh()->icon_path);
    }
}
