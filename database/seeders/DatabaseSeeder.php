<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Article;
use App\Models\Job;
use App\Models\Training;
use App\Models\Agency;
use App\Models\TrainingCenter;
use App\Models\Country;
use App\Models\Profile;
use App\Models\Participant;
use App\Models\CandidateDetail;
use App\Models\Wallet;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Admin
        $admin = User::updateOrCreate(
            ['email' => 'admin@pjtki.com'],
            [
                'name' => 'Super Admin',
                'password' => 'password', // Will be hashed by model cast
                'role' => 'admin',
                'status' => 'active'
            ]
        );
        Profile::updateOrCreate(['user_id' => $admin->id], ['bio' => 'Administrator']);
        Wallet::firstOrCreate(['user_id' => $admin->id], ['balance' => 0]);

        // 2. Manager Sales (Internal)
        $sales = User::updateOrCreate(
            ['email' => 'sales@pjtki.com'],
            [
                'name' => 'Manager Sales',
                'password' => 'password',
                'role' => 'sales',
                'status' => 'active'
            ]
        );
        Profile::updateOrCreate(['user_id' => $sales->id], ['bio' => 'Sales Manager']);
        Wallet::firstOrCreate(['user_id' => $sales->id], ['balance' => 0]);

        // 3. Manager Finance (Internal)
        $finance = User::updateOrCreate(
            ['email' => 'finance@pjtki.com'],
            [
                'name' => 'Manager Finance',
                'password' => 'password',
                'role' => 'finance',
                'status' => 'active'
            ]
        );
        Profile::updateOrCreate(['user_id' => $finance->id], ['bio' => 'Finance Manager']);
        Wallet::firstOrCreate(['user_id' => $finance->id], ['balance' => 0]);

        // 4. Manager Mitra Agency (Internal)
        $agencyManager = User::updateOrCreate(
            ['email' => 'manager_agency@pjtki.com'],
            [
                'name' => 'Manager Mitra Agency',
                'password' => 'password',
                'role' => 'agency',
                'status' => 'active'
            ]
        );
        Profile::updateOrCreate(['user_id' => $agencyManager->id], ['bio' => 'Agency Manager']);
        Wallet::firstOrCreate(['user_id' => $agencyManager->id], ['balance' => 0]);

        // 5. Manager Pelatihan (Internal)
        $trainingManager = User::updateOrCreate(
            ['email' => 'manager_training@pjtki.com'],
            [
                'name' => 'Manager Pelatihan',
                'password' => 'password',
                'role' => 'training',
                'status' => 'active'
            ]
        );
        Profile::updateOrCreate(['user_id' => $trainingManager->id], ['bio' => 'Training Manager']);
        Wallet::firstOrCreate(['user_id' => $trainingManager->id], ['balance' => 0]);

        // 6. Mitra Agensi (Partner - Agency Owner)
        $agencyOwner = User::updateOrCreate(
            ['email' => 'mitra_agency@pjtki.com'],
            [
                'name' => 'Budi Agency Partner',
                'password' => 'password',
                'role' => 'agency_partner',
                'status' => 'active'
            ]
        );
        Profile::updateOrCreate(['user_id' => $agencyOwner->id], ['phone' => '0811111111', 'address' => 'Jakarta Selatan']);
        Wallet::firstOrCreate(['user_id' => $agencyOwner->id], ['balance' => 0]);

        $agency = Agency::updateOrCreate(
            ['user_id' => $agencyOwner->id],
            [
                'company_name' => 'PT Maju Mundur Sentosa',
                'license_number' => 'SIP-12345/2024',
                'description' => 'Agensi resmi penyalur tenaga kerja ke luar negeri.',
                'address' => 'Jl. Sudirman No. 1, Jakarta',
                'status' => 'verified',
                'total_profit' => 0
            ]
        );

        // 7. Mitra Pelatihan (Partner - Training Center Owner)
        $lpkOwner = User::updateOrCreate(
            ['email' => 'mitra_training@pjtki.com'],
            [
                'name' => 'Siti LPK Partner',
                'password' => 'password',
                'role' => 'training_partner',
                'status' => 'active'
            ]
        );
        Profile::updateOrCreate(['user_id' => $lpkOwner->id], ['phone' => '0822222222', 'address' => 'Bandung']);
        Wallet::firstOrCreate(['user_id' => $lpkOwner->id], ['balance' => 0]);

        $lpk = TrainingCenter::updateOrCreate(
            ['user_id' => $lpkOwner->id],
            [
                'institution_name' => 'LPK Cahaya Bangsa',
                'accreditation' => 'A',
                'description' => 'Lembaga pelatihan kerja terpercaya sejak 2010.',
                'address' => 'Jl. Asia Afrika No. 10, Bandung',
                'status' => 'verified',
                'total_profit' => 0
            ]
        );

        // 8. Candidate (User Peserta)
        $candidate = User::updateOrCreate(
            ['email' => 'user@pjtki.com'],
            [
                'name' => 'User Peserta',
                'password' => 'password',
                'role' => 'candidate',
                'status' => 'active'
            ]
        );
        Profile::updateOrCreate(['user_id' => $candidate->id], ['phone' => '0833333333', 'address' => 'Surabaya']);
        Wallet::firstOrCreate(['user_id' => $candidate->id], ['balance' => 0]);
        
        // Create Participant record
        Participant::firstOrCreate(
            ['user_id' => $candidate->id],
            [
                'name' => $candidate->name,
                'email' => $candidate->email,
                'status' => 'pending',
                'progress' => 0,
            ]
        );

        // 9. Countries
        $my = Country::firstOrCreate(
            ['code' => 'MY'],
            [
                'name' => 'Malaysia',
                'currency' => 'MYR',
                'visa_requirements' => 'Paspor, Medical Checkup, Visa Kerja'
            ]
        );

        $jp = Country::firstOrCreate(
            ['code' => 'JP'],
            [
                'name' => 'Jepang',
                'currency' => 'JPY',
                'visa_requirements' => 'Paspor, Sertifikat Bahasa N4, SSW'
            ]
        );

        // 10. Jobs
        Job::firstOrCreate(
            ['title' => 'Operator Pabrik Elektronik'],
            [
                'agency_id' => $agency->id,
                'country_id' => $my->id,
                'country' => 'Malaysia',
                'company' => 'Electro Tech Sdn Bhd',
                'description' => 'Operator produksi komponen elektronik.',
                'salary' => 5500000,
                'contract_type' => 'Kontrak 2 Tahun',
                'requirements' => 'Usia 18-30 tahun, sehat jasmani.',
                'deadline' => '2025-12-31',
                'is_active' => true,
                'flight_fee' => 3000000,
                'quota' => 50,
                'status' => 'open'
            ]
        );

        Job::firstOrCreate(
            ['title' => 'Kaigo (Perawat Lansia)'],
            [
                'agency_id' => $agency->id,
                'country_id' => $jp->id,
                'country' => 'Jepang',
                'company' => 'Elder Care Tokyo',
                'description' => 'Merawat lansia di panti jompo.',
                'salary' => 18000000,
                'contract_type' => 'Kontrak 3 Tahun',
                'requirements' => 'Minimal N4, sertifikat skill Kaigo.',
                'deadline' => '2025-10-30',
                'is_active' => true,
                'flight_fee' => 15000000,
                'quota' => 20,
                'status' => 'open'
            ]
        );

        // 11. Trainings
        Training::firstOrCreate(
            ['title' => 'Bahasa Jepang N5-N4 Intensif'],
            [
                'training_center_id' => $lpk->id,
                'category' => 'Bahasa',
                'description' => 'Persiapan tes JLPT N4 untuk visa SSW.',
                'duration' => '3 Bulan',
                'fee' => 3500000,
                'start_date' => '2025-02-01',
                'instructor' => 'Sensei Kenji',
                'is_active' => true,
                'level' => 1,
                'method' => 'offline',
                'syllabus' => 'Hiragana, Katakana, Kanji Dasar, Bunpo N5-N4'
            ]
        );

        // 12. Articles
        Article::firstOrCreate(
            ['title' => 'Tips Sukses Kerja di Jepang'],
            [
                'excerpt' => 'Persiapan mental dan skill sebelum berangkat.',
                'content' => 'Isi artikel lengkap...',
                'category' => 'Tips',
                'image' => 'japan.jpg',
                'is_published' => true
            ]
        );
    }
}

