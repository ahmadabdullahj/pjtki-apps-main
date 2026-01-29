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
        // Drop tables in correct dependency order (children first)
        Schema::dropIfExists('agency_processes');
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('training_progress');
        Schema::dropIfExists('job_training_requirements');
        Schema::dropIfExists('vouchers');
        Schema::dropIfExists('country_fees');
        Schema::dropIfExists('partner_payouts');
        Schema::dropIfExists('partner_users');
        Schema::dropIfExists('partners');
        Schema::dropIfExists('training_levels');
        Schema::dropIfExists('job_types');
        Schema::dropIfExists('divisions');

        // 1. Divisions
        Schema::create('divisions', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code')->unique()->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
        });

        // 2. Job Types
        Schema::create('job_types', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->timestamps();
        });

        // 3. Training Levels
        Schema::create('training_levels', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->integer('level_order')->default(0);
            $table->timestamps();
        });

        // 4. Partners (Parent for Agencies/LPK or specific entity)
        Schema::create('partners', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('type'); // agency, lpk, other
            $table->string('status')->default('active');
            $table->text('address')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->string('website')->nullable();
            $table->timestamps();
        });

        // 5. Partner Users (Pivot or relationship)
        Schema::create('partner_users', function (Blueprint $table) {
            $table->id();
            $table->foreignId('partner_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('role')->default('member');
            $table->timestamps();
        });

        // 6. Partner Payouts
        Schema::create('partner_payouts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('partner_id')->constrained()->onDelete('cascade');
            $table->decimal('amount', 12, 2);
            $table->string('status')->default('pending');
            $table->date('payout_date')->nullable();
            $table->string('reference_number')->nullable();
            $table->timestamps();
        });

        // 7. Country Fees
        Schema::create('country_fees', function (Blueprint $table) {
            $table->id();
            $table->foreignId('country_id')->constrained()->onDelete('cascade');
            $table->string('fee_type'); // visa, placement, insurance
            $table->decimal('amount', 12, 2);
            $table->string('currency')->default('IDR');
            $table->timestamps();
        });

        // 8. Vouchers
        Schema::create('vouchers', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('type')->default('fixed'); // fixed, percent
            $table->decimal('discount_amount', 12, 2)->default(0);
            $table->integer('discount_percentage')->default(0);
            $table->decimal('min_transaction_amount', 12, 2)->default(0);
            $table->integer('max_uses')->nullable();
            $table->integer('used_count')->default(0);
            $table->dateTime('start_date')->nullable();
            $table->dateTime('end_date')->nullable();
            $table->boolean('is_active')->default(true);
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
        });

        // 9. Job Training Requirements (Pivot)
        Schema::create('job_training_requirements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('job_id')->constrained()->onDelete('cascade');
            // Check if training_programs table exists, otherwise use trainings
            // Since 'trainings' exists, we assume it represents programs.
            $table->foreignId('training_id')->constrained('trainings')->onDelete('cascade'); 
            $table->boolean('is_mandatory')->default(true);
            $table->timestamps();
        });

        // 10. Training Progress
        Schema::create('training_progress', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('training_id')->constrained('trainings')->onDelete('cascade');
            $table->integer('progress_percentage')->default(0);
            $table->string('status')->default('ongoing'); // ongoing, completed, failed
            $table->text('current_module')->nullable();
            $table->timestamps();
        });

        // 11. Participants - MOVED TO SEPARATE MIGRATION 2026_01_29_090059
        // Schema::create('participants', function (Blueprint $table) {
        //     $table->id();
        //     $table->string('name');
        //     $table->string('email')->nullable();
        //     $table->string('phone')->nullable();
        //     $table->string('type')->default('guest');
        //     $table->timestamps();
        // });

        // 12. Audit Logs
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            $table->string('action');
            $table->string('model_type')->nullable();
            $table->unsignedBigInteger('model_id')->nullable();
            $table->text('old_values')->nullable();
            $table->text('new_values')->nullable();
            $table->string('ip_address')->nullable();
            $table->string('user_agent')->nullable();
            $table->timestamps();
        });

        // 13. Agency Processes
        Schema::create('agency_processes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agency_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Candidate
            $table->foreignId('job_id')->nullable()->constrained()->onDelete('set null');
            $table->string('stage'); // interview, medical, visa, flight
            $table->string('status'); // pending, approved, rejected
            $table->date('process_date');
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // 14. Training Programs (If distinct from trainings)
        // If 'trainings' is the table, we might alias or skip. 
        // Image has 'training_programs'. 'trainings' exists.
        // I will create 'training_programs' if it doesn't exist to be safe, or assume 'trainings' covers it.
        // Let's create 'training_programs' as a separate table if needed, but 'trainings' likely covers it.
        // I will stick to 'trainings' references above. If 'training_programs' is explicitly requested as separate, I'd add it.
        // Given 'trainings' table exists, I'll assume it maps to 'training_programs' in the diagram.
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('agency_processes');
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('participants');
        Schema::dropIfExists('training_progress');
        Schema::dropIfExists('job_training_requirements');
        Schema::dropIfExists('vouchers');
        Schema::dropIfExists('country_fees');
        Schema::dropIfExists('partner_payouts');
        Schema::dropIfExists('partner_users');
        Schema::dropIfExists('partners');
        Schema::dropIfExists('training_levels');
        Schema::dropIfExists('job_types');
        Schema::dropIfExists('divisions');
    }
};
