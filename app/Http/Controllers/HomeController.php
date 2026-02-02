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
            case 'sales':
                return redirect()->route('admin.sales.dashboard');
            case 'finance':
                return redirect()->route('admin.finance.dashboard');
            case 'agency': // Internal Agency Manager
                return redirect()->route('admin.agency.dashboard');
            case 'training': // Internal Training Manager
                return redirect()->route('admin.training.dashboard');
            case 'admin':
                return view('dashboard', ['user' => $user]);
        }
        
        // Prepare data for other roles
        $data = ['user' => $user];

        if (in_array($user->role, ['agency_partner', 'training_partner'])) {
            if ($user->role == 'agency_partner' && $user->agency) {
                $data['agency'] = $user->agency;
                $data['jobs_count'] = $user->agency->jobs()->count();
            } elseif ($user->role == 'training_partner' && $user->trainingCenter) {
                $data['training_center'] = $user->trainingCenter;
                $data['trainings_count'] = $user->trainingCenter->trainings()->count();
            }
            return view('mitra.dashboard', $data);
        } elseif ($user->role == 'candidate') {
            $data['applications'] = \App\Models\JobApplication::where('candidate_id', $user->id)->get();
            $data['enrollments'] = \App\Models\TrainingEnrollment::where('candidate_id', $user->id)->get();
            
            // For candidates, use the auth.dashboard view
            return view('auth.dashboard', $data);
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
        return view('mitra.dashboard', compact('user'));
    }

    public function adminDashboard()
    {
        $user = Auth::user();
        return view('dashboard', compact('user')); // Reuse main dashboard for now, logic is handled inside view
    }
}
