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
        // 1. Permissions Table
        Schema::create('permissions', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // e.g., "Create User"
            $table->string('slug')->unique(); // e.g., "user.create"
            $table->string('group')->nullable(); // e.g., "User Management"
            $table->timestamps();
        });

        // 2. Role Permissions Pivot
        Schema::create('role_permissions', function (Blueprint $table) {
            $table->id();
            // Assuming roles table exists from previous migration
            $table->foreignId('role_id')->constrained('roles')->onDelete('cascade');
            $table->foreignId('permission_id')->constrained('permissions')->onDelete('cascade');
            $table->timestamps();
        });

        // 3. Sales Partners Table (Profile for Sales Role)
        Schema::create('sales_partners', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('company_name')->nullable(); // If agency/company
            $table->string('code')->unique()->nullable(); // Referral code
            $table->string('region')->nullable();
            $table->string('phone')->nullable();
            $table->text('address')->nullable();
            $table->string('status')->default('pending'); // pending, active, suspended
            $table->decimal('commission_rate', 5, 2)->default(10.00); // Percentage
            $table->decimal('total_earned', 15, 2)->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sales_partners');
        Schema::dropIfExists('role_permissions');
        Schema::dropIfExists('permissions');
    }
};
