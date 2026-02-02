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
        Schema::table('trainings', function (Blueprint $table) {
            if (!Schema::hasColumn('trainings', 'training_center_id')) {
                $table->foreignId('training_center_id')
                    ->after('id')
                    ->constrained('training_centers')
                    ->cascadeOnDelete();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('trainings', function (Blueprint $table) {
            $table->foreignId('training_center_id')
                ->after('id')
                ->constrained('training_centers')
                ->cascadeOnDelete();
        });
    }
};
