<?php

namespace Tests\Feature;

use App\Models\customer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_index_respects_per_page_query_parameter(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user);

        for ($i = 1; $i <= 12; $i++) {
            customer::create([
                'customer_code' => 'CUS-' . str_pad($i, 4, '0', STR_PAD_LEFT),
                'customer_name' => 'Customer ' . $i,
                'customer_type' => 'Pharmacy',
                'phone_number' => '123456789' . $i,
                'email' => 'customer' . $i . '@example.com',
                'city' => 'City ' . $i,
                'address' => 'Address ' . $i,
                'status' => 1,
            ]);
        }

        $response = $this->get('/customers?per_page=5');

        $response->assertOk();
        $response->assertViewHas('customers', function ($customers) {
            return $customers->count() === 5;
        });
    }
}
