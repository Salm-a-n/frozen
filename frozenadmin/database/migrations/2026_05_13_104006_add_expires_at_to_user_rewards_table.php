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
        Schema::table('user_rewards', function (Blueprint $table) {
            // Add expires_at column after claimed_status
            // This will store the exact expiration time for each reward
            $table->dateTime('expires_at')->nullable()->after('claimed_status');
            
            // Optional: Add reward_state computed column for clarity (if using MySQL 5.7+)
            // $table->string('reward_state')->default('ACTIVE')->after('expires_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('user_rewards', function (Blueprint $table) {
            $table->dropColumn('expires_at');
        });
    }
};