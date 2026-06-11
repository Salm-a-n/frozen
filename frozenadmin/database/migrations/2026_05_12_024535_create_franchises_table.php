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
        Schema::create('franchises', function (Blueprint $table) {
            $table->id();
            
            // Personal Information
            $table->string('full_name');
            $table->string('phone');
            $table->string('email')->index();
            $table->string('city');
            $table->string('country');
            
            // Investment Information
            $table->string('has_capital')->nullable();
            $table->string('budget')->nullable();
            $table->string('ownership_type')->nullable();
            
            // Location Information
            $table->string('preferred_location')->nullable();
            $table->string('has_location')->nullable();
            $table->longText('location_description')->nullable();
            $table->string('store_size')->nullable();
            
            // Background Information
            $table->string('has_experience')->nullable();
            $table->longText('experience_description')->nullable();
            $table->string('owned_business')->nullable();
            
            // Goals & Timeline
            $table->longText('reason')->nullable();
            $table->string('timeline')->nullable();
            
            // Additional Information
            $table->string('linkedin')->nullable();
            $table->longText('comments')->nullable();
            
            // Admin Status
            $table->enum('status', ['pending', 'reviewed', 'approved', 'rejected'])->default('pending');
            $table->longText('admin_notes')->nullable();
            
            // Timestamps
            $table->timestamps();
            $table->softDeletes();
            
            // Indexes for performance
            $table->index('phone');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('franchises');
    }
};