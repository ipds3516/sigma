<?php

namespace Tests\Feature;

use App\Models\Region;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FilamentAdminTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        Region::create([
            'kode_provinsi' => '35',
            'kode_kab_kota' => '3515',
            'nama' => 'Kabupaten Sidoarjo',
            'is_primary' => false,
        ]);
        
        Region::create([
            'kode_provinsi' => '35',
            'kode_kab_kota' => '3516',
            'nama' => 'Kabupaten Mojokerto',
            'is_primary' => true,
        ]);
    }

    public function test_admin_requires_authentication()
    {
        $response = $this->get('/admin');
        
        // Should redirect to login
        $response->assertStatus(302);
        
        $this->get('/')->assertStatus(200);
        $this->get('/data-harga')->assertStatus(200);
    }

    public function test_authenticated_admin_can_access_panel()
    {
        $user = User::factory()->create();
        
        $response = $this->actingAs($user)->get('/admin');
        
        $response->assertStatus(200);
    }
}
