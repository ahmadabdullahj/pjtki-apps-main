<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Job;
use App\Models\Training;
use App\Models\Agency;
use App\Models\Transaction;

class ManagementController extends Controller
{
    // Sales Management
    public function salesDashboard() { return view('admin.sales.dashboard'); }
    public function manageSalesUsers() { return view('admin.sales.users'); }
    public function salesVerification() { return view('admin.sales.verification'); }
    public function salesFee() { return view('admin.sales.fee'); }
    public function salesRequirements() { return view('admin.sales.requirements'); }
    public function salesPayout() { return view('admin.sales.payout'); }

    // Finance Management
    public function financeDashboard() { return view('admin.finance.dashboard'); }
    public function financeRevenue() { return view('admin.finance.revenue'); }
    public function financeProfit() { return view('admin.finance.profit'); }
    public function financeTransactions() { return view('admin.finance.transactions'); }
    public function financeCost() { return view('admin.finance.cost'); }
    public function financePayout() { return view('admin.finance.payout'); }

    // Agency Management
    public function agencyDashboard() { return view('admin.agency.dashboard'); }
    public function manageAgencies() { return view('admin.agency.list'); }
    public function agencyVerification() { return view('admin.agency.verification'); }
    public function agencyCountries() { return view('admin.agency.countries'); }
    public function agencyPricing() { return view('admin.agency.pricing'); }

    // Training Management
    public function trainingDashboard() { return view('admin.training.dashboard'); }
    public function manageTrainings() { return view('admin.training.list'); }
    public function trainingVerification() { return view('admin.training.verification'); }
    public function trainingCurriculum() { return view('admin.training.curriculum'); }
}
