<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    public function run(): void
  
    
    {
       $roles = [

         [
    'name' => 'Super Admin',
    'description' => 'Complete access to every module and setting.',
    ],
    [
        'name' => 'Admin',
        'description' => 'Full administrative access to the system.',
    ],
    [
        'name' => 'Sales Manager',
        'description' => 'Access to sales, customers and sales reports.',
    ],
    [
        'name' => 'Medical Representative',
        'description' => 'Access to assigned sales, customers and territory.',
    ],
    [
        'name' => 'Inventory Manager',
        'description' => 'Access to products, inventory and stock reports.',
    ],
    [
        'name' => 'MIS Executive',
        'description' => 'Access to reports and business analytics.',
    ],
];
    }
}