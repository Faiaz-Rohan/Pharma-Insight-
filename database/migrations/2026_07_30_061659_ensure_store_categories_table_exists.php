<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        /*
         * Table আগে থেকে থাকলে কোনো পরিবর্তন করবে না।
         * Table না থাকলে নতুন করে তৈরি করবে।
         */
        if (!Schema::hasTable('store_categories')) {
            Schema::create(
                'store_categories',
                function (Blueprint $table) {
                    $table->id();

                    $table
                        ->string('name')
                        ->unique();

                    $table
                        ->string('slug')
                        ->unique();

                    $table
                        ->text('description')
                        ->nullable();

                    $table
                        ->string('icon', 100)
                        ->nullable();

                    $table
                        ->string('image_path')
                        ->nullable();

                    $table
                        ->unsignedInteger('sort_order')
                        ->default(0);

                    $table
                        ->boolean('status')
                        ->default(true);

                    $table->timestamps();

                    $table->index([
                        'status',
                        'sort_order',
                    ]);
                }
            );
        }
    }

    public function down(): void
    {
        /*
         * Existing table safety-এর জন্য এখানে drop করা হচ্ছে না।
         */
    }
};