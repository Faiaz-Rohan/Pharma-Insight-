<?php


namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Territory;

class TerritorySeeder extends Seeder
{
    public function run(): void
    {
        $territories = [
            'Dhaka',
            'Chattogram',
            'Rajshahi',
            'Khulna',
            'Sylhet',
            'Barishal',
            'Rangpur',
            'Mymensingh'
        ];

        foreach ($territories as $territory) {
            Territory::create([
                'territory_name' => $territory,
                'division' => $territory,
                'status' => 1
            ]);
        }
    }
}

