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
        Schema::table('participants', function (Blueprint $table) {
            // Columns are now created in 2026_01_29_090059_create_participants_table.php
            // We only add the foreign key constraint here because sales_partners table 
            // is created in a later migration (2026_01_30) than participants table.
            
            if (Schema::hasColumn('participants', 'sales_partner_id')) {
                // Check if foreign key already exists (optional, but good for safety)
                // For SQLite/MySQL, usually fine to just try adding if not exists
                $table->foreign('sales_partner_id')
                      ->references('id')
                      ->on('sales_partners')
                      ->nullOnDelete();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('participants', function (Blueprint $table) {
            $table->dropForeign(['sales_partner_id']);
            // Do not drop columns as they are now part of the base table definition
        });
    }
};
