<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code')->unique();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Seed default roles
        DB::table('roles')->insert([
            [
                'id' => 1,
                'name' => 'Admin',
                'code' => 'admin',
                'description' => 'Administrator with full access',
                'is_active' => 1,
                'created_at' => '2026-01-28 10:17:22',
                'updated_at' => '2026-01-28 10:17:22',
            ],
            [
                'id' => 2,
                'name' => 'End User',
                'code' => 'end_user',
                'description' => 'Regular user or candidate (Calon TKI)',
                'is_active' => 1,
                'created_at' => '2026-01-28 10:17:22',
                'updated_at' => '2026-01-28 10:17:22',
            ],
            [
                'id' => 3,
                'name' => 'Agency',
                'code' => 'agency',
                'description' => 'Recruitment agency partner',
                'is_active' => 1,
                'created_at' => '2026-01-28 10:17:22',
                'updated_at' => '2026-01-28 10:17:22',
            ],
            [
                'id' => 4,
                'name' => 'Training Center',
                'code' => 'training',
                'description' => 'Training center partner',
                'is_active' => 1,
                'created_at' => '2026-01-28 10:17:22',
                'updated_at' => '2026-01-28 10:17:22',
            ],
            [
                'id' => 5,
                'name' => 'Sales',
                'code' => 'sales',
                'description' => 'Sales representative',
                'is_active' => 1,
                'created_at' => '2026-01-28 10:17:22',
                'updated_at' => '2026-01-28 10:17:22',
            ],
            [
                'id' => 6,
                'name' => 'LPK',
                'code' => 'lpk',
                'description' => 'Lembaga Pelatihan Kerja',
                'is_active' => 1,
                'created_at' => '2026-01-28 10:17:22',
                'updated_at' => '2026-01-28 10:17:22',
            ],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('roles');
    }
};
