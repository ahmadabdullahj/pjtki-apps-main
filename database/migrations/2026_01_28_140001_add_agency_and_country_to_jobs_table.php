<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('jobs', function (Blueprint $table) {
            $table->foreignId('agency_id')->nullable()->constrained()->onDelete('cascade');
            $table->foreignId('country_id')->nullable()->constrained()->onDelete('set null');
            $table->decimal('flight_fee', 10, 2)->nullable();
            $table->integer('quota')->default(1);
            $table->string('status')->default('open');
        });
    }

    public function down(): void
    {
        Schema::table('jobs', function (Blueprint $table) {
            $table->dropForeign(['agency_id']);
            $table->dropForeign(['country_id']);
            $table->dropColumn(['agency_id', 'country_id', 'flight_fee', 'quota', 'status']);
        });
    }
};
