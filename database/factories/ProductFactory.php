<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        return [
            'category_id' => rand(1,10),
            'product_code' => 'P'.$this->faker->unique()->numberBetween(1000,9999),

            'product_name' => $this->faker->randomElement([
                'Napa','Ace','Seclo','Monas','Ceevit',
                'Maxpro','Finix','Xinc','Histacin'
            ]).' '.$this->faker->numberBetween(1,999),

            'strength' => $this->faker->randomElement([
                '250mg','500mg','20mg','40mg'
            ]),

            'unit_price' => $this->faker->numberBetween(5,500),
            'reorder_level' => $this->faker->numberBetween(50,500),
            'status' => 1,
        ];
    }
}