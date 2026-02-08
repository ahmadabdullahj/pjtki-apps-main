<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\SuccessStory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
    {
        try {
            $articles = Article::when(Schema::hasColumn('articles', 'is_published'), 
                function($query) {
                    return $query->where('is_published', true);
                })
                ->orderBy('created_at', 'desc')
                ->take(5)
                ->get();
        } catch (\Exception $e) {
            $articles = collect([]);
        }

        try {
            $successStories = SuccessStory::where('is_featured', true)
                ->orderBy('order')
                ->take(2)
                ->get();
        } catch (\Exception $e) {
            $successStories = collect([]);
        }

        return view('pages.home', compact('articles', 'successStories'));
    }

    public function dashboard()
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
                $customUsersCount = \App\Models\User::custom()->count();
                return view('dashboard', ['user' => $user, 'customUsersCount' => $customUsersCount]);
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
                
                // Calculate Enrollment Stats
                $trainingCenterId = $user->trainingCenter->id;
                $enrollments = \App\Models\TrainingEnrollment::whereHas('training', function($q) use ($trainingCenterId) {
                    $q->where('training_center_id', $trainingCenterId);
                });
                
                $data['training_stats'] = [
                    'total' => (clone $enrollments)->count(),
                    'active' => (clone $enrollments)->where('status', 'active')->count(),
                    'completed' => (clone $enrollments)->where('status', 'completed')->count(),
                    'pending' => (clone $enrollments)->where('status', 'pending')->count(),
                ];
            } elseif ($user->role === 'sales_partner' || $user->role === 'sales') {

                $query = \App\Models\Participant::query();
                $salesPartner = null;
                $code = null;

                if ($user->role === 'sales_partner' && $user->salesPartner) {
                    $salesPartner = $user->salesPartner;
                    $code = $salesPartner->code ?? null;
                    $salesPartnerId = $salesPartner->id ?? null;

                    if ($salesPartnerId || $code) {
                        $query->where(function($q) use ($salesPartnerId, $code) {
                            if ($salesPartnerId) {
                                $q->where('sales_partner_id', $salesPartnerId);
                            }
                            if ($code) {
                                $q->orWhere('referred_by', $code);
                            }
                        });
                    }
                }

                $data['sales_stats'] = [
                    'participants' => (clone $query)->count(),
                    'verifikasi' => (clone $query)->where('status', \App\Models\Participant::STATUS_VERIFICATION)->count(),
                    'training' => (clone $query)->where('status', \App\Models\Participant::STATUS_TRAINING)->count(),
                    'flown' => (clone $query)->where('status', \App\Models\Participant::STATUS_FLOWN)->count(),
                    'commission' => $salesPartner->total_earned ?? 0,
                ];

                if ($code) {
                    $data['referral_code'] = $code;
                }
            }
            return view('applications.dashboard', $data);
        } elseif ($user->role == 'candidate') {
            return redirect()->route('candidate.dashboard');
        }
        
        // Default fall back
        return view('dashboard', $data);
    }

    public function successStories()
    {
        try {
            $successStories = SuccessStory::where('is_featured', true)
                ->orderBy('order')
                ->get();
        } catch (\Exception $e) {
            $successStories = collect([]);
        }
            
        return view('success-stories.index', compact('successStories'));
    }

    public function mitraDashboard()
    {
        $user = Auth::user();
        $data = ['user' => $user];

        if ($user->role == 'training_partner' && $user->trainingCenter) {
            $data['training_center'] = $user->trainingCenter;
            $data['trainings_count'] = $user->trainingCenter->trainings()->count();
            
            // Calculate Enrollment Stats
            $trainingCenterId = $user->trainingCenter->id;
            $enrollments = \App\Models\TrainingEnrollment::whereHas('training', function($q) use ($trainingCenterId) {
                $q->where('training_center_id', $trainingCenterId);
            });
            
            $data['training_stats'] = [
                'total' => (clone $enrollments)->count(),
                'active' => (clone $enrollments)->whereIn('status', [\App\Models\TrainingEnrollment::STATUS_PROCESS, \App\Models\TrainingEnrollment::STATUS_TRAINING])->count(),
                'passed' => (clone $enrollments)->where('status', \App\Models\TrainingEnrollment::STATUS_PASSED)->count(),
                'pending' => (clone $enrollments)->where('status', \App\Models\TrainingEnrollment::STATUS_PENDING)->count(),
            ];
        } elseif (($user->role == 'sales' || $user->role == 'sales_partner') && $user->salesPartner) {
             if ($user->salesPartner->code) {
                $data['referral_code'] = $user->salesPartner->code;
            }
            $data['sales_stats'] = \App\Models\DashboardStat::getSalesStats($user);
        }

        return view('applications.dashboard', $data);
    }

    public function adminDashboard()
    {
        $user = Auth::user();
        // Pass total users count instead of just custom
        $totalUsersCount = \App\Models\User::count();
        return view('dashboard', compact('user', 'totalUsersCount'));
    }
}
