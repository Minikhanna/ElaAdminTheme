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
        Schema::create('products1', function (Blueprint $table) {
            $table->id();
            $table->integer('item_type');
            $table->string('name');
            $table->string('description');
            $table->integer('selling_price');
            $table->integer('purchase_price');
            $table->integer('quantity');
            $table->integer('units');
            $table->string('discount_type');
            $table->integer('tax');
            $table->integer('alert_quantity');
            $table->string('product_image');
            $table->integer('category_id');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products1');
    }
};
