<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('products', 'barcode')) {
            Schema::table('products', function (Blueprint $table) {
                $table
                    ->string('barcode', 100)
                    ->nullable()
                    ->unique()
                    ->after('product_code');
            });
        }

        if (!Schema::hasColumn('products', 'slug')) {
            Schema::table('products', function (Blueprint $table) {
                $table
                    ->string('slug')
                    ->nullable()
                    ->unique()
                    ->after('product_name');
            });
        }

        if (!Schema::hasColumn('products', 'product_source')) {
            Schema::table('products', function (Blueprint $table) {
                $table
                    ->string('product_source', 30)
                    ->default('company')
                    ->index()
                    ->after('manufacturer');
            });
        }

        if (!Schema::hasColumn('products', 'unit')) {
            Schema::table('products', function (Blueprint $table) {
                $table
                    ->string('unit', 50)
                    ->nullable()
                    ->after('pack_size');
            });
        }

        if (!Schema::hasColumn('products', 'purchase_price')) {
            Schema::table('products', function (Blueprint $table) {
                $table
                    ->decimal('purchase_price', 12, 2)
                    ->default(0)
                    ->after('unit_price');
            });
        }

        if (!Schema::hasColumn('products', 'mrp')) {
            Schema::table('products', function (Blueprint $table) {
                $table
                    ->decimal('mrp', 12, 2)
                    ->nullable()
                    ->after('purchase_price');
            });
        }

        if (!Schema::hasColumn('products', 'is_online_visible')) {
            Schema::table('products', function (Blueprint $table) {
                $table
                    ->boolean('is_online_visible')
                    ->default(false)
                    ->index()
                    ->after('reorder_level');
            });
        }

        if (!Schema::hasColumn('products', 'prescription_required')) {
            Schema::table('products', function (Blueprint $table) {
                $table
                    ->boolean('prescription_required')
                    ->default(false)
                    ->after('is_online_visible');
            });
        }

        if (!Schema::hasColumn('products', 'is_featured')) {
            Schema::table('products', function (Blueprint $table) {
                $table
                    ->boolean('is_featured')
                    ->default(false)
                    ->index()
                    ->after('prescription_required');
            });
        }

        if (!Schema::hasColumn('products', 'short_description')) {
            Schema::table('products', function (Blueprint $table) {
                $table
                    ->text('short_description')
                    ->nullable()
                    ->after('description');
            });
        }

        if (!Schema::hasColumn('products', 'image_path')) {
            Schema::table('products', function (Blueprint $table) {
                $table
                    ->string('image_path')
                    ->nullable()
                    ->after('short_description');
            });
        }
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn([
                'barcode',
                'slug',
                'product_source',
                'unit',
                'purchase_price',
                'mrp',
                'is_online_visible',
                'prescription_required',
                'is_featured',
                'short_description',
                'image_path',
            ]);
        });
    }
};