<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Inventory;
use App\Models\MedicalRepresentative;
use App\Models\Product;
use App\Models\Territory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SalesTest extends TestCase
{
    use RefreshDatabase;

    public function test_sales_create_page_shows_real_stock_for_selected_product(): void
    {
        $user = User::factory()->create();
        $category = Category::create([
            'name' => 'Pain Relief',
            'status' => 1,
        ]);
        $product = Product::factory()->create([
            'category_id' => $category->id,
        ]);

        Inventory::create([
            'product_id' => $product->id,
            'current_stock' => 12,
            'batch_no' => 'BATCH-001',
            'expiry_date' => now()->addMonth()->toDateString(),
        ]);

        $this->actingAs($user);

        $response = $this->get('/sales/create');

        $response->assertOk();
        $response->assertSee('data-stock="12"', false);
    }

    public function test_new_sale_is_persisted_and_shown_on_the_sales_index(): void
    {
        $user = User::factory()->create();
        $category = Category::create([
            'name' => 'Pain Relief',
            'status' => 1,
        ]);
        $product = Product::factory()->create([
            'category_id' => $category->id,
        ]);
        $territory = Territory::create([
            'territory_name' => 'Dhaka',
            'division' => 'Dhaka',
            'district' => 'Dhaka',
            'status' => true,
        ]);
        $medicalRepresentative = MedicalRepresentative::create([
            'territory_id' => $territory->id,
            'employee_code' => 'MR-001',
            'name' => 'MR One',
            'phone' => '01700000000',
            'email' => 'mr1@example.com',
            'target_amount' => 0,
            'joining_date' => '2026-01-01',
            'status' => true,
        ]);

        Inventory::create([
            'product_id' => $product->id,
            'current_stock' => 10,
            'batch_no' => 'BATCH-002',
            'expiry_date' => now()->addMonth()->toDateString(),
        ]);

        $response = $this->actingAs($user)->post('/sales', [
            'invoice_no' => 'INV-TEST-0001',
            'medical_representative_id' => $medicalRepresentative->id,
            'territory_id' => $territory->id,
            'sale_date' => '2026-07-13',
            'subtotal' => '100.00',
            'discount' => '0.00',
            'grand_total' => '100.00',
            'payment_status' => 'Paid',
            'product_id' => [$product->id],
            'quantity' => [1],
            'unit_price' => [100.00],
            'total' => [100.00],
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('sales', [
            'invoice_no' => 'INV-TEST-0001',
            'medical_representative_id' => $medicalRepresentative->id,
            'territory_id' => $territory->id,
        ]);

        $this->get('/sales')
            ->assertOk()
            ->assertSee('INV-TEST-0001');
    }
}
