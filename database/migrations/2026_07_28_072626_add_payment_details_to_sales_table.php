<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sales', function (Blueprint $table) {
            $table
                ->decimal('paid_amount', 12, 2)
                ->default(0)
                ->after('grand_total');

            $table
                ->string('payment_method', 50)
                ->nullable()
                ->after('payment_status');

            $table
                ->date('due_date')
                ->nullable()
                ->after('payment_method');
        });

        /*
         * Existing ENUM currently supports only Paid/Pending.
         * Add Partial status.
         */
        DB::statement("
            ALTER TABLE sales
            MODIFY payment_status
            ENUM('Paid', 'Partial', 'Pending')
            NOT NULL
            DEFAULT 'Pending'
        ");
    }

    public function down(): void
    {
        /*
         * Partial values must be converted before restoring
         * the previous ENUM structure.
         */
        DB::table('sales')
            ->where('payment_status', 'Partial')
            ->update([
                'payment_status' => 'Pending',
            ]);

        DB::statement("
            ALTER TABLE sales
            MODIFY payment_status
            ENUM('Paid', 'Pending')
            NOT NULL
            DEFAULT 'Pending'
        ");

        Schema::table('sales', function (Blueprint $table) {
            $table->dropColumn([
                'paid_amount',
                'payment_method',
                'due_date',
            ]);
        });
    }
};