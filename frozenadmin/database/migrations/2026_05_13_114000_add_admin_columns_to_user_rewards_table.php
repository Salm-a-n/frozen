<?php
// database/migrations/2026_01_15_000001_add_admin_columns_to_user_rewards.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('user_rewards', function (Blueprint $table) {
            // Add status for admin dropdown (pending/claimed)
            if (!Schema::hasColumn('user_rewards', 'admin_status')) {
                $table->enum('admin_status', ['pending', 'claimed'])->default('pending')->after('claimed_status');
            }
            
            // Add original expiry time (14 hours from claimed_at)
            if (!Schema::hasColumn('user_rewards', 'expires_at')) {
                $table->dateTime('expires_at')->nullable()->after('admin_status');
            }
            
            // Track who extended the time
            if (!Schema::hasColumn('user_rewards', 'extended_by_admin_id')) {
                $table->unsignedBigInteger('extended_by_admin_id')->nullable()->after('expires_at');
            }
            
            // Track how many hours were extended
            if (!Schema::hasColumn('user_rewards', 'extended_hours')) {
                $table->integer('extended_hours')->default(0)->after('extended_by_admin_id');
            }
            
            // Track last extension time
            if (!Schema::hasColumn('user_rewards', 'last_extended_at')) {
                $table->dateTime('last_extended_at')->nullable()->after('extended_hours');
            }
        });
    }

    public function down(): void
    {
        Schema::table('user_rewards', function (Blueprint $table) {
            $table->dropColumn([
                'admin_status', 
                'expires_at', 
                'extended_by_admin_id',
                'extended_hours',
                'last_extended_at'
            ]);
        });
    }
};