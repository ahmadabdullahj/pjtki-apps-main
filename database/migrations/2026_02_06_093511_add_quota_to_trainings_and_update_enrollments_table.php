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
            if (!Schema::hasColumn('trainings', 'quota')) {
                $table->integer('quota')->default(0)->after('fee');
            }
        });

        Schema::table('training_enrollments', function (Blueprint $table) {
            if (!Schema::hasColumn('training_enrollments', 'interview_date')) {
                $table->dateTime('interview_date')->nullable();
                $table->string('interview_location')->nullable();
                $table->string('interview_result')->nullable(); // passed, failed
            }
            // Add specific schedule for the participant if needed
            if (!Schema::hasColumn('training_enrollments', 'schedule_date')) {
                $table->date('schedule_date')->nullable();
            }
            
            // Ensure status can hold the new values (it is string already)
            // Values: daftar_pelatihan, proses, training, lolos, tidak_lolos, pending
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('trainings', function (Blueprint $table) {
            if (Schema::hasColumn('trainings', 'quota')) {
                $table->dropColumn('quota');
            }
        });

        Schema::table('training_enrollments', function (Blueprint $table) {
            $columns = ['interview_date', 'interview_location', 'interview_result', 'schedule_date'];
            foreach ($columns as $col) {
                if (Schema::hasColumn('training_enrollments', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
