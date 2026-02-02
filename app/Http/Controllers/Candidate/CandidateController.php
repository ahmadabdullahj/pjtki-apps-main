<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Job;
use App\Models\JobApplication;
use App\Models\Training;
use App\Models\Experience;
use App\Models\Education;
use App\Models\CandidateDetail;
use App\Models\User;
use App\Models\Profile;
use Illuminate\Support\Facades\Storage;

class CandidateController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        
        // Summary stats
        $totalApplications = JobApplication::where('candidate_id', $user->id)->count();
        $acceptedApplications = JobApplication::where('candidate_id', $user->id)->where('status', 'accepted')->count();
        $processApplications = JobApplication::where('candidate_id', $user->id)->whereIn('status', ['pending', 'interview', 'review', 'applied'])->count();
        $activeApplications = JobApplication::where('candidate_id', $user->id)->where('status', 'applied')->count();
        $interviewApplications = JobApplication::where('candidate_id', $user->id)->where('status', 'interview')->count();
        
        // Recent applications (limit 5)
        $recentApplications = JobApplication::with('job.company')->where('candidate_id', $user->id)->latest()->take(5)->get();

        return view('candidate.dashboard', compact('user', 'totalApplications', 'acceptedApplications', 'processApplications', 'activeApplications', 'interviewApplications', 'recentApplications'));
    }

    public function profile()
    {
        $user = Auth::user();
        $candidateDetail = CandidateDetail::where('user_id', $user->id)->first();
        $experiences = Experience::where('user_id', $user->id)->orderBy('start_date', 'desc')->get();
        $educations = Education::where('user_id', $user->id)->orderBy('start_date', 'desc')->get();
        
        return view('candidate.profile', compact('user', 'candidateDetail', 'experiences', 'educations'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        
        $request->validate([
            'name' => 'required|string|max:255',
            'avatar' => 'nullable|image|max:2048',
            'bio' => 'nullable|string',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
        ]);

        // Update User
        $user->name = $request->name;
        if ($request->has('phone')) {
            $user->phone = $request->phone;
        }
        $user->save();

        // Update or Create Profile
        $profileData = [
            'bio' => $request->bio,
            'phone' => $request->phone,
            'address' => $request->address,
        ];

        // Handle Avatar Upload
        if ($request->hasFile('avatar')) {
            // Delete old avatar if exists
            if ($user->profile && $user->profile->avatar) {
                if (Storage::disk('public')->exists($user->profile->avatar)) {
                    Storage::disk('public')->delete($user->profile->avatar);
                }
            }
            
            $path = $request->file('avatar')->store('avatars', 'public');
            $profileData['avatar'] = $path;
        }

        Profile::updateOrCreate(
            ['user_id' => $user->id],
            $profileData
        );

        return redirect()->back()->with('success', 'Profil berhasil diperbarui.');
    }

    public function jobs()
    {
        $jobs = Job::where('is_active', true)->latest()->paginate(10);
        return view('candidate.jobs', compact('jobs'));
    }

    public function independentJobs()
    {
        // Get jobs that are 'independent' (assuming contract_type or similar)
        // Using 'independent' contract_type or based on business logic
        $jobListings = Job::where('is_active', true)
            // ->where('contract_type', 'independent') // Uncomment if you have this type
            ->latest()
            ->paginate(10);
            
        // Get distinct countries from active jobs
        $countries = Job::where('is_active', true)
            ->select('country')
            ->distinct()
            ->orderBy('country')
            ->pluck('country')
            ->map(function($country) {
                return [
                    'value' => Str::slug($country),
                    'label' => $country
                ];
            })->values()->toArray();

        $filterOptions = [
            'countries' => count($countries) > 0 ? $countries : [
                ['value' => 'japan', 'label' => 'Jepang'],
                ['value' => 'singapore', 'label' => 'Singapura'],
                ['value' => 'korea', 'label' => 'Korea Selatan'],
                ['value' => 'australia', 'label' => 'Australia'],
                ['value' => 'malaysia', 'label' => 'Malaysia'],
                ['value' => 'taiwan', 'label' => 'Taiwan'],
                ['value' => 'other', 'label' => 'Lainnya']
            ],
            'industries' => [
                ['value' => 'it', 'label' => 'IT & Software'],
                ['value' => 'manufacturing', 'label' => 'Manufaktur'],
                ['value' => 'healthcare', 'label' => 'Kesehatan'],
                ['value' => 'hospitality', 'label' => 'Perhotelan'],
                ['value' => 'engineering', 'label' => 'Teknik'],
                ['value' => 'education', 'label' => 'Pendidikan'],
                ['value' => 'other', 'label' => 'Lainnya']
            ],
            'jobStatus' => [
                ['value' => 'on-site', 'label' => 'On-site'],
                ['value' => 'remote', 'label' => 'Remote'],
                ['value' => 'talent-pool', 'label' => 'Talent Pool']
            ]
        ];

        return view('pages.job.independent-job.index', compact('jobListings', 'filterOptions'));
    }

    public function trainings()
    {
        $user = Auth::user();
        
        // Available trainings (all active trainings)
        $trainings = Training::where('is_active', true)->latest()->paginate(10);
        
        // My enrolled trainings
        $myTrainings = \App\Models\TrainingEnrollment::with(['training.trainingCenter'])
            ->where('candidate_id', $user->id)
            ->latest()
            ->get();
            
        return view('candidate.trainings', compact('trainings', 'myTrainings'));
    }

    public function documents()
    {
        $user = Auth::user();
        $candidateDetail = CandidateDetail::where('user_id', $user->id)->first();
        return view('candidate.documents', compact('user', 'candidateDetail'));
    }

    public function applications(Request $request)
    {
        $user = Auth::user();
        $status = $request->query('status');
        
        $query = JobApplication::with('job.agency')->where('candidate_id', $user->id);
        
        if ($status && $status !== 'all') {
            $query->where('status', $status);
        }
        
        $applications = $query->latest()->paginate(10);
        
        // Counts for sidebar
        $counts = [
            'all' => JobApplication::where('candidate_id', $user->id)->count(),
            'applied' => JobApplication::where('candidate_id', $user->id)->where('status', 'applied')->count(),
            'review' => JobApplication::where('candidate_id', $user->id)->whereIn('status', ['review', 'contacted'])->count(),
            'interview' => JobApplication::where('candidate_id', $user->id)->where('status', 'interview')->count(),
            'test' => JobApplication::where('candidate_id', $user->id)->where('status', 'test')->count(),
            'offering' => JobApplication::where('candidate_id', $user->id)->where('status', 'offering')->count(),
            'hired' => JobApplication::where('candidate_id', $user->id)->where('status', 'hired')->count(),
            'rejected' => JobApplication::where('candidate_id', $user->id)->where('status', 'rejected')->count(),
        ];

        return view('candidate.applications', compact('applications', 'counts', 'status'));
    }
}
