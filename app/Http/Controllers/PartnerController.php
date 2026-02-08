<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Training;
use App\Models\TrainingCenter;
use App\Models\TrainingEnrollment;
use App\Models\User;
use App\Models\DashboardStat;
use Illuminate\Support\Facades\Auth;

use App\Models\FeeClaim;
use App\Models\Participant;

class PartnerController extends Controller
{
    // --- FEE CLAIM SYSTEM ---

    public function claimReferral(Request $request) {
        $request->validate([
            'referral_code' => 'required|string', 
        ]);
        
        // Find Referrer
        $code = $request->referral_code;
        $referrer = null;

        // Check SalesPartner
        $salesPartner = \App\Models\SalesPartner::where('code', $code)->first();
        if ($salesPartner) $referrer = $salesPartner->user;

        // Check Agency
        if (!$referrer) {
            $agency = \App\Models\Agency::where('code', $code)->first();
            if ($agency) $referrer = $agency->user;
        }

        // Check TrainingCenter
        if (!$referrer) {
            $tc = \App\Models\TrainingCenter::where('code', $code)->first();
            if ($tc) $referrer = $tc->user;
        }

        if (!$referrer) {
            return back()->withErrors(['referral_code' => 'Kode referral tidak valid.']);
        }

        if ($referrer->id == Auth::id()) {
            return back()->withErrors(['referral_code' => 'Anda tidak dapat menggunakan kode referral Anda sendiri.']);
        }

        // Update User
        $user = Auth::user();
        if ($user->referred_by) {
            return back()->withErrors(['referral_code' => 'Anda sudah terdaftar dengan kode referral.']);
        }

        $user->referred_by = $code;
        $user->sales_partner_id = ($salesPartner) ? $salesPartner->id : null; // Link if it's a sales partner
        $user->save();

        // --- VOUCHER GENERATION LOGIC ---
        // Determine Fee/Voucher Amount
        $amount = 0;
        
        // 1. Check for Specific Config (Owner -> User)
        $specificConfig = \Illuminate\Support\Facades\DB::table('partner_fee_configs')
            ->where('owner_id', $referrer->id)
            ->where('target_user_id', $user->id)
            ->first();

        if ($specificConfig) {
            $amount = $specificConfig->amount;
        } else {
            // 2. Check for Role Config (Owner -> Role)
            $roleConfig = \Illuminate\Support\Facades\DB::table('partner_fee_configs')
                ->where('owner_id', $referrer->id)
                ->where('target_role', $user->role)
                ->whereNull('target_user_id')
                ->first();
            
            if ($roleConfig) {
                $amount = $roleConfig->amount;
            } else {
                // 3. Fallback to System Default (Finance Manager Setting)
                $defaultReward = \App\Models\SystemSetting::where('group', 'finance_fee')
                    ->where('key', 'referral_claim_reward')
                    ->value('value');
                $amount = $defaultReward ?? 100000; // Default 100k if not set
            }
        }

        // Validate Max Limit (Finance Manager Constraint)
        $maxFee = \App\Models\SystemSetting::where('group', 'finance_fee')
            ->where('key', 'max_referral_fee')
            ->value('value');
        $maxFee = $maxFee ?? 1000000; // Default max 1jt

        if ($amount > $maxFee) {
            $amount = $maxFee;
        }

        // Create Voucher (FeeClaim)
        if ($amount > 0) {
            FeeClaim::create([
                'user_id' => $user->id,
                'source_user_id' => $referrer->id,
                'amount' => $amount,
                'type' => 'voucher',
                'status' => 'approved', // Auto-approve vouchers for now
                'description' => 'Voucher Reward Klaim Referral: ' . $code
            ]);
        }

        return back()->with('success', 'Kode referral berhasil diklaim! Voucher senilai Rp ' . number_format($amount) . ' telah ditambahkan.');
    }

    public function salesFinance() {
        $user = Auth::user();
        $sales_stats = DashboardStat::getSalesStats($user);

        // Get Fee Claims
        $claims = FeeClaim::where('user_id', $user->id)->latest()->paginate(10);

        // Get Potential Claims (Users referred by this user who are NOT in fee_claims)
        $code = null;
        if ($user->salesPartner) $code = $user->salesPartner->code;
        
        $potential_claims = collect([]);
        if ($code) {
             $potential_claims = User::where('referred_by', $code)
                ->whereDoesntHave('feeClaimsTargeted', function($q) use ($user) {
                    $q->where('user_id', $user->id); // Claimed by me
                })
                ->get();
        }

        return view('applications.sales.finance', compact('sales_stats', 'claims', 'potential_claims'));
    }

    public function claimFee(Request $request) {
        $request->validate([
            'source_user_id' => 'required|exists:users,id',
            'type' => 'required|string'
        ]);

        $user = Auth::user();
        $sourceUser = User::findOrFail($request->source_user_id);

        // Verify ownership
        $myCode = null;
        if ($user->role == 'sales_partner' && $user->salesPartner) $myCode = $user->salesPartner->code;
        elseif ($user->role == 'agency_partner' && $user->agency) $myCode = $user->agency->code;
        elseif ($user->role == 'training_partner' && $user->trainingCenter) $myCode = $user->trainingCenter->code;

        if (!$myCode || $sourceUser->referred_by !== $myCode) {
            return back()->with('error', 'Validasi gagal. User ini tidak menggunakan kode referral Anda.');
        }

        // Check duplicate
        $exists = FeeClaim::where('user_id', $user->id)
            ->where('source_user_id', $sourceUser->id)
            ->where('type', $request->type)
            ->exists();

        if ($exists) {
            return back()->with('error', 'Fee untuk user ini sudah diklaim.');
        }

        // Create Claim
        FeeClaim::create([
            'user_id' => $user->id,
            'source_user_id' => $sourceUser->id,
            'amount' => 100000, // Default fee amount, can be dynamic
            'type' => $request->type,
            'status' => 'pending',
            'description' => 'Fee pendaftaran user: ' . $sourceUser->name
        ]);

        return back()->with('success', 'Klaim fee berhasil diajukan! Menunggu persetujuan admin.');
    }

    // --- SALES PARTNER ---
    public function salesCandidates() { 
        $user = Auth::user();
        
        // If Sales Partner, show only their recruits
        if ($user->role == 'sales_partner' && $user->salesPartner) {
            $salesPartnerId = $user->salesPartner->id;
            $code = $user->salesPartner->code;

            $query = \App\Models\Participant::query();
            if ($salesPartnerId || $code) {
                $query->where(function($q) use ($salesPartnerId, $code) {
                    if ($salesPartnerId) {
                        $q->where('sales_partner_id', $salesPartnerId);
                    }
                    if ($code) {
                        $q->orWhere('referred_by', $code);
                    }
                });
            } else {
                $query->whereRaw('0 = 1');
            }

            $candidates = $query->where('status', \App\Models\Participant::STATUS_VERIFICATION) // 'verifikasi' status (Peserta Masuk)
                ->with('user.profile', 'user.candidateDetail')
                ->latest()
                ->paginate(10);
        } else {
            // Internal Sales / Admin: Show all candidates not enrolled? 
            // Or show all 'verifikasi' status participants
            $candidates = \App\Models\Participant::where('status', \App\Models\Participant::STATUS_VERIFICATION)
                ->with('user.profile', 'user.candidateDetail')
                ->latest()
                ->paginate(10);
        }

        $sales_stats = DashboardStat::getSalesStats($user);
        return view('applications.sales.candidates.index', compact('candidates', 'sales_stats')); 
    }
    public function salesTraining() { 
        $user = Auth::user();
        
        $enrollments = collect([]);
        if ($user->role == 'sales_partner' && $user->salesPartner) {
            $salesPartnerId = $user->salesPartner->id;
            $code = $user->salesPartner->code;

            $enrollments = \App\Models\TrainingEnrollment::whereHas('candidate.participant', function($q) use ($salesPartnerId, $code) {
                if ($salesPartnerId) {
                    $q->where('sales_partner_id', $salesPartnerId);
                }
                if ($code) {
                    $q->orWhere('referred_by', $code);
                }
            })
            ->with(['candidate.profile', 'candidate.candidateDetail', 'training.trainingCenter'])
            ->latest()
            ->paginate(10);
        } else {
             // For internal sales/admin, maybe show all?
             $enrollments = \App\Models\TrainingEnrollment::with(['candidate.profile', 'candidate.candidateDetail', 'training.trainingCenter'])
                ->latest()
                ->paginate(10);
        }
        
        $sales_stats = DashboardStat::getSalesStats($user);
        return view('applications.sales.candidates.training', compact('enrollments', 'sales_stats')); 
    }
    public function salesFlown() { 
        $user = Auth::user();
        
        if ($user->role == 'sales_partner' && $user->salesPartner) {
            $salesPartnerId = $user->salesPartner->id;
            $code = $user->salesPartner->code;

            $query = \App\Models\Participant::query();
            if ($salesPartnerId || $code) {
                $query->where(function($q) use ($salesPartnerId, $code) {
                    if ($salesPartnerId) {
                        $q->where('sales_partner_id', $salesPartnerId);
                    }
                    if ($code) {
                        $q->orWhere('referred_by', $code);
                    }
                });
            } else {
                $query->whereRaw('0 = 1');
            }

            $candidates = $query->where('status', \App\Models\Participant::STATUS_FLOWN)
                ->with('user.profile', 'user.candidateDetail')
                ->latest()
                ->paginate(10);
        } else {
            $candidates = \App\Models\Participant::where('status', \App\Models\Participant::STATUS_FLOWN)
                ->with('user.profile', 'user.candidateDetail')
                ->latest()
                ->paginate(10);
        }

        $sales_stats = DashboardStat::getSalesStats($user);
        return view('applications.sales.candidates.flown', compact('candidates', 'sales_stats')); 
    }
    public function salesVouchers() { 
        $user = Auth::user();
        $code = $user->salesPartner ? $user->salesPartner->code : null;
        $salesPartnerId = $user->salesPartner ? $user->salesPartner->id : null;
        
        // 1. Vouchers Owned by Me (Earned)
        $myVouchers = FeeClaim::where('user_id', $user->id)
            ->where('type', 'voucher')
            ->latest()
            ->get();

        // 2. Vouchers/Fees Generated by My Referral Code (Optional View)
        // Get participants using this code or ID
        $participants = [];
        if ($user->salesPartner) {
            $query = \App\Models\Participant::query();
            if ($salesPartnerId || $code) {
                $query->where(function($q) use ($salesPartnerId, $code) {
                    if ($salesPartnerId) {
                        $q->where('sales_partner_id', $salesPartnerId);
                    }
                    if ($code) {
                        $q->orWhere('referred_by', $code);
                    }
                });
            } else {
                $query->whereRaw('0 = 1');
            }

            $participants = $query->with('user')
                ->latest()
                ->paginate(10);
        }

        return view('applications.sales.vouchers', compact('code', 'participants', 'myVouchers')); 
    }
    public function salesPromotions() { 
        $user = Auth::user();
        $sales_stats = DashboardStat::getSalesStats($user);
        return view('applications.sales.promotions', compact('sales_stats')); 
    }
    public function salesReports() { 
        $user = Auth::user();
        $sales_stats = DashboardStat::getSalesStats($user);
        
        $query = \App\Models\Participant::query();
        
        if ($user->role == 'sales_partner' && $user->salesPartner) {
            $salesPartnerId = $user->salesPartner->id;
            $code = $user->salesPartner->code;
            
            $query->where(function($q) use ($salesPartnerId, $code) {
                if ($salesPartnerId) {
                    $q->where('sales_partner_id', $salesPartnerId);
                }
                if ($code) {
                    $q->orWhere('referred_by', $code);
                }
            });
        } else {
            // For internal sales/admin testing, maybe show all or nothing
            // $query->whereRaw('1 = 0'); 
        }

        $total_participants = (clone $query)->count();
        
        $status_stats = [
            'verifikasi' => (clone $query)->where('status', \App\Models\Participant::STATUS_VERIFICATION)->count(),
            'training' => (clone $query)->where('status', \App\Models\Participant::STATUS_TRAINING)->count(),
            'flown' => (clone $query)->where('status', \App\Models\Participant::STATUS_FLOWN)->count(),
            'pending' => (clone $query)->where('status', \App\Models\Participant::STATUS_PENDING)->count(),
        ];
        
        // Calculate Potential Revenue (Simplified: 150k per flown candidate for example, or based on specific logic)
        // Adjust this logic based on actual business rules. 
        // For now, let's assume 'flown' candidates generate a commission.
        $revenue = (clone $query)->where('status', \App\Models\Participant::STATUS_FLOWN)->count() * 1500000; // Example: 1.5jt per flown

        // Tracking: Recent updates
        $recent_participants = (clone $query)->with(['user', 'trainingEnrollments.training'])
            ->latest('updated_at')
            ->limit(20)
            ->get();

        return view('applications.sales.reports', compact('sales_stats', 'total_participants', 'status_stats', 'recent_participants', 'revenue')); 
    }

    
    public function salesPartners() {
        $user = Auth::user();
        $sales_stats = DashboardStat::getSalesStats($user);
        
        $partners = collect([]);
        
        if ($user->role == 'sales_partner' && $user->salesPartner) {
            $salesPartnerId = $user->salesPartner->id;
            $code = $user->salesPartner->code;
            
            // Get Partners (Agency, Training, Sales) referred by this sales partner
            $partners = User::where(function($q) use ($salesPartnerId, $code) {
                 if ($salesPartnerId) {
                     $q->where('sales_partner_id', $salesPartnerId);
                 }
                 if ($code) {
                     $q->orWhere('referred_by', $code);
                 }
            })
            ->whereIn('role', ['agency_partner', 'training_partner', 'sales_partner'])
            ->with(['salesPartner', 'agency', 'trainingCenter']) // Eager load profiles
            ->latest()
            ->paginate(10);
        }

        return view('applications.sales.partners.index', compact('sales_stats', 'partners'));
    }

    public function salesDocuments() { 
        $user = Auth::user();
        $sales_stats = DashboardStat::getSalesStats($user);
        return view('applications.sales.documents', compact('sales_stats')); 
    }

    // --- AGENCY PARTNER ---
    public function agencyCandidates() { 
        $user = Auth::user();
        $agency = $user->agency;
        $stats = DashboardStat::getAgencyStats($user);

        if ($agency) {
            // Get participants associated with this agency via agency_id
            $candidates = \App\Models\Participant::where('agency_id', $agency->id)
                ->whereIn('status', ['register', 'verifikasi', 'proses'])
                ->with('user.profile', 'user.candidateDetail')
                ->latest()
                ->paginate(10);
        } else {
            $candidates = \App\Models\Participant::whereRaw('1 = 0')->paginate(10);
        }

        return view('applications.agency.candidates.index', compact('candidates', 'stats')); 
    }
    
    public function agencyTraining() { 
        $user = Auth::user();
        $agency = $user->agency;
        $stats = DashboardStat::getAgencyStats($user);
        
        if ($agency) {
             $candidates = \App\Models\Participant::where('agency_id', $agency->id)
                ->where('status', 'training')
                ->with('user.profile', 'user.candidateDetail')
                ->latest()
                ->paginate(10);
        } else {
             $candidates = \App\Models\Participant::whereRaw('1 = 0')->paginate(10);
        }
        return view('applications.agency.candidates.training', compact('candidates', 'stats')); 
    }

    public function agencyFlown() { 
        $user = Auth::user();
        $agency = $user->agency;
        $stats = DashboardStat::getAgencyStats($user);

        if ($agency) {
             $candidates = \App\Models\Participant::where('agency_id', $agency->id)
                ->whereIn('status', ['flown', 'berangkat', 'terbang'])
                ->with('user.profile', 'user.candidateDetail')
                ->latest()
                ->paginate(10);
        } else {
             $candidates = \App\Models\Participant::whereRaw('1 = 0')->paginate(10);
        }
        return view('applications.agency.candidates.flown', compact('candidates', 'stats')); 
    }

    public function agencyVouchers() { 
        $user = Auth::user();
        $stats = DashboardStat::getAgencyStats($user);

        // 1. Vouchers Owned by Me (Earned)
        $myVouchers = FeeClaim::where('user_id', $user->id)
            ->where('type', 'voucher')
            ->latest()
            ->get();
            
        return view('applications.agency.vouchers', compact('stats', 'myVouchers')); 
    }
    public function agencyPromotions() { 
        $user = Auth::user();
        $stats = DashboardStat::getAgencyStats($user);
        return view('applications.agency.promotions', compact('stats')); 
    }
    
    public function agencyReports(Request $request) {
        $user = Auth::user();
        $agency = $user->agency;
        if (!$agency) abort(403);

        $query = \App\Models\Participant::where('agency_id', $agency->id);

        // Filter by Status
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        // Filter by Date Range (Registered At)
        if ($request->has('start_date') && $request->start_date != '') {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->has('end_date') && $request->end_date != '') {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        $participants = $query->latest()->get();
        $stats = DashboardStat::getAgencyStats($user);

        return view('applications.agency.reports', compact('participants', 'stats'));
    }
    
    public function agencyFinance(Request $request) { 
        $user = Auth::user();
        $agency = $user->agency;
        $stats = DashboardStat::getAgencyStats($user);
        
        if (!$agency) abort(403);

        $startDate = $request->start_date ?? now()->startOfMonth()->format('Y-m-d');
        $endDate = $request->end_date ?? now()->endOfMonth()->format('Y-m-d');

        $query = \Illuminate\Support\Facades\DB::table('agency_transactions')
            ->where('agency_id', $agency->id)
            ->whereBetween('transaction_date', [$startDate, $endDate]);

        $income = (clone $query)->where('type', 'income')->sum('amount');
        $profit = (clone $query)->where('type', 'profit')->sum('amount');
        $withdrawal = (clone $query)->where('type', 'withdrawal')->sum('amount');
        
        // Total Balance (All time)
        $totalIncome = \Illuminate\Support\Facades\DB::table('agency_transactions')
            ->where('agency_id', $agency->id)
            ->where('type', 'income')
            ->sum('amount');
        $totalWithdrawal = \Illuminate\Support\Facades\DB::table('agency_transactions')
            ->where('agency_id', $agency->id)
            ->where('type', 'withdrawal')
            ->sum('amount');
        $balance = $totalIncome - $totalWithdrawal;

        // Graph Data (Daily within range)
        $graphData = (clone $query)
            ->selectRaw('DATE(transaction_date) as date, SUM(amount) as total, type')
            ->groupBy('date', 'type')
            ->orderBy('date')
            ->get();
            
        return view('applications.agency.finance', compact('stats', 'income', 'profit', 'withdrawal', 'balance', 'startDate', 'endDate', 'graphData')); 
    }
    
    public function agencyDocuments() { 
        $user = Auth::user();
        $stats = DashboardStat::getAgencyStats($user);
        return view('applications.agency.documents', compact('stats')); 
    }

    // --- New Agency Features ---

    // 1. Fees Management
    public function agencyFees() {
        $user = Auth::user();
        $agency = $user->agency;
        if (!$agency) abort(403);

        $fees = \Illuminate\Support\Facades\DB::table('agency_fees')
            ->join('countries', 'agency_fees.country_id', '=', 'countries.id')
            ->where('agency_fees.agency_id', $agency->id)
            ->select('agency_fees.*', 'countries.name as country_name')
            ->orderBy('agency_fees.country_id')
            ->orderBy('agency_fees.type')
            ->paginate(10);
            
        $countries = \App\Models\Country::all();
        $stats = DashboardStat::getAgencyStats($user);
        
        return view('applications.agency.fees.index', compact('fees', 'countries', 'stats'));
    }

    public function agencyFeesStore(Request $request) {
        $request->validate([
            'country_id' => 'required|exists:countries,id',
            'fee' => 'required|numeric|min:0',
            'type' => 'nullable|string|in:flight,placement,processing,other',
        ]);
        
        $user = Auth::user();
        $agency = $user->agency;
        
        \Illuminate\Support\Facades\DB::table('agency_fees')->insert([
            'agency_id' => $agency->id,
            'country_id' => $request->country_id,
            'fee' => $request->fee,
            'type' => $request->type ?? 'flight',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        
        return back()->with('success', 'Fee berhasil ditambahkan.');
    }

    public function agencyFeesDestroy($id) {
        $user = Auth::user();
        $agency = $user->agency;
        
        \Illuminate\Support\Facades\DB::table('agency_fees')
            ->where('id', $id)
            ->where('agency_id', $agency->id)
            ->delete();
            
        return back()->with('success', 'Fee berhasil dihapus.');
    }

    // --- SALES PARTNER FEE MANAGEMENT ---
    public function salesFeeConfig() {
        $user = Auth::user();
        $sales_stats = DashboardStat::getSalesStats($user);
        
        // Get referred partners (downlines)
        $downlines = \App\Models\User::where('referred_by', $user->id)
            ->leftJoin('partner_fee_configs', function($join) use ($user) {
                $join->on('users.id', '=', 'partner_fee_configs.target_user_id')
                     ->where('partner_fee_configs.owner_id', '=', $user->id);
            })
            ->select('users.*', 'partner_fee_configs.amount as custom_fee')
            ->paginate(10);
            
        // Get generic role-based configs
        $roleConfigs = \Illuminate\Support\Facades\DB::table('partner_fee_configs')
            ->where('owner_id', $user->id)
            ->whereNull('target_user_id')
            ->pluck('amount', 'target_role');

        return view('applications.sales.fees.config', compact('sales_stats', 'downlines', 'roleConfigs'));
    }

    public function salesFeeConfigStore(Request $request) {
        $user = Auth::user();
        
        // 1. Handle Role Defaults
        if ($request->has('role_fees')) {
            foreach ($request->role_fees as $role => $amount) {
                if ($amount !== null) {
                    \Illuminate\Support\Facades\DB::table('partner_fee_configs')->updateOrInsert(
                        [
                            'owner_id' => $user->id,
                            'target_role' => $role,
                            'target_user_id' => null,
                        ],
                        [
                            'amount' => $amount,
                            'fee_type' => 'referral_bonus',
                            'updated_at' => now(),
                        ]
                    );
                }
            }
        }
        
        // 2. Handle Specific User Overrides
        if ($request->has('user_fees')) {
            foreach ($request->user_fees as $userId => $amount) {
                if ($amount !== null) {
                    \Illuminate\Support\Facades\DB::table('partner_fee_configs')->updateOrInsert(
                        [
                            'owner_id' => $user->id,
                            'target_user_id' => $userId,
                        ],
                        [
                            'amount' => $amount,
                            'fee_type' => 'referral_bonus',
                            'updated_at' => now(),
                        ]
                    );
                }
            }
        }
        
        return back()->with('success', 'Konfigurasi Fee berhasil disimpan.');
    }

    // 2. Flight Countries
    public function agencyCountries() {
        $user = Auth::user();
        $stats = DashboardStat::getAgencyStats($user);
        // Show all available countries
        $countries = \App\Models\Country::paginate(10);
        return view('applications.agency.countries.index', compact('countries', 'stats'));
    }

    // 3. Jobs & Skills Management
    public function agencyJobs() {
        $user = Auth::user();
        $agency = $user->agency;
        if (!$agency) abort(403);

        $jobs = \App\Models\Job::where('agency_id', $agency->id)
            ->with('countryRef')
            ->latest()
            ->paginate(10);
            
        $stats = DashboardStat::getAgencyStats($user);
        return view('applications.agency.jobs.index', compact('jobs', 'stats'));
    }

    public function agencyJobsCreate() {
        $countries = \App\Models\Country::all();
        $user = Auth::user();
        $stats = DashboardStat::getAgencyStats($user);
        return view('applications.agency.jobs.create', compact('countries', 'stats'));
    }

    public function agencyJobsStore(Request $request) {
        $request->validate([
            'title' => 'required|string',
            'country_id' => 'required|exists:countries,id',
            'salary' => 'required|numeric',
            'description' => 'required|string',
            'skills' => 'nullable|string', // Comma separated or array
        ]);

        $user = Auth::user();
        $agency = $user->agency;

        $job = new \App\Models\Job($request->all());
        $job->agency_id = $agency->id;
        $job->country = \App\Models\Country::find($request->country_id)->name; // Backward compat
        $job->contract_type = $request->contract_type ?? 'Full Time';
        $job->requirements = $request->requirements ?? '-';
        $job->deadline = $request->deadline ?? now()->addMonths(1);
        $job->save();

        // Save skills
        if ($request->skills) {
            $skills = explode(',', $request->skills);
            foreach ($skills as $skill) {
                \Illuminate\Support\Facades\DB::table('job_skills')->insert([
                    'job_id' => $job->id,
                    'name' => trim($skill),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        return redirect()->route('agency.jobs.index')->with('success', 'Pekerjaan berhasil dibuat.');
    }

    // 4. Candidate Management (Actions)
    public function agencyCandidateUpdateStatus(Request $request, $id) {
        $request->validate([
            'status' => 'required|in:register,verifikasi,proses,training,pending,flown,berangkat,terbang,rejected',
        ]);

        $user = Auth::user();
        $agency = $user->agency;
        
        $participant = \App\Models\Participant::where('agency_id', $agency->id)->findOrFail($id);
        $participant->status = $request->status;
        $participant->save();

        return back()->with('success', 'Status kandidat berhasil diperbarui.');
    }

    public function agencyCandidateScheduleInterview(Request $request, $id) {
        $request->validate([
            'interview_date' => 'required|date',
            'interview_time' => 'required',
            'interview_location' => 'required|string',
            'notes' => 'nullable|string',
        ]);

        $user = Auth::user();
        $agency = $user->agency;
        
        $participant = \App\Models\Participant::where('agency_id', $agency->id)->findOrFail($id);
        
        // Update interview details in participants table
        $participant->interview_date = $request->interview_date . ' ' . $request->interview_time;
        $participant->interview_location = $request->interview_location;
        $participant->interview_notes = $request->notes;
        
        // Also update status to 'proses' if not already
        if ($participant->status == 'register' || $participant->status == 'verifikasi') {
            $participant->status = 'proses';
        }
        
        $participant->save();

        return back()->with('success', 'Jadwal interview berhasil disimpan.');
    }

    // --- TRAINING PARTNER ---
    public function trainingCandidates() { 
        $user = Auth::user();
        $trainingCenter = $user->trainingCenter;
        
        if ($trainingCenter) {
             $candidates = TrainingEnrollment::with(['candidate.profile', 'candidate.candidateDetail', 'training'])
                ->whereHas('training', function($q) use ($trainingCenter) {
                    $q->where('training_center_id', $trainingCenter->id);
                })
                ->latest()
                ->paginate(10);
        } else {
             $candidates = TrainingEnrollment::whereRaw('1 = 0')->paginate(10);
        }

        return view('applications.training.candidates.index', compact('candidates', 'trainingCenter')); 
    }

    public function updateCandidateEnrollment(Request $request, $id) {
        try {
            $enrollment = TrainingEnrollment::findOrFail($id);
            
            // Authorization
            $user = Auth::user();
            $trainingCenter = $user->trainingCenter;
            
            // Check if the training belongs to this center
            if (!$trainingCenter || $enrollment->training->training_center_id !== $trainingCenter->id) {
                abort(403);
            }

            $request->validate([
                'status' => 'required|in:daftar_pelatihan,proses,training,lolos,tidak_lolos,pending,active,completed,dropped',
                'current_progress' => 'nullable|integer|min:0|max:100',
                'payment_status' => 'nullable|in:paid,pending,unpaid,partial',
                'schedule_date' => 'nullable|date',
                'interview_date' => 'nullable|date',
                'interview_location' => 'nullable|string|max:255',
                'interview_result' => 'nullable|string|max:255',
            ]);

            $data = [
                'status' => $request->status,
                'current_progress' => $request->current_progress ?? $enrollment->current_progress,
                'payment_status' => $request->payment_status ?? $enrollment->payment_status,
            ];

            if ($request->has('schedule_date')) {
                $data['schedule_date'] = $request->schedule_date;
            }
            if ($request->has('interview_date')) {
                $data['interview_date'] = $request->interview_date;
            }
            if ($request->has('interview_location')) {
                $data['interview_location'] = $request->interview_location;
            }
            if ($request->has('interview_result')) {
                $data['interview_result'] = $request->interview_result;
            }

            $enrollment->update($data);

            return redirect()->back()->with('success', 'Data peserta berhasil diperbarui.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal memperbarui data: ' . $e->getMessage());
        }
    }

    public function destroyCandidateEnrollment($id) {
        try {
            $enrollment = TrainingEnrollment::findOrFail($id);
            
            // Authorization
            $user = Auth::user();
            $trainingCenter = $user->trainingCenter;
            
            if (!$trainingCenter || $enrollment->training->training_center_id !== $trainingCenter->id) {
                abort(403);
            }

            $enrollment->delete();

            return redirect()->back()->with('success', 'Peserta berhasil dihapus dari pelatihan.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }

    public function trainingTraining() {
        $user = Auth::user();
        $trainingCenter = $user->trainingCenter;
        
        $enrollments = collect([]);
        if ($trainingCenter) {
            $enrollments = TrainingEnrollment::with(['candidate.profile', 'candidate.candidateDetail', 'training'])
                ->whereHas('training', function($q) use ($trainingCenter) {
                    $q->where('training_center_id', $trainingCenter->id);
                })
                ->where('status', 'active')
                ->latest()
                ->paginate(9); // Grid view 3x3
        }
        
        return view('applications.training.candidates.training', compact('enrollments', 'trainingCenter'));
    }
    public function trainingFlown() { 
        $user = Auth::user();
        $trainingCenter = $user->trainingCenter;
        return view('applications.training.candidates.flown', compact('trainingCenter')); 
    }
    public function trainingVouchers() { 
        $user = Auth::user();
        $trainingCenter = $user->trainingCenter;
        return view('applications.training.vouchers', compact('trainingCenter')); 
    }
    public function trainingPromotions() { 
        $user = Auth::user();
        $trainingCenter = $user->trainingCenter;
        return view('applications.training.promotions', compact('trainingCenter')); 
    }
    public function trainingReports() { 
        $user = Auth::user();
        $trainingCenter = $user->trainingCenter;
        
        $stats = [
            'total' => 0,
            'active' => 0,
            'passed' => 0,
            'failed' => 0,
            'pending' => 0,
            'revenue' => 0,
        ];
        
        $recent_enrollments = collect([]);
        
        if ($trainingCenter) {
            $baseQuery = TrainingEnrollment::whereHas('training', function($q) use ($trainingCenter) {
                $q->where('training_center_id', $trainingCenter->id);
            });
            
            $stats['total'] = (clone $baseQuery)->count();
            $stats['active'] = (clone $baseQuery)->whereIn('status', ['process', 'training', 'active'])->count();
            $stats['passed'] = (clone $baseQuery)->whereIn('status', ['lolos', 'completed'])->count();
            $stats['failed'] = (clone $baseQuery)->whereIn('status', ['tidak_lolos', 'dropped'])->count();
            $stats['pending'] = (clone $baseQuery)->whereIn('status', ['daftar_pelatihan', 'pending'])->count();
            
            // Revenue calculation: Sum of training fees for paid enrollments
            $stats['revenue'] = (clone $baseQuery)->where('payment_status', 'paid')
                ->with('training')
                ->get()
                ->sum(function($enrollment) {
                    return $enrollment->training->fee;
                });
                
            $recent_enrollments = TrainingEnrollment::with(['candidate.profile', 'training'])
                ->whereHas('training', function($q) use ($trainingCenter) {
                    $q->where('training_center_id', $trainingCenter->id);
                })
                ->latest('updated_at') // Sort by latest update for tracking
                ->limit(20)
                ->get();
        }
        
        return view('applications.training.reports', compact('stats', 'recent_enrollments', 'trainingCenter')); 
    }
    public function trainingFinance() { 
        $user = Auth::user();
        $trainingCenter = $user->trainingCenter;
        return view('applications.training.finance', compact('trainingCenter')); 
    }

    public function trainingDocuments() {
        $user = Auth::user();
        $trainingCenter = $user->trainingCenter;
        return view('applications.training.documents', compact('trainingCenter'));
    }

    // --- Training Programs Management ---
    public function trainingPrograms() {
        try {
            $user = Auth::user();
            if (!$user) {
                return redirect()->route('login');
            }
            
            $trainingCenter = $user->trainingCenter;
            
            $trainings = $trainingCenter ? $trainingCenter->trainings()->latest()->paginate(10) : Training::whereRaw('1 = 0')->paginate(10);
            
            return view('applications.training.programs.index', compact('trainings', 'trainingCenter'));
        } catch (\Exception $e) {
            return redirect()->route('dashboard')->with('error', 'Terjadi kesalahan saat memuat data program pelatihan: ' . $e->getMessage());
        }
    }

    public function trainingProgramCreate() {
        try {
            $user = Auth::user();
            $trainingCenter = $user->trainingCenter;
            return view('applications.training.programs.create', compact('trainingCenter'));
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function trainingProgramStore(Request $request) {
        try {
            $request->validate([
                'title' => 'required|string|max:255',
                'category' => 'required|string|max:255',
                'description' => 'required|string',
                'duration' => 'required|string',
                'fee' => 'required|numeric|min:0',
                'start_date' => 'required|date',
                'instructor' => 'required|string|max:255',
                'level' => 'required|integer|min:1|max:5',
                'method' => 'required|in:online,offline',
                'syllabus' => 'nullable|string',
                'link' => 'nullable|url',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
                'quota' => 'required|integer|min:0',
            ]);

            $user = Auth::user();
            $trainingCenter = $user->trainingCenter;

            if (!$trainingCenter) {
                 $trainingCenter = TrainingCenter::create([
                    'user_id' => $user->id,
                    'institution_name' => $user->name . ' Training Center',
                    'status' => 'active',
                 ]);
            }

            $training = new Training($request->all());
            $training->training_center_id = $trainingCenter->id;
            
            if ($request->hasFile('image')) {
                $training->image = $request->file('image')->store('trainings', 'public');
            }

            $training->save();

            return redirect()->route('training.programs')->with('success', 'Program pelatihan berhasil ditambahkan.');
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Error in trainingProgramStore: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Gagal menyimpan program: ' . $e->getMessage());
        }
    }

    public function trainingProgramEdit($id) {
        try {
            $training = Training::findOrFail($id);
            
            // Ensure the training belongs to the logged-in user's training center
            $user = Auth::user();
            $trainingCenter = $user->trainingCenter;
            
            if (!$trainingCenter || $training->training_center_id !== $trainingCenter->id) {
                abort(403);
            }
            
            return view('applications.training.programs.edit', compact('training', 'trainingCenter'));
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Error in trainingProgramEdit: ' . $e->getMessage());
            return redirect()->route('training.programs')->with('error', 'Gagal memuat program: ' . $e->getMessage());
        }
    }

    public function trainingProgramUpdate(Request $request, $id) {
        try {
            $training = Training::findOrFail($id);

            // Ensure authorization
            $user = Auth::user();
            $trainingCenter = $user->trainingCenter;
            if (!$trainingCenter || $training->training_center_id !== $trainingCenter->id) {
                abort(403);
            }

            $request->validate([
                'title' => 'required|string|max:255',
                'category' => 'required|string|max:255',
                'description' => 'required|string',
                'duration' => 'required|string',
                'fee' => 'required|numeric|min:0',
                'start_date' => 'required|date',
                'instructor' => 'required|string|max:255',
                'level' => 'required|integer|min:1|max:5',
                'method' => 'required|in:online,offline',
                'syllabus' => 'nullable|string',
                'link' => 'nullable|url',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
                'quota' => 'required|integer|min:0',
            ]);

            $data = $request->except(['image', '_token', '_method']);

            if ($request->hasFile('image')) {
                // Delete old image if exists
                if ($training->image && \Illuminate\Support\Facades\Storage::disk('public')->exists($training->image)) {
                    \Illuminate\Support\Facades\Storage::disk('public')->delete($training->image);
                }
                $data['image'] = $request->file('image')->store('trainings', 'public');
            }

            $training->update($data);

            return redirect()->route('training.programs')->with('success', 'Program pelatihan berhasil diperbarui.');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Gagal memperbarui program: ' . $e->getMessage());
        }
    }
}
