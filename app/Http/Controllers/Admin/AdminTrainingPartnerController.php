<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\TrainingCenter;
use App\Models\Participant;
use App\Models\Wallet;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

use App\Models\TrainingEnrollment;

class AdminTrainingPartnerController extends Controller
{
    public function index(Request $request)
    {
        // 1. Stats (Updated to use TrainingEnrollment)
        $stats = [
            'total_participants' => TrainingEnrollment::count(),
            'process_training' => TrainingEnrollment::whereIn('status', [TrainingEnrollment::STATUS_PROCESS, TrainingEnrollment::STATUS_TRAINING])->count(),
            'passed_training' => TrainingEnrollment::where('status', TrainingEnrollment::STATUS_PASSED)->count(),
            'pending' => TrainingEnrollment::where('status', TrainingEnrollment::STATUS_PENDING)->count(),
            'total_income' => TrainingEnrollment::where('payment_status', 'paid')
                ->join('trainings', 'training_enrollments.training_id', '=', 'trainings.id')
                ->sum('trainings.fee'),
            'total_profit' => TrainingCenter::sum('total_profit'),
            'total_withdrawn' => 0, // Placeholder
            'total_remaining' => 0, // Placeholder
        ];

        // Calculate withdrawn and remaining from Wallets if available
        $trainingUserIds = TrainingCenter::pluck('user_id');
        $wallets = Wallet::whereIn('user_id', $trainingUserIds)->get();
        $stats['total_remaining'] = $wallets->sum('balance');
        // Assuming total_income - total_remaining = withdrawn (simplified)
        // Or strictly use 0 if no withdrawal tracking yet
        
        // 2. Chart Data (Participants per Month for last year)
        $chartData = $this->getChartData();

        // 3. List of Training Partners
        $partners = TrainingCenter::with(['user', 'trainings', 'trainings.enrollments'])->latest()->get();

        return view('admin.training_partners.index', compact('stats', 'chartData', 'partners'));
    }

    private function getChartData()
    {
        $data = Participant::whereNotNull('training_center_id')
            ->select(
                DB::raw('count(id) as count'), 
                DB::raw("DATE_FORMAT(created_at, '%Y-%m') as month_year")
            )
            ->where('created_at', '>=', Carbon::now()->subYear())
            ->groupBy('month_year')
            ->orderBy('month_year')
            ->pluck('count', 'month_year')
            ->toArray();

        // Fill missing months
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
