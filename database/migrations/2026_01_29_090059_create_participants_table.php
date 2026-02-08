<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('participants'); // Drop if exists before creating
        Schema::create('participants', function (Blueprint $table) {

            // Primary Key
            $table->id();

            // Basic Info
            $table->string('name');
            $table->string('email')->nullable();
            $table->string('phone', 20)->nullable();
            $table->date('birth_date')->nullable();
            $table->text('address')->nullable();

            // Gender
            $table->enum('gender', ['male', 'female'])->nullable();

            // Photo
            $table->string('photo')->nullable();

            // Relations
            $table->foreignId('user_id')->nullable()->constrained('users')->cascadeOnDelete();
            $table->foreignId('agency_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('country_id')->nullable()->constrained('countries')->nullOnDelete();
            // $table->foreignId('job_type_id')->nullable()->constrained()->nullOnDelete(); // Commented out as job_types might not exist
            $table->foreignId('training_center_id')->nullable()->constrained('users')->nullOnDelete();
            // $table->foreignId('training_program_id')->nullable()->constrained()->nullOnDelete(); // Commented out as training_programs might not exist

            // Training Info
            $table->string('training_status')->nullable();
            $table->date('training_start_date')->nullable();
            $table->date('training_end_date')->nullable();

            // Progress & Status
            $table->unsignedTinyInteger('progress')->default(0); // 0-100
            // Status: register, verifikasi, training, pending, flown
            $table->enum('status', ['register', 'verifikasi', 'training', 'pending', 'flown'])->default('register');

            // Flight Info
            $table->date('flight_date')->nullable();

            // Rejection
            $table->text('rejection_reason')->nullable();

            // Referral
            $table->string('referred_by')->nullable();
            $table->unsignedBigInteger('sales_partner_id')->nullable(); // Constraint added in later migration due to table order
            $table->string('voucher_code')->nullable();

            // Payment
            $table->decimal('total_fee', 15, 2)->default(0);
            $table->decimal('paid_amount', 15, 2)->default(0);
            $table->string('payment_status')->default('unpaid');

            // Approval
            $table->timestamp('approved_at')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();

            // Rejected
            $table->timestamp('rejected_at')->nullable();
            $table->foreignId('rejected_by')->nullable()->constrained('users')->nullOnDelete();

            // Timestamps
            $table->timestamps();

            // Indexes (Performance)
            $table->index('status');
            $table->index('payment_status');
            $table->index('agency_id');
            $table->index('training_center_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('participants');
    }
};
