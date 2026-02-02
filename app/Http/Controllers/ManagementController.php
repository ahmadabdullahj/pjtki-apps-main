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

class ManagementController extends Controller
{
    // --- SALES MANAGEMENT ---
    public function salesDashboard() {
        $data = [
            'total_sales_users' => User::where('role', 'sales')->count(),
            'pending_verifications' => User::where('role', 'sales')->where('status', 'pending')->count(),
            'total_commission_paid' => SalesCommission::where('status', 'paid')->sum('amount'),
            'pending_payouts' => Payout::where('status', 'pending')->count(),
        ];
        return view('admin.sales.dashboard', $data);
    }

    public function manageSalesUsers() {
        $users = User::where('role', 'sales')->latest()->paginate(10);
        return view('admin.sales.users', compact('users'));
    }

    public function salesVerification() {
        $users = User::where('role', 'sales')->where('status', 'pending')->get();
        return view('admin.sales.verification', compact('users'));
    }
    
    // New: Banned Sales User
    public function salesBanned() {
        $users = User::where('role', 'sales')->where('status', 'banned')->get();
        return view('admin.sales.banned', compact('users'));
    }

    public function salesFee() {
        $commissions = SalesCommission::with('user')->latest()->paginate(15);
        return view('admin.sales.fee', compact('commissions'));
    }

    public function salesRequirements() {
        // Mocking requirements settings
        $requirements = SystemSetting::where('group', 'sales_requirements')->get();
        return view('admin.sales.requirements', compact('requirements'));
    }
    
    // New: Custom Payout
    public function salesCustomPayout() {
        return view('admin.sales.custom-payout');
    }

    public function salesPayout() {
        $payouts = Payout::with('user')->whereHas('user', function($q) {
            $q->where('role', 'sales');
        })->latest()->paginate(10);
        return view('admin.sales.payout', compact('payouts'));
    }

    // --- FINANCE MANAGEMENT ---
    public function financeDashboard() {
        $data = [
            'total_revenue' => Transaction::where('type', 'income')->sum('amount'),
            'total_profit' => Transaction::where('type', 'profit')->sum('amount'), // Assuming 'profit' type exists or calc logic
            'total_cost' => Transaction::where('type', 'expense')->sum('amount'),
            'recent_transactions' => Transaction::latest()->take(5)->get(),
        ];
        return view('admin.finance.dashboard', $data);
    }

    public function financeRevenue() {
        $revenues = Transaction::where('type', 'income')->latest()->paginate(20);
        return view('admin.finance.revenue', compact('revenues'));
    }

    public function financeProfit() {
        // Simplified profit logic
        $profits = Transaction::where('type', 'profit')->latest()->paginate(20);
        return view('admin.finance.profit', compact('profits'));
    }

    public function financeTransactions() {
        $transactions = Transaction::latest()->paginate(20);
        return view('admin.finance.transactions', compact('transactions'));
    }

    public function financeCost() {
        $costs = Transaction::where('type', 'expense')->latest()->paginate(20);
        return view('admin.finance.cost', compact('costs'));
    }
    
    public function financeTax() {
        // Tax logic
        return view('admin.finance.tax');
    }
    
    public function financeCustomCost() {
        // Custom cost logic
        return view('admin.finance.custom-cost');
    }
    
    public function financeCustomFee() {
        // Custom fee logic
        return view('admin.finance.custom-fee');
    }

    public function financePayout() {
        $payouts = Payout::with('user')->latest()->paginate(15);
        return view('admin.finance.payout', compact('payouts'));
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
        $agencies = Agency::with('user')->latest()->paginate(10);
        return view('admin.agency.list', compact('agencies'));
    }

    public function agencyVerification() {
        $agencies = Agency::with('user')->where('status', 'pending')->get();
        return view('admin.agency.verification', compact('agencies'));
    }
    
    // New: Custom Verification
    public function agencyCustomVerification() {
        return view('admin.agency.custom-verification');
    }
    
    // New: Custom Banned
    public function agencyBanned() {
        $agencies = Agency::with('user')->where('status', 'rejected')->get();
        return view('admin.agency.banned', compact('agencies'));
    }

    public function agencyCountries() {
        // Assuming Country model exists and is relevant
        $countries = \App\Models\Country::all();
        return view('admin.agency.countries', compact('countries'));
    }

    public function agencyPricing() {
        // Pricing settings
        $pricing = SystemSetting::where('group', 'agency_pricing')->get();
        return view('admin.agency.pricing', compact('pricing'));
    }
    
    // New: Custom Requirements
    public function agencyRequirements() {
        return view('admin.agency.requirements');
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

    public function manageTrainings() {
        $lpks = TrainingCenter::with('user')->latest()->paginate(10);
        return view('admin.training.list', compact('lpks'));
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
