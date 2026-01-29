<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('trainings', function (Blueprint $table) {
            $table->foreignId('training_center_id')->nullable()->constrained()->onDelete('cascade');
            $table->integer('level')->default(1);
            $table->string('method')->default('offline'); // online, offline
            $table->text('syllabus')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('trainings', function (Blueprint $table) {
            $table->dropForeign(['training_center_id']);
            $table->dropColumn(['training_center_id', 'level', 'method', 'syllabus']);
        });
    }
};
