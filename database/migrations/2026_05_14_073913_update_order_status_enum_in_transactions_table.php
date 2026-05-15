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
        DB::statement("ALTER TABLE transactions MODIFY COLUMN order_status ENUM('Received', 'Production', 'Finished', 'Delivered', 'Membership', 'Operational') DEFAULT 'Received'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE transactions MODIFY COLUMN order_status ENUM('Received', 'Production', 'Finished', 'Delivered') DEFAULT 'Received'");
    }
};
