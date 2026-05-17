<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('transactions', 'intake_image_path')) {
            Schema::table('transactions', function (Blueprint $table) {
                $table->string('intake_image_path')->nullable()->after('proof_image_path');
            });
        }
    }

    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropColumn('intake_image_path');
        });
    }
};
