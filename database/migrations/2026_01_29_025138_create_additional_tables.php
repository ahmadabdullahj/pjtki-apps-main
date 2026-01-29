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
        // 1. Documents Table
        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('title');
            $table->string('type'); // e.g., 'Identity', 'Education', 'Certification'
            $table->string('file_path');
            $table->string('status')->default('pending'); // pending, verified, rejected
            $table->date('expiry_date')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // 2. Seminars Table
        Schema::create('seminars', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('speaker')->nullable();
            $table->string('location')->nullable();
            $table->dateTime('start_time');
            $table->dateTime('end_time')->nullable();
            $table->decimal('price', 12, 2)->default(0);
            $table->integer('capacity')->default(0);
            $table->boolean('is_active')->default(true);
            $table->string('image_path')->nullable();
            $table->timestamps();
        });

        // 3. Payouts Table
        Schema::create('payouts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->decimal('amount', 12, 2);
            $table->string('status')->default('pending'); // pending, processed, rejected
            $table->string('payment_method'); // bank_transfer, e-wallet
            $table->text('account_details'); // JSON or text
            $table->timestamp('processed_at')->nullable();
            $table->text('admin_notes')->nullable();
            $table->timestamps();
        });

        // 4. Referrals Table
        Schema::create('referrals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('referrer_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('referred_id')->nullable()->constrained('users')->onDelete('set null');
            $table->string('referral_code')->unique();
            $table->string('status')->default('active');
            $table->timestamps();
        });

        // 5. Sales Commissions Table
        Schema::create('sales_commissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // The sales person
            $table->foreignId('referral_id')->nullable()->constrained()->onDelete('set null');
            $table->decimal('amount', 12, 2);
            $table->string('description');
            $table->string('status')->default('pending'); // pending, paid
            $table->timestamps();
        });

        // 6. Job Bids Table (for Job Bidder feature)
        Schema::create('job_bids', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Candidate
            $table->foreignId('job_id')->constrained()->onDelete('cascade');
            $table->decimal('bid_amount', 12, 2)->nullable(); // Expected salary
            $table->text('proposal');
            $table->string('status')->default('pending');
            $table->timestamps();
        });

        // 7. System Settings Table
        Schema::create('system_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->string('type')->default('string'); // string, boolean, integer, json
            $table->string('group')->default('general');
            $table->timestamps();
        });

        // 8. Currency Rates Table
        Schema::create('currency_rates', function (Blueprint $table) {
            $table->id();
            $table->string('from_currency', 3);
            $table->string('to_currency', 3);
            $table->decimal('rate', 10, 4);
            $table->timestamps();
        });
        
        // 9. Seminar Registrations (Pivot)
        Schema::create('seminar_registrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('seminar_id')->constrained()->onDelete('cascade');
            $table->string('status')->default('registered'); // registered, attended, cancelled
            $table->string('payment_status')->default('pending'); // pending, paid
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('seminar_registrations');
        Schema::dropIfExists('currency_rates');
        Schema::dropIfExists('system_settings');
        Schema::dropIfExists('job_bids');
        Schema::dropIfExists('sales_commissions');
        Schema::dropIfExists('referrals');
        Schema::dropIfExists('payouts');
        Schema::dropIfExists('seminars');
        Schema::dropIfExists('documents');
    }
};
