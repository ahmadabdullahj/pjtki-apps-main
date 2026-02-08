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
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'referred_by')) {
                $table->string('referred_by')->nullable()->after('status');
            }
            if (!Schema::hasColumn('users', 'sales_partner_id')) {
                $table->foreignId('sales_partner_id')->nullable()->after('referred_by')->constrained('sales_partners')->onDelete('set null');
            }
        });
        
        // Ensure SalesPartners has code if not already
        if (Schema::hasTable('sales_partners') && !Schema::hasColumn('sales_partners', 'code')) {
             Schema::table('sales_partners', function (Blueprint $table) {
                $table->string('code')->unique()->nullable()->after('company_name');
             });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['sales_partner_id']);
            $table->dropColumn(['referred_by', 'sales_partner_id']);
        });
    }
};
