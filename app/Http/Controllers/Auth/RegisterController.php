<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Profile;
use App\Models\Participant;
use App\Models\Agency;
use App\Models\TrainingCenter;
use App\Models\Wallet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.register-type');
    }

    public function showUserRegistrationForm()
    {
        return view('auth.register-user');
    }

    public function showMitraRegistrationForm()
    {
        return view('auth.register-mitra');
    }

    public function registerUser(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'phone' => ['required', 'string', 'max:20'],
            'id_card_number' => ['required', 'string', 'max:20'],
            'birth_date' => ['required', 'date'],
            'gender' => ['required', 'in:male,female,L,P'], // Adjust validation to accept L/P or male/female
            'address' => ['required', 'string'],
            'agree_terms' => ['required', 'accepted'],
        ]);

        $genderMap = ['L' => 'male', 'P' => 'female', 'male' => 'male', 'female' => 'female'];
        $gender = $genderMap[$request->gender] ?? 'male';

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'candidate',
            'status' => 'active',
        ]);

        Profile::create([
            'user_id' => $user->id,
            'phone' => $request->phone,
            'address' => $request->address,
            'identity_no' => $request->id_card_number,
            'bio' => 'Calon Tenaga Kerja Indonesia',
        ]);

        // Create Participant Record
        Participant::create([
            'user_id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'phone' => $request->phone,
            'birth_date' => $request->birth_date,
            'address' => $request->address,
            'gender' => $gender,
            'status' => 'pending',
            'progress' => 0,
        ]);

        // Keep CandidateDetail for backward compatibility if needed, or remove if fully deprecated.
        // For now, I'll keep it as the seeder uses it too, to avoid breaking other parts.
        CandidateDetail::create([
            'user_id' => $user->id,
            'skills' => [],
            'preferred_countries' => [],
        ]);

        Wallet::create(['user_id' => $user->id, 'balance' => 0]);

        Auth::login($user);

        return redirect()->route('dashboard');
    }

    public function registerMitra(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'phone' => ['required', 'string', 'max:20'],
            'mitra_type' => ['required', 'in:agency,training'],
            'company_name' => ['required', 'string', 'max:255'],
            'license_number' => ['required', 'string', 'max:100'],
            'address' => ['required', 'string'],
            'agree_terms' => ['required', 'accepted'],
        ]);

        $role = $request->mitra_type == 'agency' ? 'agency_partner' : 'training_partner';

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $role,
            'status' => 'pending', // Mitra needs verification
        ]);

        Profile::create([
            'user_id' => $user->id,
            'phone' => $request->phone,
            'address' => $request->address,
            'bio' => 'Mitra ' . ($request->mitra_type == 'agency' ? 'Agensi' : 'LPK'),
        ]);

        if ($request->mitra_type == 'agency') {
            Agency::create([
                'user_id' => $user->id,
                'company_name' => $request->company_name,
                'license_number' => $request->license_number,
                'description' => 'Agensi Penyalur Tenaga Kerja',
                'address' => $request->address,
                'status' => 'pending',
            ]);
        } else {
            TrainingCenter::create([
                'user_id' => $user->id,
                'institution_name' => $request->company_name,
                'accreditation' => '-',
                'description' => 'Lembaga Pelatihan Kerja',
                'address' => $request->address,
                'status' => 'pending',
            ]);
        }

        Wallet::create(['user_id' => $user->id, 'balance' => 0]);

        Auth::login($user);

        return redirect()->route('dashboard')->with('status', 'Pendaftaran berhasil! Akun Anda sedang dalam proses verifikasi.');
    }
}
