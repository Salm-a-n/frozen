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

        // Schema::table('reward_codes', function (Blueprint $table) {
        //   $table->dropColumn([
        //     'rewareward_id',
        //     'token_expires_at',
        //     'is_claimed',
        //     'claimed_at',
        //     'user_id'
        // ]);
        // });

    }

    /**
     * Reverse the migrations.
     */

    // public function down(): void
    // {
    //    Schema::table('reward_codes', function (Blueprint $table) {
    //     $table->unsignedBigInteger('rewareward_id')->nullable();
    //     $table->timestamp('token_expires_at')->nullable();
    //     $table->boolean('is_claimed')->default(false);
    //     $table->unsignedBigInteger('user_id')->default(0);
    //     $table->boolean('claimed_status')->default(0);
    // });
    // }

};
