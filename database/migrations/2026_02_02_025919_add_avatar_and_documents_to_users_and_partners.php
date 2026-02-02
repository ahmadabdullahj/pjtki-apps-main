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
        // 1. Users Table
        if (Schema::hasTable('users')) {
            Schema::table('users', function (Blueprint $table) {
                if (!Schema::hasColumn('users', 'avatar')) {
                    $table->string('avatar')->nullable()->after('email');
                }
            });
        }

        // 2. Agencies Table
        if (Schema::hasTable('agencies')) {
            Schema::table('agencies', function (Blueprint $table) {
                if (!Schema::hasColumn('agencies', 'logo')) {
                    $table->string('logo')->nullable()->after('company_name');
                }
                if (!Schema::hasColumn('agencies', 'documents')) {
                    $table->json('documents')->nullable()->after('description');
                }
            });
        }

        // 3. Training Centers Table
        if (Schema::hasTable('training_centers')) {
            Schema::table('training_centers', function (Blueprint $table) {
                if (!Schema::hasColumn('training_centers', 'logo')) {
                    $table->string('logo')->nullable()->after('institution_name');
                }
                if (!Schema::hasColumn('training_centers', 'documents')) {
                    $table->json('documents')->nullable()->after('description');
                }
            });
        }

        // 4. Sales Partners Table
        if (Schema::hasTable('sales_partners')) {
            Schema::table('sales_partners', function (Blueprint $table) {
                if (!Schema::hasColumn('sales_partners', 'logo')) {
                    $table->string('logo')->nullable()->after('company_name');
                }
                if (!Schema::hasColumn('sales_partners', 'documents')) {
                    $table->json('documents')->nullable()->after('address');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('users')) {
            Schema::table('users', function (Blueprint $table) {
                if (Schema::hasColumn('users', 'avatar')) {
                    $table->dropColumn('avatar');
                }
            });
        }

        if (Schema::hasTable('agencies')) {
            Schema::table('agencies', function (Blueprint $table) {
                if (Schema::hasColumn('agencies', 'logo')) {
                    $table->dropColumn('logo');
                }
                if (Schema::hasColumn('agencies', 'documents')) {
                    $table->dropColumn('documents');
                }
            });
        }

        if (Schema::hasTable('training_centers')) {
            Schema::table('training_centers', function (Blueprint $table) {
                if (Schema::hasColumn('training_centers', 'logo')) {
                    $table->dropColumn('logo');
                }
                if (Schema::hasColumn('training_centers', 'documents')) {
                    $table->dropColumn('documents');
                }
            });
        }

        if (Schema::hasTable('sales_partners')) {
            Schema::table('sales_partners', function (Blueprint $table) {
                if (Schema::hasColumn('sales_partners', 'logo')) {
                    $table->dropColumn('logo');
                }
                if (Schema::hasColumn('sales_partners', 'documents')) {
                    $table->dropColumn('documents');
                }
            });
        }
    }
};
