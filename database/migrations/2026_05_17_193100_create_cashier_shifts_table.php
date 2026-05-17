<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('cashier_shifts')) {
            Schema::create('cashier_shifts', function (Blueprint $table) {
                $table->id();
                $table->foreignId('outlet_id')->nullable()->constrained()->onDelete('cascade');
                $table->string('cashier_name');
                $table->dateTime('start_time');
                $table->dateTime('end_time')->nullable();
                $table->decimal('starting_cash', 15, 2);
                $table->decimal('sold_cash', 15, 2)->default(0.00);
                $table->decimal('sold_non_cash', 15, 2)->default(0.00);
                $table->decimal('expected_closing_cash', 15, 2)->default(0.00);
                $table->decimal('actual_closing_cash', 15, 2)->nullable();
                $table->decimal('difference', 15, 2)->nullable();
                $table->text('notes')->nullable();
                $table->string('status')->default('open');
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('cashier_shifts');
    }
};
