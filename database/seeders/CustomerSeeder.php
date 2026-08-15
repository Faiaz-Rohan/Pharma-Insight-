<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Customer;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        Customer::truncate();

        $types = [
            'Pharmacy',
            'Hospital',
            'Clinic',
            'Distributor',
            'Doctor Chamber'
        ];

        $cities = [
            'Dhaka',
            'Chattogram',
            'Khulna',
            'Rajshahi',
            'Sylhet',
            'Barisal',
            'Rangpur',
            'Mymensingh'
        ];

        for ($i = 1; $i <= 100; $i++) {

            Customer::create([

                'customer_code' => 'CUS-' . str_pad($i,4,'0',STR_PAD_LEFT),

                'customer_name' => fake()->company(),

                'customer_type' => fake()->randomElement($types),

                'phone_number' => '01'.fake()->numerify('#########'),

                'email' => fake()->unique()->companyEmail(),

                'city' => fake()->randomElement($cities),

                'address' => fake()->address(),

                'status' => rand(0,1)

            ]);

        }

    }
}