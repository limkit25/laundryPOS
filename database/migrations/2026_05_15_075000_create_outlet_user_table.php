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
        Schema::create('outlet_user', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('outlet_id')->constrained()->onDelete('cascade');
            $table->timestamps();
        });

        // Migrate existing user-outlet relations
        $users = \App\Models\User::whereNotNull('outlet_id')->get();
        foreach ($users as $user) {
            \Illuminate\Support\Facades\DB::table('outlet_user')->insert([
                'user_id' => $user->id,
                'outlet_id' => $user->outlet_id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('outlet_user');
    }
};
