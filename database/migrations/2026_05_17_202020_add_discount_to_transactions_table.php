<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            if (!Schema::hasColumn('transactions', 'discount')) {
                $table->double('discount')->default(0)->after('total_amount');
            }
            if (!Schema::hasColumn('transactions', 'voucher_code')) {
                $table->string('voucher_code')->nullable()->after('discount');
            }
        });
    }

    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropColumn(['discount', 'voucher_code']);
        });
    }
};
