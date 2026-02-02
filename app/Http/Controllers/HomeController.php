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
                return redirect()->route('admin.finance.dashboard');
            case 'agency': // Internal Agency Manager
                return redirect()->route('admin.agency.dashboard');
            case 'sales': // Internal Sales Manager
                return redirect()->route('admin.sales.dashboard');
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
        return view('applications.dashboard', compact('user'));
    }

    public function adminDashboard()
    {
        $user = Auth::user();
        // Pass total users count instead of just custom
        $totalUsersCount = \App\Models\User::count();
        return view('dashboard', compact('user', 'totalUsersCount'));
    }
}
