<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Profile;
use App\Models\CandidateDetail;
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
            'gender' => ['required', 'in:L,P'],
            'address' => ['required', 'string'],
            'avatar' => ['nullable', 'image', 'max:2048'],
            'agree_terms' => ['required', 'accepted'],
        ]);

        $userData = [
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'candidate',
            'status' => 'active',
            'phone' => $request->phone,
        ];

        if ($request->hasFile('avatar')) {
            $userData['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        $user = User::create($userData);

        Profile::create([
            'user_id' => $user->id,
            'phone' => $request->phone,
            'address' => $request->address,
            'identity_no' => $request->id_card_number,
            'bio' => 'Calon Tenaga Kerja Indonesia',
            'avatar' => $userData['avatar'] ?? null,
        ]);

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
            'logo' => ['nullable', 'image', 'max:2048'],
            'agree_terms' => ['required', 'accepted'],
        ]);

        $logoPath = null;
        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('logos', 'public');
        }

        $role = $request->mitra_type == 'agency' ? 'agency_partner' : 'training_partner';

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $role,
            'status' => 'pending', // Mitra needs verification
            'phone' => $request->phone,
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
                'logo' => $logoPath,
            ]);
        } else {
            TrainingCenter::create([
                'user_id' => $user->id,
                'institution_name' => $request->company_name,
                'accreditation' => '-',
                'description' => 'Lembaga Pelatihan Kerja',
                'address' => $request->address,
                'status' => 'pending',
                'logo' => $logoPath,
            ]);
        }

        Wallet::create(['user_id' => $user->id, 'balance' => 0]);

        Auth::login($user);

        return redirect()->route('dashboard')->with('status', 'Pendaftaran berhasil! Akun Anda sedang dalam proses verifikasi.');
    }
}
