<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Inventory;

class InventorySeeder extends Seeder
{
    public function run(): void
    {
        Inventory::truncate();

        foreach (Product::all() as $product) {

            Inventory::create([

                'product_id' => $product->id,

                'batch_no' => 'BAT-' . strtoupper(fake()->bothify('??###')),

                'current_stock' => rand(100, 500),

                'expiry_date' => now()->addMonths(rand(6, 36))

            ]);

        }
    }
}