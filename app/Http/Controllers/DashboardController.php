<?php

namespace App\Http\Controllers;

use App\Models\DashboardStat;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        if (!Auth::check()) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $user = Auth::user();

        // Redirect Manager Roles to their respective dashboards
        switch ($user->role) {
            case 'finance':
                return redirect()->route('admin.finance.index');
            case 'agency': // Internal Agency Manager
                return redirect()->route('admin.agency.dashboard');
            // case 'sales': // Internal Sales Manager - Disabled to allow access to Partner Dashboard
            //    return redirect()->route('admin.sales.dashboard');
            case 'training': // Internal Training Manager
                return redirect()->route('admin.training.dashboard');
            case 'admin':
                $customUsersCount = User::custom()->count();
                $totalUsersCount = User::count();
                return view('dashboard', [
                    'user' => $user, 
                    'customUsersCount' => $customUsersCount,
                    'totalUsersCount' => $totalUsersCount
                ]);
        }
        
        // Prepare data for other roles
        $data = ['user' => $user];

        if (in_array($user->role, ['agency_partner', 'training_partner', 'sales', 'sales_partner'])) {
            
            if ($user->role == 'agency_partner' && $user->agency) {
                $data['agency'] = $user->agency;
                $data['jobs_count'] = $user->agency->jobs()->count();
            
            } elseif ($user->role == 'training_partner' && $user->trainingCenter) {
                $data['training_center'] = $user->trainingCenter;
                $data['trainings_count'] = $user->trainingCenter->trainings()->count();
                $data['training_stats'] = DashboardStat::getTrainingStats($user);
            
            } elseif ($user->role === 'sales_partner' || $user->role === 'sales') {
                $data['sales_stats'] = DashboardStat::getSalesStats($user);
                
                if ($user->salesPartner && $user->salesPartner->code) {
                    $data['referral_code'] = $user->salesPartner->code;
                }
            }
            
            return view('applications.dashboard', $data);
        } elseif ($user->role == 'candidate') {
            return redirect()->route('candidate.dashboard');
        }
        
        // Default fall back
        return view('dashboard', $data);
    }
}
