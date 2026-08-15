<?php

namespace Database\Factories;

use App\Models\MedicalRepresentative;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MedicalRepresentative>
 */
class MedicalRepresentativeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
              'territory_id' => rand(1,8),
        'employee_code' => 'MR'.fake()->unique()->numberBetween(1000,9999),
        'name' => fake()->name(),
        'phone' => '01'.fake()->numberBetween(300000000,999999999),
        'email' => fake()->unique()->safeEmail(),
        'target_amount' => fake()->numberBetween(50000,500000),
        'joining_date' => fake()->date(),
        'status' => 1,
        ];
    }
}
