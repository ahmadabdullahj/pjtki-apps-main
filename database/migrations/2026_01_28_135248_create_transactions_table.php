<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->comment('Payer');
            $table->foreignId('recipient_id')->nullable()->constrained('users')->comment('Payee');
            $table->decimal('amount', 15, 2);
            $table->string('type'); // deposit, withdrawal, job_fee, training_fee, commission
            $table->string('status')->default('pending'); // pending, success, failed
            $table->nullableMorphs('reference'); // polymorphic relation to job/training/etc
            $table->decimal('admin_fee', 10, 2)->default(0);
            $table->decimal('tax', 10, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
