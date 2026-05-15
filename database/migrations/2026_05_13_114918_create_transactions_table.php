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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_number')->unique();
            $table->foreignId('outlet_id')->constrained();
            $table->string('customer_name');
            $table->string('customer_phone')->nullable();
            $table->double('total_amount')->default(0);
            $table->enum('payment_status', ['Unpaid', 'Paid'])->default('Unpaid');
            $table->enum('order_status', ['Received', 'Production', 'Finished', 'Delivered'])->default('Received');
            $table->string('proof_image_path')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
