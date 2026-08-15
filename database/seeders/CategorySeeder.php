<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Antibiotic',
            'Analgesic',
            'Vitamin',
            'Antacid',
            'Syrup',
            'Diabetes',
            'Cardiac',
            'Dermatology',
            'Neurology',
            'Pediatric'
        ];

        foreach ($categories as $category) {
            Category::create([
                'name' => $category,
                'status' => 1
            ]);
        }
    }
}