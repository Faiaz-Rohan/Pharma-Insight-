<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Inventory;
use App\Models\MedicalRepresentative;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Territory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_shows_top_sellers_and_low_stock_alerts(): void
    {
        $user = User::factory()->create();
        $category = Category::create(['name' => 'Pain Relief', 'status' => 1]);
        $product = Product::create([
            'category_id' => $category->id,
            'product_code' => 'P-101',
            'product_name' => 'Paracetamol',
            'strength' => '500mg',
            'unit_price' => 10,
            'reorder_level' => 5,
            'status' => 1,
        ]);
        $territory = Territory::create([
            'territory_name' => 'Dhaka',
            'division' => 'Dhaka',
        ]);
        $mr = MedicalRepresentative::create([
            'territory_id' => $territory->id,
            'employee_code' => 'EMP-001',
            'name' => 'MR One',
            'phone' => '0123456789',
            'joining_date' => now()->toDateString(),
        ]);

        Inventory::create([
            'product_id' => $product->id,
            'current_stock' => 3,
            'batch_no' => 'B1',
            'expiry_date' => now()->addMonth()->toDateString(),
        ]);

        $sale = Sale::create([
            'invoice_no' => 'INV-001',
            'medical_representative_id' => $mr->id,
            'territory_id' => $territory->id,
            'sale_date' => now()->toDateString(),
            'subtotal' => 100,
            'discount' => 0,
            'grand_total' => 100,
            'payment_status' => 'Paid',
        ]);

        SaleItem::create([
            'sale_id' => $sale->id,
            'product_id' => $product->id,
            'quantity' => 5,
            'unit_price' => 20,
            'subtotal' => 100,
        ]);

        $this->actingAs($user);

        $response = $this->get('/dashboard');

        $response->assertOk();
        $response->assertSee('MR One');
        $response->assertSee('Paracetamol');
        $response->assertSee('Low Stock Alert');
    }
}
