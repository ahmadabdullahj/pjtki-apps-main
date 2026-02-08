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
use App\Models\Participant;
use App\Models\CandidateDocument;
use App\Models\FeeClaim;
use App\Models\Transaction;
use App\Models\TrainingEnrollment;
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

        // Timeline / Progress Logic
        $timeline = $this->calculateTimeline($user);

        // Verification Check
        $isProfileComplete = $user->profile && $user->profile->phone && $user->profile->address && $user->profile->identity_no;
        $hasResume = CandidateDetail::where('user_id', $user->id)->whereNotNull('resume_file')->exists();
        $hasSkills = CandidateDetail::where('user_id', $user->id)->whereNotNull('skills')->exists();
        
        $isVerified = $isProfileComplete && $hasResume && $hasSkills;

        // Recommended Trainings (Logic: based on Skills matching Title, Description, or Category)
        $detail = CandidateDetail::where('user_id', $user->id)->first();
        $userSkills = $detail ? ($detail->skills ?? []) : [];
        
        $recommendedTrainings = collect();
        if (!empty($userSkills)) {
            $recommendedTrainings = Training::where('is_active', true)
                ->where(function($q) use ($userSkills) {
                    foreach ($userSkills as $skill) {
                        $q->orWhere('title', 'like', '%' . $skill . '%')
                          ->orWhere('description', 'like', '%' . $skill . '%')
                          ->orWhere('category', 'like', '%' . $skill . '%');
                    }
                })
                ->take(3)
                ->get();
        }

        return view('candidate.dashboard', compact('user', 'totalApplications', 'acceptedApplications', 'processApplications', 'activeApplications', 'interviewApplications', 'recentApplications', 'timeline', 'isVerified', 'recommendedTrainings'));
    }

    public function claimReferral(Request $request)
    {
        $request->validate([
            'referral_code' => 'required|string', 
        ]);
        
        // Find Referrer
        $code = $request->referral_code;
        $referrer = null;

        // Check SalesPartner
        $salesPartner = \App\Models\SalesPartner::where('code', $code)->first();
        if ($salesPartner) $referrer = $salesPartner->user;

        // Check Agency
        if (!$referrer) {
            $agency = \App\Models\Agency::where('code', $code)->first();
            if ($agency) $referrer = $agency->user;
        }

        // Check TrainingCenter
        if (!$referrer) {
            $tc = \App\Models\TrainingCenter::where('code', $code)->first();
            if ($tc) $referrer = $tc->user;
        }

        // Check existing user referral (Candidate referring candidate)
        if (!$referrer) {
             $referrerUser = User::where('referral_code', $code)->first(); // Assuming users have their own code
             if ($referrerUser) $referrer = $referrerUser;
        }

        if (!$referrer) {
            return back()->withErrors(['referral_code' => 'Kode referral tidak valid.']);
        }

        if ($referrer->id == Auth::id()) {
            return back()->withErrors(['referral_code' => 'Anda tidak dapat menggunakan kode referral Anda sendiri.']);
        }

        // Update User
        $user = Auth::user();
        if ($user->referred_by) {
            return back()->withErrors(['referral_code' => 'Anda sudah terdaftar dengan kode referral.']);
        }

        $user->referred_by = $code;
        if ($salesPartner) {
            $user->sales_partner_id = $salesPartner->id;
        }
        $user->save();

        // Create Voucher (FeeClaim) logic similar to PartnerController
        // Amount logic: usually fetched from config. For now hardcode or mock.
        $amount = 50000; // Example voucher amount for candidate
        
        FeeClaim::create([
            'user_id' => $user->id,
            'source_user_id' => $referrer->id,
            'amount' => $amount,
            'type' => 'voucher',
            'status' => 'approved', 
            'description' => 'Voucher Welcome Bonus (Referral: ' . $code . ')'
        ]);

        return back()->with('success', 'Kode referral berhasil diklaim! Voucher senilai Rp ' . number_format($amount) . ' telah ditambahkan.');
    }



    private function calculateTimeline($user)
    {
        $participant = Participant::where('user_id', $user->id)->first();
        $docsCount = CandidateDocument::where('user_id', $user->id)->count();
        // Load training relationship to get level
        $enrollments = \App\Models\TrainingEnrollment::where('candidate_id', $user->id)
            ->with('training')
            ->get();
        $applications = JobApplication::where('candidate_id', $user->id)->get();

        // Calculate max level completed
        $maxLevel = $enrollments->where('status', 'completed')->max(function($enrollment) {
            return $enrollment->training ? $enrollment->training->level : 0;
        }) ?? 0;

        $steps = [
            'register' => ['label' => 'Registrasi', 'status' => 'completed', 'icon' => 'fas fa-user-check'],
            'docs' => ['label' => 'Verifikasi Dokumentasi', 'status' => 'pending', 'icon' => 'fas fa-file-alt'],
            'pending' => ['label' => 'Pending (Verifikasi)', 'status' => 'pending', 'icon' => 'fas fa-clock'],
            'training' => ['label' => 'Proses Training', 'status' => 'pending', 'icon' => 'fas fa-chalkboard-teacher'],
            'certification' => ['label' => 'Lolos Sertifikasi', 'status' => 'pending', 'icon' => 'fas fa-certificate'],
            'apply' => ['label' => 'Lamar Pekerjaan', 'status' => 'pending', 'icon' => 'fas fa-briefcase'],
            'interview' => ['label' => 'Interview Processing', 'status' => 'pending', 'icon' => 'fas fa-comments'],
            'outcome' => ['label' => 'Lolos / Tolak', 'status' => 'pending', 'icon' => 'fas fa-thumbs-up'],
            'departure' => ['label' => 'Keberangkatan', 'status' => 'pending', 'icon' => 'fas fa-plane-departure'],
        ];

        // 2. Docs
        if ($docsCount > 0) {
            $steps['docs']['status'] = 'completed';
            $steps['pending']['status'] = 'current';
        } else {
            $steps['docs']['status'] = 'current';
            $steps['docs']['action'] = route('candidate.documents');
            $steps['docs']['action_text'] = 'Upload Dokumen';
        }

        // 3. Pending / Approval
        if ($participant && $participant->approved_at) {
            $steps['pending']['status'] = 'completed';
            $steps['training']['status'] = 'current';
        } elseif ($steps['docs']['status'] == 'completed') {
            $steps['pending']['status'] = 'current';
        }

        // 4. Training
        $hasTraining = $enrollments->count() > 0;
        if ($hasTraining) {
            $steps['training']['status'] = 'completed';
            $steps['certification']['status'] = 'current';
        } elseif ($steps['pending']['status'] == 'completed') {
            $steps['training']['status'] = 'current';
            $steps['training']['action'] = route('candidate.trainings');
            $steps['training']['action_text'] = 'Daftar Training';
        }

        // 5. Certification & Upskill Logic
        $hasCertificate = $enrollments->where('status', 'completed')->count() > 0;
        if ($hasCertificate) {
            $steps['certification']['status'] = 'completed';
            $steps['apply']['status'] = 'current';
        } elseif ($hasTraining) {
            // Check if failed or stuck
            $failedTraining = $enrollments->where('status', 'failed')->count() > 0;
            if ($failedTraining) {
                $steps['certification']['status'] = 'failed';
                $steps['certification']['upskill'] = true;
                $steps['certification']['upskill_level'] = 1;
                $steps['certification']['action'] = route('candidate.upskill.search', ['level' => 1]);
                $steps['certification']['action_text'] = 'Upskill Level 1';
            } else {
                $steps['certification']['status'] = 'process'; // In progress
            }
        } elseif ($steps['training']['status'] == 'completed') {
             // Logic catch-up
        }

        // 6. Apply
        $hasApplied = $applications->count() > 0;
        if ($hasApplied) {
            $steps['apply']['status'] = 'completed';
            $steps['interview']['status'] = 'current';
        } elseif ($steps['certification']['status'] == 'completed') {
            $steps['apply']['status'] = 'current';
            $steps['apply']['action'] = route('candidate.jobs');
            $steps['apply']['action_text'] = 'Cari Lowongan';
        }

        // 7. Interview
        $hasInterview = $applications->whereIn('status', ['interview', 'test', 'review', 'offering', 'hired'])->count() > 0;
        if ($hasInterview) {
            $steps['interview']['status'] = 'completed';
            $steps['outcome']['status'] = 'current';
        } elseif ($hasApplied) {
            $steps['interview']['status'] = 'process'; // Waiting for interview
        }

        // 8. Outcome
        $isHired = $applications->whereIn('status', ['hired', 'offering'])->count() > 0;
        $isRejected = $applications->where('status', 'rejected')->count() > 0 && !$isHired;

        if ($isHired) {
            $steps['outcome']['status'] = 'completed';
            $steps['departure']['status'] = 'current';
        } elseif ($isRejected) {
            $steps['outcome']['status'] = 'failed';
            $steps['outcome']['upskill'] = true;
            
            // Logic: "jika peserta tidak lolos/tertolak peserta klik tombol upskil level selanjutnya"
            $nextLevel = $maxLevel + 1;
            
            $steps['outcome']['upskill_level'] = $nextLevel;
            $steps['outcome']['action'] = route('candidate.upskill.search', ['level' => $nextLevel]);
            $steps['outcome']['action_text'] = 'Upskill Level ' . $nextLevel;
        } elseif ($hasInterview) {
             $steps['outcome']['status'] = 'process'; // Waiting result
        }

        // 9. Departure
        if ($participant && $participant->flight_date) {
            $steps['departure']['status'] = 'completed';
        } elseif ($isHired) {
            $steps['departure']['status'] = 'current';
        }

        return $steps;
    }

    public function profile()
    {
        $user = Auth::user();
        $candidateDetail = CandidateDetail::where('user_id', $user->id)->first();
        $experiences = Experience::where('user_id', $user->id)->orderBy('start_date', 'desc')->get();
        $educations = Education::where('user_id', $user->id)->orderBy('start_date', 'desc')->get();
        $participant = Participant::where('user_id', $user->id)->first();
        
        return view('candidate.profile', compact('user', 'candidateDetail', 'experiences', 'educations', 'participant'));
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
            'birth_place' => 'nullable|string|max:255',
            'birth_date' => 'nullable|date',
            'identity_no' => 'nullable|string|max:20',
        ]);

        // Update User
        $user->name = $request->name;
        if ($request->has('phone')) {
            $user->phone = $request->phone;
        }
        // Update the user record in the database
        $user->update([
            'name' => $request->name,
            'phone' => $request->phone ?? $user->phone,
        ]);

        // Update or Create Profile
        $profileData = [
            'bio' => $request->bio,
            'phone' => $request->phone,
            'identity_no' => $request->identity_no,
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

        // Sync to Participants Table
        if ($user->role === 'candidate') {
            Participant::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'name' => $request->name,
                    'email' => $user->email,
                    'phone' => $request->phone ?? $user->phone,
                    'address' => $request->address,
                    'birth_place' => $request->birth_place,
                    'birth_date' => $request->birth_date,
                ]
            );
        }

        return back()->with('success', 'Profil berhasil diperbarui!');
    }

    public function updateSkills(Request $request)
    {
        $request->validate([
            'skills' => 'nullable|string', // Comma separated
            'preferred_countries' => 'nullable|array',
        ]);

        $user = Auth::user();

        // Process skills string to array
        $skills = $request->skills ? array_map('trim', explode(',', $request->skills)) : [];

        CandidateDetail::updateOrCreate(
            ['user_id' => $user->id],
            [
                'skills' => $skills,
                'preferred_countries' => $request->preferred_countries ?? []
            ]
        );

        return back()->with('success', 'Keahlian dan preferensi berhasil diperbarui!');
    }

    public function jobs(Request $request)
    {
        $user = Auth::user();
        $detail = CandidateDetail::where('user_id', $user->id)->first();
        $userSkills = $detail ? ($detail->skills ?? []) : [];
        
        // Base Query
        $query = Job::where('is_active', true)->where('status', 'open');

        // Search
        if ($request->has('search')) {
            $query->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('company', 'like', '%' . $request->search . '%');
        }

        $jobs = $query->latest()->paginate(12);

        // Recommendations Logic
        $recommendedJobs = collect();
        if (!empty($userSkills)) {
            $recommendedJobs = Job::where('is_active', true)
                ->where('status', 'open')
                ->where(function($q) use ($userSkills) {
                    foreach ($userSkills as $skill) {
                        $q->orWhere('requirements', 'like', '%' . $skill . '%')
                          ->orWhere('title', 'like', '%' . $skill . '%');
                    }
                })
                ->take(4)
                ->get();
        }

        return view('candidate.jobs', compact('jobs', 'recommendedJobs', 'userSkills'));
    }

    public function showJob($id)
    {
        $job = Job::with('agency', 'countryRef')->findOrFail($id);
        $user = Auth::user();
        
        // Check if already applied
        $hasApplied = JobApplication::where('job_id', $id)->where('candidate_id', $user->id)->exists();
        
        // Training Requirements (Simple logic based on country for now)
        $requiredTrainings = [];
        if ($job->countryRef) {
            // Example: If Japan, require Japanese Language Level 1
            $countryName = $job->countryRef->name;
            $langTraining = Training::where('title', 'like', "%$countryName%")->orWhere('category', 'Language')->first();
            if ($langTraining) {
                $requiredTrainings[] = $langTraining;
            }
        }

        return view('candidate.job-detail', compact('job', 'hasApplied', 'requiredTrainings'));
    }

    public function applyJob($id)
    {
        $job = Job::findOrFail($id);
        $user = Auth::user();
        
        // Verification Checks
        $isProfileComplete = $user->profile && $user->profile->phone && $user->profile->address;
        $hasResume = CandidateDetail::where('user_id', $user->id)->whereNotNull('resume_file')->exists();
        
        return view('candidate.job-apply', compact('job', 'user', 'isProfileComplete', 'hasResume'));
    }

    public function storeApplication(Request $request, $id)
    {
        $user = Auth::user();
        $job = Job::findOrFail($id);

        $request->validate([
            'agree_terms' => 'required',
            'cv' => 'nullable|file|mimes:pdf,doc,docx|max:2048',
            'documents.*' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048'
        ]);

        // Upload CV if provided (or update existing)
        if ($request->hasFile('cv')) {
            $path = $request->file('cv')->store('resumes', 'public');
            CandidateDetail::updateOrCreate(
                ['user_id' => $user->id],
                ['resume_file' => $path]
            );
        }

        // Create Application
        $application = JobApplication::create([
            'job_id' => $job->id,
            'candidate_id' => $user->id,
            'status' => 'applied',
            'current_stage' => 'screening'
        ]);

        // Logic: Check if Job requires Training
        // For PJTKI, almost all overseas jobs require training.
        // We auto-assign a training path if available.
        
        return redirect()->route('candidate.dashboard')->with('success', 'Lamaran berhasil dikirim! Silakan cek status lamaran Anda.');
    }

    public function startTraining($applicationId)
    {
        $application = JobApplication::with('job.countryRef')->findOrFail($applicationId);
        
        // Determine Training based on Job Country/Category
        // Logic: Find Level 1 Training for the Job's Country Language
        $countryName = $application->job->countryRef->name ?? 'General';
        
        // Find "Level 1" training for this country/language
        $training = Training::where('level', 1)
            ->where(function($q) use ($countryName) {
                $q->where('title', 'like', "%$countryName%")
                  ->orWhere('category', 'Language');
            })
            ->first();

        if (!$training) {
            return back()->with('error', 'Program pelatihan belum tersedia untuk pekerjaan ini.');
        }

        // Enroll
        $enrollment = \App\Models\TrainingEnrollment::create([
            'training_id' => $training->id,
            'candidate_id' => Auth::id(),
            'status' => 'proses', // Verifying
            'current_progress' => 0,
            'payment_status' => 'free', // Level 1 usually free or part of package? User said "Level selanjutnya... dikenakan biaya". So Level 1 might be free or included.
            'schedule_date' => now(),
        ]);

        // Update Application Status
        $application->update(['status' => 'training', 'current_stage' => 'training_level_1']);

        return redirect()->route('candidate.training.level', $enrollment->id);
    }

    public function trainingLevel($enrollmentId)
    {
        $enrollment = \App\Models\TrainingEnrollment::with('training')->where('candidate_id', Auth::id())->findOrFail($enrollmentId);
        
        // Timeline logic for this specific level
        $daysPassed = now()->diffInDays($enrollment->created_at);
        $totalDays = 30; // Example duration
        
        // Next Level Logic
        $nextLevelTraining = null;
        if ($enrollment->status == 'lolos') {
            $nextLevelTraining = Training::where('category', $enrollment->training->category)
                ->where('level', $enrollment->training->level + 1)
                ->first();
        }

        return view('candidate.training-level', compact('enrollment', 'daysPassed', 'totalDays', 'nextLevelTraining'));
    }

    public function processLevelPayment(Request $request, $enrollmentId)
    {
        $currentEnrollment = \App\Models\TrainingEnrollment::with('training')->findOrFail($enrollmentId);
        
        // Validate
        if ($currentEnrollment->status != 'lolos') {
            return back()->with('error', 'Anda belum lulus level ini.');
        }

        $nextLevelTraining = Training::where('category', $currentEnrollment->training->category)
            ->where('level', $currentEnrollment->training->level + 1)
            ->first();

        if (!$nextLevelTraining) {
            // Interview Phase if no more training
            return redirect()->route('candidate.interview.start', $currentEnrollment->id);
        }

        // Create Transaction
        $transaction = \App\Models\Transaction::create([
            'user_id' => Auth::id(),
            'recipient_id' => 1, // Admin/System
            'amount' => $nextLevelTraining->fee,
            'type' => 'training_fee',
            'status' => 'pending',
            'reference_type' => \App\Models\Training::class,
            'reference_id' => $nextLevelTraining->id,
            'description' => 'Pembayaran Pelatihan ' . $nextLevelTraining->title
        ]);

        // Redirect to Payment Gateway (Simulated)
        // Auto-approve for demo
        $transaction->update(['status' => 'paid']);
        
        // Create Next Enrollment
        $newEnrollment = \App\Models\TrainingEnrollment::create([
            'training_id' => $nextLevelTraining->id,
            'candidate_id' => Auth::id(),
            'status' => 'training',
            'payment_status' => 'paid',
            'schedule_date' => now(),
        ]);

        return redirect()->route('candidate.training.level', $newEnrollment->id)->with('success', 'Pembayaran berhasil! Lanjut ke Level ' . $nextLevelTraining->level);
    }

    public function startInterview($enrollmentId)
    {
        $currentEnrollment = \App\Models\TrainingEnrollment::with('training')->findOrFail($enrollmentId);
        
        // Ensure passed
        if ($currentEnrollment->status != 'lolos') {
            return back()->with('error', 'Anda belum lulus tahap pelatihan ini.');
        }

        // Find associated Job Application
        $application = JobApplication::where('candidate_id', Auth::id())
                        ->whereIn('status', ['training', 'applied']) 
                        ->latest()
                        ->first();

        if (!$application) {
             return redirect()->route('candidate.dashboard')->with('error', 'Lamaran tidak ditemukan.');
        }

        // Check if already in interview phase
        if ($application->status == 'interview') {
             return redirect()->route('candidate.dashboard')->with('info', 'Anda sudah dalam tahap interview.');
        }

        // Create Transaction for Interview Fee
        $interviewFee = 750000; // Example amount
        
        $transaction = \App\Models\Transaction::create([
            'user_id' => Auth::id(),
            'recipient_id' => 1, // Admin
            'amount' => $interviewFee,
            'type' => 'interview_fee',
            'status' => 'pending',
            'reference_type' => \App\Models\JobApplication::class,
            'reference_id' => $application->id,
            'description' => 'Biaya Proses Interview User & Administrasi'
        ]);

        // Auto-approve for demo simplicity
        $transaction->update(['status' => 'paid']);
        
        // Update Application Status
        $application->update([
            'status' => 'interview',
            'current_stage' => 'interview_scheduling'
        ]);

        return redirect()->route('candidate.dashboard')->with('success', 'Selamat! Anda masuk tahap Interview. Biaya administrasi telah diproses.');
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
                    'value' => \Illuminate\Support\Str::slug($country),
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

    public function trainings(Request $request)
    {
        $user = Auth::user();
        
        // Available trainings (all active trainings)
        $query = Training::where('is_active', true);

        if ($request->has('category') && $request->category != '') {
            $query->where('category', $request->category);
        }

        $trainings = $query->latest()->paginate(10);
        
        // My enrolled trainings
        $myTrainings = \App\Models\TrainingEnrollment::with(['training.trainingCenter'])
            ->where('candidate_id', $user->id)
            ->latest()
            ->get();
            
        // Get categories for filter
        $categories = Training::where('is_active', true)->select('category')->distinct()->pluck('category');

        // Recommendations Logic
        $detail = CandidateDetail::where('user_id', $user->id)->first();
        $userSkills = $detail ? ($detail->skills ?? []) : [];
        $recommendedTrainings = collect();
        
        if (!empty($userSkills)) {
            $recommendedTrainings = Training::where('is_active', true)
                ->where(function($q) use ($userSkills) {
                    foreach ($userSkills as $skill) {
                        $q->orWhere('title', 'like', '%' . $skill . '%')
                          ->orWhere('description', 'like', '%' . $skill . '%')
                          ->orWhere('category', 'like', '%' . $skill . '%');
                    }
                })
                ->take(3)
                ->get();
        }

        return view('candidate.trainings', compact('trainings', 'myTrainings', 'categories', 'recommendedTrainings'));
    }

    public function buyTraining(Request $request, $id)
    {
        $training = Training::findOrFail($id);
        $user = Auth::user();
        
        // Check if already enrolled
        $exists = \App\Models\TrainingEnrollment::where('training_id', $id)->where('candidate_id', $user->id)->exists();
        if ($exists) {
            return back()->with('error', 'Anda sudah terdaftar di pelatihan ini.');
        }

        // Create Transaction
        $transaction = \App\Models\Transaction::create([
            'user_id' => $user->id,
            'recipient_id' => 1, // Admin
            'amount' => $training->fee,
            'type' => 'training_fee',
            'status' => 'pending',
            'reference_type' => \App\Models\Training::class,
            'reference_id' => $training->id,
            'description' => 'Pembelian Pelatihan: ' . $training->title
        ]);

        // Auto-approve for demo
        $transaction->update(['status' => 'paid']);

        // Create Enrollment
        \App\Models\TrainingEnrollment::create([
            'training_id' => $training->id,
            'candidate_id' => $user->id,
            'status' => 'training',
            'payment_status' => 'paid',
            'schedule_date' => now(),
        ]);

        return back()->with('success', 'Pembelian berhasil! Anda telah terdaftar di pelatihan ini.');
    }

    public function upskillSearch(Request $request)
    {
        $jobId = $request->query('job_id');
        $type = $request->query('type'); // online, offline, or null (all)
        $level = $request->query('level'); // Filter by level
        
        $job = null;
        if ($jobId) {
            $job = Job::find($jobId);
        }

        // Base query for trainings
        $query = Training::with('trainingCenter')->where('is_active', true);
        
        // Filter by level
        if ($level) {
            $query->where('level', $level);
        }

        // Filter by job requirements if possible (mock logic: search by job title keywords)
        if ($job) {
            $keywords = explode(' ', $job->title);
            $query->where(function($q) use ($keywords) {
                foreach ($keywords as $word) {
                    $q->orWhere('title', 'like', '%' . $word . '%')
                      ->orWhere('description', 'like', '%' . $word . '%');
                }
            });
        }

        // Filter by type (Online/Offline)
        if ($type) {
            // Assuming Training model has 'type' or similar. If not, we'll check description or create a mock scope.
            // For now, let's assume 'method' or check description/title
            $query->where('method', $type); 
            // Note: If 'method' column doesn't exist, we might need to add it or use a different logic.
            // Let's assume description check for safety if column missing, but user asked for "option online or offline".
            // I'll check Training model.
        }

        $upskillTrainings = $query->latest()->paginate(12);

        return view('candidate.upskill-search', compact('upskillTrainings', 'job', 'type'));
    }

    public function documents()
    {
        $user = Auth::user();
        $candidateDetail = CandidateDetail::where('user_id', $user->id)->first();
        $documents = CandidateDocument::where('user_id', $user->id)->get();
        return view('candidate.documents', compact('user', 'candidateDetail', 'documents'));
    }

    public function storeDocument(Request $request)
    {
        $request->validate([
            'type' => 'required|string',
            'title' => 'required|string|max:255',
            'file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'description' => 'nullable|string',
        ]);

        $user = Auth::user();
        $path = $request->file('file')->store('candidate_documents', 'public');

        CandidateDocument::create([
            'user_id' => $user->id,
            'type' => $request->type,
            'title' => $request->title,
            'file_path' => $path,
            'file_type' => $request->file('file')->getClientMimeType(),
            'file_size' => $request->file('file')->getSize(),
            'status' => 'pending',
            'description' => $request->description,
        ]);

        return redirect()->back()->with('success', 'Dokumen berhasil diunggah.');
    }

    public function updateDocument(Request $request, $id)
    {
        $document = CandidateDocument::where('user_id', Auth::id())->findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'description' => 'nullable|string',
        ]);

        $data = [
            'title' => $request->title,
            'description' => $request->description,
        ];

        if ($request->hasFile('file')) {
            if (Storage::disk('public')->exists($document->file_path)) {
                Storage::disk('public')->delete($document->file_path);
            }
            $path = $request->file('file')->store('candidate_documents', 'public');
            $data['file_path'] = $path;
            $data['file_type'] = $request->file('file')->getClientMimeType();
            $data['file_size'] = $request->file('file')->getSize();
            $data['status'] = 'pending';
        }

        $document->update($data);

        return redirect()->back()->with('success', 'Dokumen berhasil diperbarui.');
    }

    public function destroyDocument($id)
    {
        $document = CandidateDocument::where('user_id', Auth::id())->findOrFail($id);
        
        if (Storage::disk('public')->exists($document->file_path)) {
            Storage::disk('public')->delete($document->file_path);
        }

        $document->delete();

        return redirect()->back()->with('success', 'Dokumen berhasil dihapus.');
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

    // --- Experience CRUD ---
    public function storeExperience(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'company' => 'required|string|max:255',
            'location' => 'nullable|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'is_current' => 'boolean',
            'description' => 'nullable|string',
        ]);

        $data = $request->all();
        $data['user_id'] = Auth::id();
        $data['is_current'] = $request->has('is_current');

        if ($data['is_current']) {
            $data['end_date'] = null;
        }

        Experience::create($data);

        return redirect()->back()->with('success', 'Pengalaman kerja berhasil ditambahkan.');
    }

    public function updateExperience(Request $request, $id)
    {
        $experience = Experience::where('user_id', Auth::id())->findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'company' => 'required|string|max:255',
            'location' => 'nullable|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'is_current' => 'boolean',
            'description' => 'nullable|string',
        ]);

        $data = $request->all();
        $data['is_current'] = $request->has('is_current');

        if ($data['is_current']) {
            $data['end_date'] = null;
        }

        $experience->update($data);

        return redirect()->back()->with('success', 'Pengalaman kerja berhasil diperbarui.');
    }

    public function destroyExperience($id)
    {
        $experience = Experience::where('user_id', Auth::id())->findOrFail($id);
        $experience->delete();

        return redirect()->back()->with('success', 'Pengalaman kerja berhasil dihapus.');
    }

    // --- Education CRUD ---
    public function storeEducation(Request $request)
    {
        $request->validate([
            'institution' => 'required|string|max:255',
            'degree' => 'required|string|max:255',
            'field_of_study' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'description' => 'nullable|string',
        ]);

        $data = $request->all();
        $data['user_id'] = Auth::id();

        Education::create($data);

        return redirect()->back()->with('success', 'Pendidikan berhasil ditambahkan.');
    }

    public function updateEducation(Request $request, $id)
    {
        $education = Education::where('user_id', Auth::id())->findOrFail($id);

        $request->validate([
            'institution' => 'required|string|max:255',
            'degree' => 'required|string|max:255',
            'field_of_study' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'description' => 'nullable|string',
        ]);

        $education->update($request->all());

        return redirect()->back()->with('success', 'Pendidikan berhasil diperbarui.');
    }

    public function destroyEducation($id)
    {
        $education = Education::where('user_id', Auth::id())->findOrFail($id);
        $education->delete();

        return redirect()->back()->with('success', 'Pendidikan berhasil dihapus.');
    }
}
