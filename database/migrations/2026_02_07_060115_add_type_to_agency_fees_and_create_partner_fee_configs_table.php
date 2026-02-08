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
        // 1. Add type to agency_fees
        if (Schema::hasTable('agency_fees')) {
            Schema::table('agency_fees', function (Blueprint $table) {
                if (!Schema::hasColumn('agency_fees', 'type')) {
                    $table->string('type')->default('flight')->after('fee')->comment('flight, placement, etc.');
                }
            });
        }

        // 2. Create partner_fee_configs
        if (!Schema::hasTable('partner_fee_configs')) {
            Schema::create('partner_fee_configs', function (Blueprint $table) {
                $table->id();
                $table->foreignId('owner_id')->constrained('users')->onDelete('cascade')->comment('The referrer/owner who sets the fee');
                $table->foreignId('target_user_id')->nullable()->constrained('users')->onDelete('cascade')->comment('Specific user override');
                $table->string('target_role')->nullable()->comment('Role based default: agency_partner, sales_partner, training_partner');
                $table->decimal('amount', 15, 2)->default(0);
                $table->string('fee_type')->default('referral_bonus'); // referral_bonus, transaction_fee, etc.
                $table->text('description')->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('partner_fee_configs');
        
        if (Schema::hasTable('agency_fees') && Schema::hasColumn('agency_fees', 'type')) {
            Schema::table('agency_fees', function (Blueprint $table) {
                $table->dropColumn('type');
            });
        }
    }
};
