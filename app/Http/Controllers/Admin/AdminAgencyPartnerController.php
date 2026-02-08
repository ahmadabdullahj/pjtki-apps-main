<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Agency;
use App\Models\Participant;
use App\Models\Wallet; // Assuming Wallet exists based on SalesPartner controller
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AdminAgencyPartnerController extends Controller
{
    public function index(Request $request)
    {
        // 1. Stats
        // Agency participants are those with agency_id set
        $participants = Participant::whereNotNull('agency_id');

        $stats = [
            'total_participants' => (clone $participants)->count(),
            // 'process_flight' => Peserta proses terbang (assuming status process and flight_date set)
            'process_flight' => (clone $participants)->where('status', 'process')->whereNotNull('flight_date')->count(),
            // 'process_admin' => Peserta proses administrasi (assuming status process and no flight_date yet)
            'process_admin' => (clone $participants)->where('status', 'process')->whereNull('flight_date')->count(),
            // 'pending' => Peserta pending
            'pending' => (clone $participants)->where('status', 'pending')->count(),
            
            // Financials
            'total_income' => (clone $participants)->sum('paid_amount'), // Total uang masuk from participants
            'total_profit' => Agency::sum('total_profit'), // Total profit from Agencies
            'total_withdrawn' => 0, // Placeholder, need Payout model or Wallet logic
            'total_remaining' => 0, // Placeholder
        ];

        // Wallet calculations if applicable (similar to SalesPartner)
        // Assuming agencies have user_id and wallets are linked to user_id
        $agencyUserIds = Agency::pluck('user_id');
        // Check if Wallet model exists and use it
        if (class_exists('App\Models\Wallet')) {
             $wallets = \App\Models\Wallet::whereIn('user_id', $agencyUserIds)->get();
             $stats['total_remaining'] = $wallets->sum('balance');
             // For withdrawn, we might need to sum Payouts
             if (class_exists('App\Models\Payout')) {
                 $stats['total_withdrawn'] = \App\Models\Payout::whereIn('user_id', $agencyUserIds)->where('status', 'paid')->sum('amount');
             }
        }

        // 2. Chart Data (1, 3, 6, 12 Months)
        // Default to 12 months for the view, can be filtered via AJAX if needed, or just send 12 months and let JS handle slicing
        $chartData = $this->getChartData();

        // 3. Dropdown Details (List of Agencies)
        $partners = Agency::with(['user', 'jobs'])->latest()->get();

        return view('admin.agency_partners.index', compact('stats', 'chartData', 'partners'));
    }

    private function getChartData()
    {
        // Get participant counts per month for the last 12 months
        $data = Participant::whereNotNull('agency_id')
            ->select(
                DB::raw('count(id) as count'), 
                DB::raw("DATE_FORMAT(created_at, '%Y-%m') as month_year")
            )
            ->where('created_at', '>=', Carbon::now()->subYear())
            ->groupBy('month_year')
            ->orderBy('month_year')
            ->pluck('count', 'month_year')
            ->toArray();

        $labels = [];
        $values = [];
        
        // Generate last 12 months labels
        for ($i = 11; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i)->format('Y-m');
            $labels[] = Carbon::now()->subMonths($i)->format('M Y');
            $values[] = $data[$month] ?? 0;
        }

        return ['labels' => $labels, 'values' => $values];
    }
}
