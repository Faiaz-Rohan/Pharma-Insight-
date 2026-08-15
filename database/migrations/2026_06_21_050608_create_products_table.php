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
        Schema::create('products', function (Blueprint $table) {
        $table->id();

        $table->foreignId('category_id')
              ->constrained()
              ->cascadeOnDelete();

        $table->string('product_code')->unique();
        $table->string('product_name');
        $table->string('strength')->nullable();
           $table->string('generic_name')->nullable();

       $table->string('manufacturer')->nullable();

        $table->string('dosage_form')->nullable();

        $table->string('pack_size')->nullable();

        $table->decimal('unit_price', 10, 2);
     
        $table->integer('reorder_level')->default(0);

        $table->text('description')->nullable();

        $table->boolean('status')->default(true);

        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
