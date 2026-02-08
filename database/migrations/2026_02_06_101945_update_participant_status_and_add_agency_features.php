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
        // 1. Update Participant Status to String to support custom statuses
        Schema::table('participants', function (Blueprint $table) {
            // Drop enum column and recreate as string to allow more values
            // Note: SQLite/some DBs might struggle with modifying enum, so we might need raw statement or just change definition if supported.
            // For Laravel standard, we can try changing it.
            // However, modifying enum is tricky. Let's try to just modify it to string.
            $table->string('status')->change(); 
        });

        // 2. Create Agency Fees table
        if (!Schema::hasTable('agency_fees')) {
            Schema::create('agency_fees', function (Blueprint $table) {
                $table->id();
                $table->foreignId('agency_id')->constrained('agencies')->onDelete('cascade');
                $table->foreignId('country_id')->constrained('countries')->onDelete('cascade');
                $table->decimal('fee', 15, 2)->default(0);
                $table->timestamps();
            });
        }

        // 3. Create Job Skills table
        if (!Schema::hasTable('job_skills')) {
            Schema::create('job_skills', function (Blueprint $table) {
                $table->id();
                $table->foreignId('job_id')->constrained('jobs')->onDelete('cascade');
                $table->string('name');
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('job_skills');
        Schema::dropIfExists('agency_fees');
        
        Schema::table('participants', function (Blueprint $table) {
            // Revert to enum if possible, or just leave as string
            // $table->enum('status', ['register', 'verifikasi', 'training', 'pending', 'flown'])->default('register')->change();
        });
    }
};
