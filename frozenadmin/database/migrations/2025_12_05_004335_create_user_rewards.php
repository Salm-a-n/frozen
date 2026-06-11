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
        Schema::create('user_rewards', function (Blueprint $table) {
            $table->id();
             $table->unsignedBigInteger('user_id');
    $table->unsignedBigInteger('reward_id');
    $table->unsignedBigInteger('reward_type_id');
    $table->boolean('claimed_status')->default(0);
    $table->timestamp('claimed_at')->nullable();
    $table->timestamp('claimed_update_at')->nullable();
    $table->timestamps();
    $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
    $table->foreign('reward_id')->references('id')->on('rewards')->onDelete('cascade');
    $table->foreign('reward_type_id')->references('id')->on('reward_type')->onDelete('cascade');

           
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_rewards');
    }
};
