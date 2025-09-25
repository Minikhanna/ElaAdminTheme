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
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_to');
            $table->integer('invoice_number');
            $table->integer('customer');
            $table->date('invoice_date');
            $table->integer('reference_number');
            $table->integer('product');
            $table->string('phone');
            $table->integer('total');
            $table->integer('paid');
            $table->string('payment_mode');
            $table->integer('balance');
            $table->date('due_date');
            $table->enum('status', ['Paid', 'Overdue', 'Cancelled', 'Partially Paid', 'Draft']);
            $table->string('discount_type');
            $table->string('tax');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
