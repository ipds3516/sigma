<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;

class AdminTableTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_tables_load()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->get('/admin/iph-indices');
        $response->assertStatus(200);
        
        $response = $this->get('/admin/variants');
        $response->assertStatus(200);
        
        $response = $this->get('/admin/sync-logs');
        $response->assertStatus(200);
    }
}
