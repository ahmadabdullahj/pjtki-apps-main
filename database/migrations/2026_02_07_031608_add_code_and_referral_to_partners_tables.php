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
        // 1. Sales Partners (already has code, add referred_by)
        Schema::table('sales_partners', function (Blueprint $table) {
            if (!Schema::hasColumn('sales_partners', 'referred_by')) {
                $table->string('referred_by')->nullable()->after('code');
            }
        });

        // 2. Agencies (add code and referred_by)
        Schema::table('agencies', function (Blueprint $table) {
            if (!Schema::hasColumn('agencies', 'code')) {
                $table->string('code')->unique()->nullable()->after('company_name');
            }
            if (!Schema::hasColumn('agencies', 'referred_by')) {
                $table->string('referred_by')->nullable()->after('code');
            }
        });

        // 3. Training Centers (add code and referred_by)
        Schema::table('training_centers', function (Blueprint $table) {
            if (!Schema::hasColumn('training_centers', 'code')) {
                $table->string('code')->unique()->nullable()->after('institution_name');
            }
            if (!Schema::hasColumn('training_centers', 'referred_by')) {
                $table->string('referred_by')->nullable()->after('code');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sales_partners', function (Blueprint $table) {
            $table->dropColumn('referred_by');
        });

        Schema::table('agencies', function (Blueprint $table) {
            $table->dropColumn(['code', 'referred_by']);
        });

        Schema::table('training_centers', function (Blueprint $table) {
            $table->dropColumn(['code', 'referred_by']);
        });
    }
};
