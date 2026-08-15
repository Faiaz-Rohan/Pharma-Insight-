<?php

namespace Database\Seeders;

use App\Models\StoreCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class StoreCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Medicines',
                'description' => 'Prescription and non-prescription medicines.',
                'icon' => 'bi-capsule-pill',
            ],
            [
                'name' => 'Pain & Fever',
                'description' => 'Products for pain relief and fever management.',
                'icon' => 'bi-thermometer-half',
            ],
            [
                'name' => 'Cold & Allergy',
                'description' => 'Products for cold, cough and allergy relief.',
                'icon' => 'bi-wind',
            ],
            [
                'name' => 'Vitamins & Supplements',
                'description' => 'Vitamins, minerals and nutritional supplements.',
                'icon' => 'bi-capsule',
            ],
            [
                'name' => 'Personal Care',
                'description' => 'Daily personal care and hygiene products.',
                'icon' => 'bi-person-heart',
            ],
            [
                'name' => 'Baby Care',
                'description' => 'Healthcare and personal care products for babies.',
                'icon' => 'bi-balloon-heart',
            ],
            [
                'name' => 'Medical Devices',
                'description' => 'Medical equipment and healthcare devices.',
                'icon' => 'bi-heart-pulse',
            ],
            [
                'name' => 'First Aid',
                'description' => 'First aid and emergency healthcare products.',
                'icon' => 'bi-bandaid',
            ],
            [
                'name' => 'Diabetic Care',
                'description' => 'Diabetes monitoring and care products.',
                'icon' => 'bi-droplet',
            ],
            [
                'name' => 'Health & Wellness',
                'description' => 'General health and wellness products.',
                'icon' => 'bi-activity',
            ],
            [
                'name' => 'Skin Care',
                'description' => 'Dermatological and everyday skin care products.',
                'icon' => 'bi-stars',
            ],
            [
                'name' => 'Oral Care',
                'description' => 'Dental and oral hygiene products.',
                'icon' => 'bi-emoji-smile',
            ],
            [
                'name' => 'Nutrition',
                'description' => 'Nutrition, energy and healthy food supplements.',
                'icon' => 'bi-cup-straw',
            ],
            [
                'name' => "Women's Care",
                'description' => "Healthcare and personal care products for women.",
                'icon' => 'bi-gender-female',
            ],
        ];

        foreach ($categories as $index => $category) {
            StoreCategory::updateOrCreate(
                [
                    'slug' => Str::slug($category['name']),
                ],
                [
                    'name' => $category['name'],
                    'description' => $category['description'],
                    'icon' => $category['icon'],
                    'sort_order' => $index + 1,
                    'status' => true,
                ]
            );
        }
    }
}