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
        // 1. Pivot for Services
        Schema::create('outlet_service', function (Blueprint $table) {
            $table->id();
            $table->foreignId('outlet_id')->constrained()->onDelete('cascade');
            $table->foreignId('service_id')->constrained()->onDelete('cascade');
            $table->timestamps();
        });

        // Migrate existing service-outlet relations
        $services = \App\Models\Service::whereNotNull('outlet_id')->get();
        foreach ($services as $service) {
            \Illuminate\Support\Facades\DB::table('outlet_service')->insert([
                'outlet_id' => $service->outlet_id,
                'service_id' => $service->id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // 2. Pivot for Membership Packages
        Schema::create('membership_package_outlet', function (Blueprint $table) {
            $table->id();
            $table->foreignId('outlet_id')->constrained()->onDelete('cascade');
            $table->foreignId('membership_package_id')->constrained()->onDelete('cascade');
            $table->timestamps();
        });

        // Migrate existing package-outlet relations
        $packages = \App\Models\MembershipPackage::whereNotNull('outlet_id')->get();
        foreach ($packages as $package) {
            \Illuminate\Support\Facades\DB::table('membership_package_outlet')->insert([
                'outlet_id' => $package->outlet_id,
                'membership_package_id' => $package->id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // Remove single outlet_id columns
        Schema::table('services', function (Blueprint $table) {
            $table->dropForeign(['outlet_id']);
            $table->dropColumn('outlet_id');
        });

        Schema::table('membership_packages', function (Blueprint $table) {
            $table->dropForeign(['outlet_id']);
            $table->dropColumn('outlet_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('outlet_service');
        Schema::dropIfExists('membership_package_outlet');
        
        Schema::table('services', function (Blueprint $table) {
            $table->foreignId('outlet_id')->nullable()->constrained();
        });
        
        Schema::table('membership_packages', function (Blueprint $table) {
            $table->foreignId('outlet_id')->nullable()->constrained();
        });
    }
};
