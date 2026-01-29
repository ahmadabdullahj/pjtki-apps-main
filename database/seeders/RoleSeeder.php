<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Participant;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Admin
        User::updateOrCreate(
            ['email' => 'admin@pjtki.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'status' => 'active',
                'email_verified_at' => now(),
            ]
        );

        // 2. Sales Manager (Internal)
        User::updateOrCreate(
            ['email' => 'sales@pjtki.com'],
            [
                'name' => 'Manager Sales',
                'password' => Hash::make('password'),
                'role' => 'sales',
                'status' => 'active',
                'email_verified_at' => now(),
            ]
        );

        // 3. Agency Manager (Internal - Manager Mitra Agency)
        User::updateOrCreate(
            ['email' => 'agency@pjtki.com'],
            [
                'name' => 'Manager Mitra Agency',
                'password' => Hash::make('password'),
                'role' => 'agency',
                'status' => 'active',
                'email_verified_at' => now(),
            ]
        );

        // 4. Finance Manager (Internal)
        User::updateOrCreate(
            ['email' => 'finance@pjtki.com'],
            [
                'name' => 'Manager Keuangan',
                'password' => Hash::make('password'),
                'role' => 'finance',
                'status' => 'active',
                'email_verified_at' => now(),
            ]
        );

        // 5. Training Manager (Internal)
        User::updateOrCreate(
            ['email' => 'training@pjtki.com'],
            [
                'name' => 'Manager Pelatihan',
                'password' => Hash::make('password'),
                'role' => 'training',
                'status' => 'active',
                'email_verified_at' => now(),
            ]
        );

        // 6. User (Candidate)
        $candidate = User::updateOrCreate(
            ['email' => 'user@pjtki.com'],
            [
                'name' => 'User Peserta',
                'password' => Hash::make('password'),
                'role' => 'candidate',
                'status' => 'active',
                'email_verified_at' => now(),
            ]
        );

        // Create Participant record for the candidate
        Participant::firstOrCreate(
            ['user_id' => $candidate->id],
            [
                'name' => $candidate->name,
                'email' => $candidate->email,
                'status' => 'pending',
            ]
        );

        // Additional: Mitra Agency (Partner)
        User::updateOrCreate(
            ['email' => 'mitra_agency@pjtki.com'],
            [
                'name' => 'Mitra Agency Partner',
                'password' => Hash::make('password'),
                'role' => 'agency_partner',
                'status' => 'active',
                'email_verified_at' => now(),
            ]
        );

        // Additional: Mitra Training (Partner)
        User::updateOrCreate(
            ['email' => 'mitra_training@pjtki.com'],
            [
                'name' => 'Mitra LPK Partner',
                'password' => Hash::make('password'),
                'role' => 'training_partner',
                'status' => 'active',
                'email_verified_at' => now(),
            ]
        );
    }
}
