<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\SalesPartner;
use App\Models\Participant;
use App\Models\Wallet;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AdminSalesPartnerController extends Controller
{
    public function index(Request $request)
    {
        // 1. Stats
        // Assuming 'referred_by' in Participant matches SalesPartner code or User ID.
        // For now, we'll count all participants who have a referrer.
        $participantsWithReferrer = Participant::whereNotNull('referred_by');

        $stats = [
            'total_participants' => (clone $participantsWithReferrer)->count(),
            'process_training' => (clone $participantsWithReferrer)->where('training_status', 'process')->count(),
            'flown' => (clone $participantsWithReferrer)->whereNotNull('flight_date')->count(),
            'total_partners' => SalesPartner::count(),
            'total_income' => SalesPartner::sum('total_earned'), // Or platform income from sales?
            'total_profit' => SalesPartner::sum('total_earned') * 0.2, // Dummy profit logic 20%
            'total_withdrawn' => 0,
            'total_remaining' => 0,
        ];

        // Wallet calculations
        $salesUserIds = SalesPartner::pluck('user_id');
        $wallets = Wallet::whereIn('user_id', $salesUserIds)->get();
        $stats['total_remaining'] = $wallets->sum('balance');

        // 2. Chart Data (Participants via Sales per Month)
        $chartData = $this->getChartData();

        // 3. List of Sales Partners
        $partners = SalesPartner::with('user')->latest()->get();

        return view('admin.sales_partners.index', compact('stats', 'chartData', 'partners'));
    }

    private function getChartData()
    {
        $data = Participant::whereNotNull('referred_by')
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
        for ($i = 11; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i)->format('Y-m');
            $labels[] = Carbon::now()->subMonths($i)->format('M Y');
            $values[] = $data[$month] ?? 0;
        }

        return ['labels' => $labels, 'values' => $values];
    }
}
