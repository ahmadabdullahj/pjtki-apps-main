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
        // 1. Sales Partners: Add referred_by (code is already there)
        Schema::table('sales_partners', function (Blueprint $table) {
            if (!Schema::hasColumn('sales_partners', 'referred_by')) {
                $table->string('referred_by')->nullable()->after('code');
            }
        });

        // 2. Agencies: Add code and referred_by
        Schema::table('agencies', function (Blueprint $table) {
            if (!Schema::hasColumn('agencies', 'code')) {
                $table->string('code')->unique()->nullable()->after('status');
            }
            if (!Schema::hasColumn('agencies', 'referred_by')) {
                $table->string('referred_by')->nullable()->after('code');
            }
        });

        // 3. Training Centers: Add code and referred_by
        Schema::table('training_centers', function (Blueprint $table) {
            if (!Schema::hasColumn('training_centers', 'code')) {
                $table->string('code')->unique()->nullable()->after('status');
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
            if (Schema::hasColumn('sales_partners', 'referred_by')) {
                $table->dropColumn('referred_by');
            }
        });

        Schema::table('agencies', function (Blueprint $table) {
            if (Schema::hasColumn('agencies', 'referred_by')) {
                $table->dropColumn('referred_by');
            }
            if (Schema::hasColumn('agencies', 'code')) {
                $table->dropColumn('code');
            }
        });

        Schema::table('training_centers', function (Blueprint $table) {
            if (Schema::hasColumn('training_centers', 'referred_by')) {
                $table->dropColumn('referred_by');
            }
            if (Schema::hasColumn('training_centers', 'code')) {
                $table->dropColumn('code');
            }
        });
    }
};
