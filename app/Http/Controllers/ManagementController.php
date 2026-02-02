<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Job;
use App\Models\Training;
use App\Models\Agency;
use App\Models\TrainingCenter;
use App\Models\Transaction;
use App\Models\SalesCommission;
use App\Models\Payout;
use App\Models\SystemSetting;
use Illuminate\Support\Str;

class ManagementController extends Controller
{
    // --- ADMIN ALL USERS MANAGEMENT ---
    public function manageCustomUsers() {
        // Show ALL users for admin management
        $users = User::latest()->paginate(10);
        return view('admin.custom-users.index', compact('users'));
    }

    public function createCustomUser() {
        // Get all roles for selection
        $roles = \App\Models\Role::all();
        // Fallback if roles table is empty
        if($roles->isEmpty()) {
            $roles = [
                (object)['code' => 'admin', 'name' => 'Administrator'],
                (object)['code' => 'candidate', 'name' => 'Kandidat'],
                (object)['code' => 'agency_partner', 'name' => 'Mitra Agensi'],
                (object)['code' => 'sales_partner', 'name' => 'Mitra Sales'],
                (object)['code' => 'training_partner', 'name' => 'Mitra LPK'],
                (object)['code' => 'finance', 'name' => 'Finance'],
                (object)['code' => 'custom', 'name' => 'Custom User'],
            ];
        }
        return view('admin.custom-users.create', compact('roles'));
    }

    public function storeCustomUser(Request $request) {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8',
            'role' => 'required|string',
            'avatar' => 'nullable|image|max:2048',
        ]);

        $userData = [
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role' => $request->role,
            'status' => 'active',
        ];

        if ($request->hasFile('avatar')) {
            $userData['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        User::create($userData);

        return redirect()->route('admin.custom-users.index')->with('success', 'User berhasil ditambahkan.');
    }

    public function editCustomUser($id) {
        $user = User::findOrFail($id);
        
        $roles = \App\Models\Role::all();
        if($roles->isEmpty()) {
            $roles = [
                (object)['code' => 'admin', 'name' => 'Administrator'],
                (object)['code' => 'candidate', 'name' => 'Kandidat'],
                (object)['code' => 'agency_partner', 'name' => 'Mitra Agensi'],
                (object)['code' => 'sales_partner', 'name' => 'Mitra Sales'],
                (object)['code' => 'training_partner', 'name' => 'Mitra LPK'],
                (object)['code' => 'finance', 'name' => 'Finance'],
                (object)['code' => 'custom', 'name' => 'Custom User'],
            ];
        }

        return view('admin.custom-users.edit', compact('user', 'roles'));
    }

    public function updateCustomUser(Request $request, $id) {
        $user = User::findOrFail($id);
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,'.$id,
            'role' => 'required|string',
        ]);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
        ]);

        if ($request->password) {
            $user->update(['password' => bcrypt($request->password)]);
        }
        
        if ($request->status) {
            $user->update(['status' => $request->status]);
        }

        return redirect()->route('admin.custom-users.index')->with('success', 'User diperbarui.');
    }

    public function destroyCustomUser($id) {
        User::findOrFail($id)->delete();
        return back()->with('success', 'User dihapus.');
    }

    // --- SALES MANAGEMENT ---
    public function salesDashboard() {
        $data = [
            'total_sales_users' => User::where('role', 'sales_partner')->count(),
            'pending_verifications' => User::where('role', 'sales_partner')->where('status', 'pending')->count(),
            'total_commission_paid' => SalesCommission::where('status', 'paid')->sum('amount'),
            'pending_payouts' => Payout::where('status', 'pending')->count(),
        ];
        return view('admin.sales.dashboard', $data);
    }

    // 1. Management Sales (CRUD)
    public function manageSalesUsers() {
        $users = User::where('role', 'sales_partner')->with('salesPartner')->latest()->paginate(10);
        return view('admin.sales.users', compact('users'));
    }

    public function createSalesUser() {
        return view('admin.sales.create');
    }

    public function storeSalesUser(Request $request) {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8',
            'phone' => 'nullable|string',
            'company_name' => 'nullable|string',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role' => 'sales_partner',
            'status' => 'active',
        ]);

        \App\Models\SalesPartner::create([
            'user_id' => $user->id,
            'company_name' => $request->company_name,
            'phone' => $request->phone,
            'status' => 'active',
        ]);

        return redirect()->route('admin.sales.users')->with('success', 'Sales Partner berhasil ditambahkan.');
    }

    public function editSalesUser($id) {
        $user = User::with('salesPartner')->findOrFail($id);
        return view('admin.sales.edit', compact('user'));
    }

    public function updateSalesUser(Request $request, $id) {
        $user = User::findOrFail($id);
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,'.$id,
            'phone' => 'nullable|string',
            'company_name' => 'nullable|string',
            'logo' => 'nullable|image|max:2048',
            'avatar' => 'nullable|image|max:2048',
        ]);

        $userData = [
            'name' => $request->name,
            'email' => $request->email,
        ];

        if ($request->hasFile('avatar')) {
            if ($user->avatar && \Illuminate\Support\Facades\Storage::disk('public')->exists($user->avatar)) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($user->avatar);
            }
            $userData['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        $user->update($userData);
        
        if ($request->password) {
            $user->update(['password' => bcrypt($request->password)]);
        }

        $partnerData = [
            'company_name' => $request->company_name,
            'phone' => $request->phone,
        ];

        if ($request->hasFile('logo')) {
            // Delete old logo if exists (need to check relation first)
            $oldLogo = $user->salesPartner ? $user->salesPartner->logo : null;
            if ($oldLogo && \Illuminate\Support\Facades\Storage::disk('public')->exists($oldLogo)) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($oldLogo);
            }
            $partnerData['logo'] = $request->file('logo')->store('logos', 'public');
        }

        $user->salesPartner()->updateOrCreate(
            ['user_id' => $user->id],
            $partnerData
        );

        return redirect()->route('admin.sales.users')->with('success', 'Data Sales Partner diperbarui.');
    }

    public function destroySalesUser($id) {
        $user = User::findOrFail($id);
        $user->delete();
        return back()->with('success', 'Sales Partner dihapus.');
    }

    // 2. Verifikasi Sales
    public function salesVerification() {
        $users = User::where('role', 'sales_partner')->where('status', 'pending')->with('salesPartner')->get();
        return view('admin.sales.verification', compact('users'));
    }

    public function approveSalesUser($id) {
        $user = User::findOrFail($id);
        $user->update(['status' => 'active']);
        if($user->salesPartner) {
            $user->salesPartner->update(['status' => 'active']);
        }
        return back()->with('success', 'Sales Partner disetujui.');
    }

    public function rejectSalesUser($id) {
        $user = User::findOrFail($id);
        $user->update(['status' => 'banned']); 
        if($user->salesPartner) {
            $user->salesPartner->update(['status' => 'suspended']);
        }
        return back()->with('success', 'Sales Partner ditolak.');
    }
    
    // 3. Sales Banned
    public function salesBanned() {
        $users = User::where('role', 'sales_partner')->where('status', 'banned')->with('salesPartner')->get();
        return view('admin.sales.banned', compact('users'));
    }

    public function restoreSalesUser($id) {
        $user = User::findOrFail($id);
        $user->update(['status' => 'active']);
        if($user->salesPartner) {
            $user->salesPartner->update(['status' => 'active']);
        }
        return back()->with('success', 'Akun Sales Partner dipulihkan.');
    }

    // 4. Fee Sales (Settings)
    public function salesFee() {
        $settings = SystemSetting::where('group', 'sales_fee')->get();
        return view('admin.sales.fee', compact('settings'));
    }

    public function updateSalesFee(Request $request) {
        $data = $request->input('settings', []);
        foreach ($data as $key => $value) {
            SystemSetting::updateOrCreate(
                ['group' => 'sales_fee', 'key' => $key],
                ['value' => $value]
            );
        }
        return back()->with('success', 'Pengaturan Fee diperbarui.');
    }

    // 5. Custom Persyaratan Sales
    public function salesRequirements() {
        $requirements = SystemSetting::where('group', 'sales_requirements')->get();
        return view('admin.sales.requirements', compact('requirements'));
    }

    public function storeSalesRequirement(Request $request) {
        $request->validate([
            'title' => 'required|string',
            'type' => 'required|in:file,text,checkbox',
        ]);

        SystemSetting::create([
            'group' => 'sales_requirements',
            'key' => Str::slug($request->title),
            'value' => $request->title,
            'description' => $request->description,
            'type' => $request->type,
            'is_mandatory' => $request->has('is_mandatory'),
        ]);
        
        return back()->with('success', 'Persyaratan Sales berhasil ditambahkan.');
    }

    public function destroySalesRequirement($id) {
        SystemSetting::destroy($id);
        return back()->with('success', 'Persyaratan dihapus.');
    }
    
    // 6. Sistem Payment Sales
    public function salesPaymentSystem() {
        $settings = SystemSetting::where('group', 'sales_payment')->get();
        return view('admin.sales.payment-system', compact('settings'));
    }

    public function updateSalesPaymentSystem(Request $request) {
        $data = $request->input('settings', []);
        foreach ($data as $key => $value) {
            SystemSetting::updateOrCreate(
                ['group' => 'sales_payment', 'key' => $key],
                ['value' => $value]
            );
        }
        return back()->with('success', 'Sistem Pembayaran diperbarui.');
    }

    // 7. Custom Penarikan Harian Sales
    public function salesDailyWithdrawals() {
        $settings = SystemSetting::where('group', 'sales_withdrawal')->get();
        return view('admin.sales.daily-withdrawals', compact('settings'));
    }

    public function updateSalesDailyWithdrawals(Request $request) {
        $data = $request->input('settings', []);
        foreach ($data as $key => $value) {
            SystemSetting::updateOrCreate(
                ['group' => 'sales_withdrawal', 'key' => $key],
                ['value' => $value]
            );
        }
        return back()->with('success', 'Pengaturan Penarikan diperbarui.');
    }

    public function salesCustomPayout() {
        return view('admin.sales.custom-payout');
    }

    public function salesPayout() {
        $payouts = Payout::with('user')->whereHas('user', function($q) {
            $q->where('role', 'sales_partner');
        })->latest()->paginate(10);
        return view('admin.sales.payout', compact('payouts'));
    }

    // --- FINANCE MANAGEMENT ---
    public function financeDashboard() {
        $data = [
            'total_revenue' => Transaction::where('type', 'income')->sum('amount'),
            'total_cost' => Transaction::where('type', 'expense')->sum('amount'),
            'total_profit' => Transaction::where('type', 'income')->sum('amount') - Transaction::where('type', 'expense')->sum('amount'),
            'recent_transactions' => Transaction::latest()->take(5)->get(),
        ];
        return view('admin.finance.dashboard', $data);
    }

    // 1. Revenue
    public function financeRevenue() {
        $revenues = Transaction::where('type', 'income')->latest()->paginate(20);
        return view('admin.finance.revenue', compact('revenues'));
    }

    // 2. Profit
    public function financeProfit() {
        $revenue = Transaction::where('type', 'income')->sum('amount');
        $cost = Transaction::where('type', 'expense')->sum('amount');
        $profit = $revenue - $cost;
        
        // Monthly Profit Chart Data (Simplified)
        $monthlyProfits = Transaction::selectRaw('MONTH(created_at) as month, SUM(CASE WHEN type="income" THEN amount ELSE -amount END) as profit')
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        return view('admin.finance.profit', compact('profit', 'monthlyProfits'));
    }

    // 3. Transaksi Setiap Divisi
    public function financeTransactions(Request $request) {
        $query = Transaction::query();
        
        if ($request->has('division')) {
            // Assuming reference_type indicates division or we add a division column.
            // For now, filtering by type/description as proxy if needed.
        }

        $transactions = $query->latest()->paginate(20);
        return view('admin.finance.transactions', compact('transactions'));
    }

    // 4. Cost/Pengeluaran
    public function financeCost() {
        $costs = Transaction::where('type', 'expense')->latest()->paginate(20);
        return view('admin.finance.cost', compact('costs'));
    }
    
    // 5. Tax/Pajak
    public function financeTax() {
        $tax_collected = Transaction::sum('tax');
        $tax_transactions = Transaction::where('tax', '>', 0)->latest()->paginate(20);
        return view('admin.finance.tax', compact('tax_collected', 'tax_transactions'));
    }
    
    // 6. System Payment (Payout)
    public function financePayout() {
        $payouts = Payout::with('user')->latest()->paginate(15);
        return view('admin.finance.payout', compact('payouts'));
    }

    public function financePayoutApprove($id) {
        $payout = Payout::findOrFail($id);
        $payout->update(['status' => 'approved']);
        // Logic to transfer money or mark as paid
        return back()->with('success', 'Payout disetujui.');
    }

    public function financePayoutReject($id) {
        $payout = Payout::findOrFail($id);
        $payout->update(['status' => 'rejected']);
        return back()->with('success', 'Payout ditolak.');
    }
    
    // 7. Custom Cost Setting
    public function financeCustomCost() {
        $settings = SystemSetting::where('group', 'finance_cost')->get();
        return view('admin.finance.custom-cost', compact('settings'));
    }

    public function financeUpdateCustomCost(Request $request) {
        $data = $request->input('settings', []);
        foreach ($data as $key => $value) {
            SystemSetting::updateOrCreate(
                ['group' => 'finance_cost', 'key' => $key],
                ['value' => $value]
            );
        }
        return back()->with('success', 'Pengaturan Cost diperbarui.');
    }
    
    // 8. Custom Fee Divisi
    public function financeCustomFee() {
        $settings = SystemSetting::where('group', 'finance_fee')->get();
        return view('admin.finance.custom-fee', compact('settings'));
    }

    public function financeUpdateCustomFee(Request $request) {
        $data = $request->input('settings', []);
        foreach ($data as $key => $value) {
            SystemSetting::updateOrCreate(
                ['group' => 'finance_fee', 'key' => $key],
                ['value' => $value]
            );
        }
        return back()->with('success', 'Pengaturan Fee diperbarui.');
    }

    // --- AGENCY MANAGEMENT ---
    public function agencyDashboard() {
        $data = [
            'total_agencies' => Agency::count(),
            'active_agencies' => Agency::where('status', 'verified')->count(),
            'new_registrations' => Agency::where('created_at', '>=', now()->subDays(7))->count(),
            'pending_verifications' => Agency::where('status', 'pending')->count(),
        ];
        return view('admin.agency.dashboard', $data);
    }

    public function manageAgencies() {
        $stats = [
            'total' => Agency::count(),
            'verified' => Agency::where('status', 'verified')->count(),
            'pending' => Agency::where('status', 'pending')->count(),
            'rejected' => Agency::where('status', 'rejected')->count(),
        ];
        $agencies = Agency::with('user')->latest()->paginate(10);
        return view('admin.agencies.index', compact('stats', 'agencies'));
    }

    public function agencyVerification() {
        $agencies = Agency::with('user')->where('status', 'pending')->latest()->get();
        return view('admin.agency.verification', compact('agencies'));
    }
    
    // Custom Verification Logic
    public function agencyCustomVerification() {
        // Example: Settings for custom verification steps
        $settings = SystemSetting::where('group', 'agency_verification')->get();
        return view('admin.agency.custom-verification', compact('settings'));
    }

    public function updateCustomVerification(Request $request) {
        $data = $request->input('settings', []);
        
        // Define all possible keys for this group to handle unchecked checkboxes
        $allKeys = ['require_license', 'require_npwp', 'require_akta', 'auto_verify_email', 'manual_approval'];
        
        foreach ($allKeys as $key) {
            SystemSetting::updateOrCreate(
                ['group' => 'agency_verification', 'key' => $key],
                ['value' => isset($data[$key]) ? 1 : 0]
            );
        }

        return back()->with('success', 'Pengaturan verifikasi diperbarui.');
    }
    
    // Banned Agencies
    public function agencyBanned() {
        $agencies = Agency::with('user')->where('status', 'rejected')->latest()->get();
        return view('admin.agency.banned', compact('agencies'));
    }

    // Countries Management
    public function agencyCountries() {
        $countries = \App\Models\Country::all();
        return view('admin.agency.countries', compact('countries'));
    }

    public function storeCountry(Request $request) {
        $request->validate([
            'name' => 'required|string',
            'code' => 'required|string|unique:countries,code',
            'currency' => 'nullable|string',
        ]);
        \App\Models\Country::create($request->all());
        return back()->with('success', 'Negara berhasil ditambahkan.');
    }

    public function destroyCountry($id) {
        \App\Models\Country::destroy($id);
        return back()->with('success', 'Negara berhasil dihapus.');
    }

    // Pricing Settings
    public function agencyPricing() {
        $pricing = SystemSetting::where('group', 'agency_pricing')->get();
        return view('admin.agency.pricing', compact('pricing'));
    }
    
    public function updateAgencyPricing(Request $request) {
        $data = $request->input('settings', []);
        
        foreach ($data as $key => $value) {
            SystemSetting::updateOrCreate(
                ['group' => 'agency_pricing', 'key' => $key],
                ['value' => $value]
            );
        }
        return back()->with('success', 'Harga berhasil diperbarui.');
    }

    // Custom Requirements
    public function agencyRequirements() {
        $requirements = SystemSetting::where('group', 'agency_requirements')->get();
        return view('admin.agency.requirements', compact('requirements'));
    }

    public function updateAgencyRequirements(Request $request) {
         $request->validate([
             'title' => 'required|string',
             'type' => 'required|in:file,text,checkbox',
         ]);

         SystemSetting::create([
             'group' => 'agency_requirements',
             'key' => Str::slug($request->title),
             'value' => $request->title,
             'description' => $request->description,
             'type' => $request->type,
             'is_mandatory' => $request->has('is_mandatory'),
         ]);
         
         return back()->with('success', 'Persyaratan berhasil ditambahkan.');
    }

    // --- TRAINING MANAGEMENT ---
    public function trainingDashboard() {
        $data = [
            'total_lpks' => TrainingCenter::count(),
            'active_lpks' => TrainingCenter::where('status', 'verified')->count(),
            'total_programs' => Training::count(),
            'pending_verifications' => TrainingCenter::where('status', 'pending')->count(),
        ];
        return view('admin.training.dashboard', $data);
    }

    public function trainingUsers() {
        // Assuming 'training' role users or similar
        $users = User::where('role', 'training')->latest()->paginate(10);
        return view('admin.training.users', compact('users'));
    }

    public function manageTrainings() {
        $lpks = TrainingCenter::with('user')->latest()->paginate(10);
        return view('admin.training.list', compact('lpks'));
    }

    public function editTrainingCenter($id) {
        $lpk = TrainingCenter::findOrFail($id);
        return view('admin.training.edit', compact('lpk'));
    }

    public function updateTrainingCenter(Request $request, $id) {
        $lpk = TrainingCenter::findOrFail($id);
        
        $request->validate([
            'institution_name' => 'required|string|max:255',
            'accreditation' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'address' => 'required|string',
            'status' => 'required|in:active,verified,pending,rejected', // adjust status values based on DB
            'logo' => 'nullable|image|max:2048',
        ]);

        $data = $request->except(['logo', '_token', '_method']);

        if ($request->hasFile('logo')) {
            if ($lpk->logo && \Illuminate\Support\Facades\Storage::disk('public')->exists($lpk->logo)) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($lpk->logo);
            }
            $data['logo'] = $request->file('logo')->store('logos', 'public');
        }

        $lpk->update($data);

        return redirect()->route('admin.training.list')->with('success', 'Data LPK berhasil diperbarui.');
    }

    public function trainingVerification() {
        $lpks = TrainingCenter::with('user')->where('status', 'pending')->get();
        return view('admin.training.verification', compact('lpks'));
    }

    public function trainingCurriculum() {
        $trainings = Training::with('trainingCenter')->latest()->paginate(10);
        return view('admin.training.curriculum', compact('trainings'));
    }

    // New methods for Training Manager sub-roles
    public function trainingValuta() {
        return view('admin.training.valuta'); // Manager Valuta Asing
    }
    public function trainingAdmin() {
        return view('admin.training.admin'); // Manager Administrasi
    }
    public function trainingSosmed() {
        return view('admin.training.sosmed'); // Manager Sosmed
    }
    public function trainingDigitalMarketing() {
        return view('admin.training.digital-marketing'); // Manager Digital Marketing
    }
    public function trainingIT() {
        return view('admin.training.it'); // Manager IT
    }
    public function trainingLogistik() {
        return view('admin.training.logistik'); // Manager Logistik
    }
}
