<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Profile;
use App\Models\CandidateDetail;
use App\Models\Agency;
use App\Models\TrainingCenter;
use App\Models\SalesPartner;
use App\Models\Wallet;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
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

    private function resolveReferral($referralCode)
    {
        if (!$referralCode) return [null, null];
        
        // Check SalesPartner
        $salesPartner = SalesPartner::where('code', $referralCode)->first();
        if ($salesPartner) return [$referralCode, $salesPartner->id];

        // Check Agency
        $agency = Agency::where('code', $referralCode)->first();
        if ($agency) return [$referralCode, null];

        // Check TrainingCenter
        $training = TrainingCenter::where('code', $referralCode)->first();
        if ($training) return [$referralCode, null];

        return [null, null];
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
            'referral_code' => ['nullable', 'string'],
            'agree_terms' => ['required', 'accepted'],
        ]);

        $referredBy = null;
        $salesPartnerId = null;

        if ($request->referral_code) {
            list($referredBy, $salesPartnerId) = $this->resolveReferral($request->referral_code);
            if (!$referredBy) {
                return back()->withErrors(['referral_code' => 'Kode referral tidak valid.'])->withInput();
            }
        }

        $userData = [
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'candidate',
            'status' => 'active',
            'phone' => $request->phone,
            'referred_by' => $referredBy,
            'sales_partner_id' => $salesPartnerId,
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
            'mitra_type' => ['required', 'in:agency,training,sales'],
            'company_name' => ['required', 'string', 'max:255'],
            // license_number is optional for sales
            'license_number' => ['required_unless:mitra_type,sales', 'nullable', 'string', 'max:100'],
            'address' => ['required', 'string'],
            'logo' => ['nullable', 'image', 'max:2048'],
            'referral_code' => ['nullable', 'string'],
            'agree_terms' => ['required', 'accepted'],
        ]);

        $logoPath = null;
        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('logos', 'public');
        }

        $referredBy = null;
        $salesPartnerId = null;

        if ($request->referral_code) {
            list($referredBy, $salesPartnerId) = $this->resolveReferral($request->referral_code);
            if (!$referredBy) {
                return back()->withErrors(['referral_code' => 'Kode referral tidak valid.'])->withInput();
            }
        }

        $roleMap = [
            'agency' => 'agency_partner',
            'training' => 'training_partner',
            'sales' => 'sales_partner',
        ];

        $role = $roleMap[$request->mitra_type];

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $role,
            'status' => 'pending', // Mitra needs verification
            'phone' => $request->phone,
            'referred_by' => $referredBy,
            'sales_partner_id' => $salesPartnerId,
        ]);

        $mitraLabel = match($request->mitra_type) {
            'agency' => 'Agensi',
            'training' => 'LPK',
            'sales' => 'Sales',
        };

        Profile::create([
            'user_id' => $user->id,
            'phone' => $request->phone,
            'address' => $request->address,
            'bio' => 'Mitra ' . $mitraLabel,
        ]);

        if ($request->mitra_type == 'agency') {
            $code = 'AG-' . strtoupper(Str::random(6));
            while (Agency::where('code', $code)->exists()) {
                $code = 'AG-' . strtoupper(Str::random(6));
            }

            Agency::create([
                'user_id' => $user->id,
                'company_name' => $request->company_name,
                'license_number' => $request->license_number,
                'description' => 'Agensi Penyalur Tenaga Kerja',
                'address' => $request->address,
                'status' => 'pending',
                'logo' => $logoPath,
                'code' => $code,
                'referred_by' => $referredBy,
            ]);
        } elseif ($request->mitra_type == 'training') {
            $code = 'LPK-' . strtoupper(Str::random(6));
            while (TrainingCenter::where('code', $code)->exists()) {
                $code = 'LPK-' . strtoupper(Str::random(6));
            }

            TrainingCenter::create([
                'user_id' => $user->id,
                'institution_name' => $request->company_name,
                'accreditation' => '-',
                'description' => 'Lembaga Pelatihan Kerja',
                'address' => $request->address,
                'status' => 'pending',
                'logo' => $logoPath,
                'code' => $code,
                'referred_by' => $referredBy,
            ]);
        } elseif ($request->mitra_type == 'sales') {
            // Generate unique referral code
            $code = 'SP-' . strtoupper(Str::random(6));
            while (SalesPartner::where('code', $code)->exists()) {
                $code = 'SP-' . strtoupper(Str::random(6));
            }

            SalesPartner::create([
                'user_id' => $user->id,
                'company_name' => $request->company_name, // Optional for sales, but using input
                'code' => $code,
                'phone' => $request->phone,
                'address' => $request->address,
                'status' => 'pending',
                'commission_rate' => 10.00,
                'total_earned' => 0,
                'logo' => $logoPath,
                'referred_by' => $referredBy,
            ]);
        }

        Wallet::create(['user_id' => $user->id, 'balance' => 0]);

        Auth::login($user);

        return redirect()->route('dashboard')->with('status', 'Pendaftaran berhasil! Akun Anda sedang dalam proses verifikasi.');
    }
}
