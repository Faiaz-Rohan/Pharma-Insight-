<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('sales', function (Blueprint $table) {
            if (!Schema::hasColumn('sales', 'subtotal')) {
                $table->decimal('subtotal', 12, 2)->after('sale_date');
            }

            if (!Schema::hasColumn('sales', 'discount')) {
                $table->decimal('discount', 12, 2)
                      ->default(0)
                      ->after('subtotal');
            }

            if (!Schema::hasColumn('sales', 'grand_total')) {
                $table->decimal('grand_total', 12, 2)
                      ->after('discount');
            }

            if (!Schema::hasColumn('sales', 'payment_status')) {
                $table->enum('payment_status', ['Paid', 'Pending'])
                      ->default('Pending')
                      ->after('grand_total');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sales', function (Blueprint $table) {

            $table->dropColumn([
                'subtotal',
                'discount',
                'grand_total',
                'payment_status'
            ]);

        });
    }
};