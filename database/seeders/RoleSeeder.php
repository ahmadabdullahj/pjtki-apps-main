<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Participant;
use App\Models\Role;
use App\Models\Permission;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 0. Setup Roles and Permissions
        $roles = [
            ['code' => 'admin', 'name' => 'Super Admin'],
            ['code' => 'sales', 'name' => 'Manager Sales'],
            ['code' => 'agency', 'name' => 'Manager Mitra Agency'],
            ['code' => 'finance', 'name' => 'Manager Keuangan'],
            ['code' => 'training', 'name' => 'Manager Pelatihan'],
            ['code' => 'candidate', 'name' => 'Kandidat'],
            ['code' => 'sales_partner', 'name' => 'Mitra Sales'],
            ['code' => 'agency_partner', 'name' => 'Mitra Agency'],
            ['code' => 'training_partner', 'name' => 'Mitra Training'],
        ];

        foreach ($roles as $r) {
            Role::updateOrCreate(['code' => $r['code']], ['name' => $r['name']]);
        }

        // Define Permissions for Manager Sales
        $salesPermissions = [
            ['name' => 'View Sales Users', 'slug' => 'sales.users.view', 'group' => 'Sales Management'],
            ['name' => 'Create Sales Users', 'slug' => 'sales.users.create', 'group' => 'Sales Management'],
            ['name' => 'Edit Sales Users', 'slug' => 'sales.users.edit', 'group' => 'Sales Management'],
            ['name' => 'Delete Sales Users', 'slug' => 'sales.users.delete', 'group' => 'Sales Management'],
            
            ['name' => 'View Sales Verification', 'slug' => 'sales.verification.view', 'group' => 'Sales Verification'],
            ['name' => 'Approve Sales Users', 'slug' => 'sales.verification.approve', 'group' => 'Sales Verification'],
            ['name' => 'Reject Sales Users', 'slug' => 'sales.verification.reject', 'group' => 'Sales Verification'],
            
            ['name' => 'View Banned Sales', 'slug' => 'sales.banned.view', 'group' => 'Sales Banned'],
            ['name' => 'Restore Banned Sales', 'slug' => 'sales.banned.restore', 'group' => 'Sales Banned'],
            
            ['name' => 'View Sales Fee', 'slug' => 'sales.fee.view', 'group' => 'Sales Fee'],
            ['name' => 'Update Sales Fee', 'slug' => 'sales.fee.update', 'group' => 'Sales Fee'],
            
            ['name' => 'View Sales Requirements', 'slug' => 'sales.requirements.view', 'group' => 'Sales Requirements'],
            ['name' => 'Create Sales Requirements', 'slug' => 'sales.requirements.create', 'group' => 'Sales Requirements'],
            ['name' => 'Delete Sales Requirements', 'slug' => 'sales.requirements.delete', 'group' => 'Sales Requirements'],
            
            ['name' => 'View Payment System', 'slug' => 'sales.payment_system.view', 'group' => 'Sales Payment'],
            ['name' => 'Update Payment System', 'slug' => 'sales.payment_system.update', 'group' => 'Sales Payment'],
            
            ['name' => 'View Daily Withdrawals', 'slug' => 'sales.daily_withdrawals.view', 'group' => 'Sales Withdrawals'],
            ['name' => 'Update Daily Withdrawals', 'slug' => 'sales.daily_withdrawals.update', 'group' => 'Sales Withdrawals'],
        ];

        $salesRole = Role::where('code', 'sales')->first();
        
        foreach ($salesPermissions as $p) {
            $perm = Permission::updateOrCreate(
                ['slug' => $p['slug']],
                ['name' => $p['name'], 'group' => $p['group']]
            );
            
            // Assign to Manager Sales
            if ($salesRole && !$salesRole->permissions()->where('slug', $p['slug'])->exists()) {
                $salesRole->permissions()->attach($perm->id);
            }
        }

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
