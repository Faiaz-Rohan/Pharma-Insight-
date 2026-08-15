<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_open_product_create_page(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user);

        $response = $this->get('/products/create');

        $response->assertOk();
        $response->assertSee('Add New Product');
    }

    public function test_can_create_product_and_show_success_notification(): void
    {
        $user = User::factory()->create();
        Category::create([
            'name' => 'Antibiotics',
            'status' => 1,
        ]);

        $this->actingAs($user);

        $response = $this->post('/products', [
            'category_id' => 1,
            'product_code' => 'P-1001',
            'product_name' => 'Amoxicillin',
            'generic_name' => 'Amoxicillin',
            'manufacturer' => 'Test Pharma',
            'dosage_form' => 'Capsule',
            'pack_size' => '10 x 10',
            'strength' => '500 mg',
            'unit_price' => 25.50,
            'reorder_level' => 10,
            'description' => 'Test description',
            'status' => 1,
        ]);

        $response->assertRedirect('/products');
        $response->assertSessionHas('success', 'Product Added Successfully.');
    }
}
