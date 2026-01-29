<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('coupons', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->foreignId('creator_id')->constrained('users'); // Sales
            $table->string('type'); // fixed, percent
            $table->decimal('value', 10, 2);
            $table->string('valid_for'); // agency_reg, training, job
            $table->integer('max_usage')->default(1);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('coupons');
    }
};
