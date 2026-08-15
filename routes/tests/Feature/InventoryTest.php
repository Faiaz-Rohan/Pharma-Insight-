<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InventoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_inventory_create_page_loads(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user);

        $response = $this->get('/inventory/create');

        $response->assertOk();
        $response->assertSee('Add Inventory');
    }
}
