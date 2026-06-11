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
        // Use Schema::table() NOT Schema::create()
        Schema::table('franchises', function (Blueprint $table) {
            // Drop the columns if they exist
            if (Schema::hasColumn('franchises', 'status')) {
                $table->dropColumn('status');
            }
            if (Schema::hasColumn('franchises', 'admin_notes')) {
                $table->dropColumn('admin_notes');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('franchises', function (Blueprint $table) {
            $table->enum('status', ['pending', 'reviewed', 'approved', 'rejected'])->default('pending');
            $table->text('admin_notes')->nullable();
        });
    }
};