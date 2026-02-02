<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Training;
use App\Models\TrainingCenter;
use App\Models\TrainingEnrollment;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class PartnerController extends Controller
{
    // --- SALES PARTNER ---
    public function salesCandidates() { 
        // Get candidates who are NOT enrolled in any training
        $enrolledCandidateIds = TrainingEnrollment::pluck('candidate_id')->toArray();
        
        $candidates = User::where('role', 'candidate')
            ->whereNotIn('id', $enrolledCandidateIds)
            ->with(['candidateDetail', 'profile'])
            ->latest()
            ->paginate(10);

        return view('applications.sales.candidates.index', compact('candidates')); 
    }
    public function salesTraining() { 
        $enrollments = TrainingEnrollment::with(['candidate.profile', 'candidate.candidateDetail', 'training.trainingCenter'])
            ->where('status', 'active')
            ->latest()
            ->paginate(10);
        return view('applications.sales.candidates.training', compact('enrollments')); 
    }
    public function salesFlown() { return view('applications.sales.candidates.flown'); }
    public function salesVouchers() { return view('applications.sales.vouchers'); }
    public function salesPromotions() { return view('applications.sales.promotions'); }
    public function salesReports() { return view('applications.sales.reports'); }
    public function salesFinance() { return view('applications.sales.finance'); }
    public function salesDocuments() { return view('applications.sales.documents'); }

    // --- AGENCY PARTNER ---
    public function agencyCandidates() { 
        $user = Auth::user();
        $agency = $user->agency;

        if ($agency) {
            $candidates = \App\Models\JobApplication::with(['candidate.profile', 'job.countryRef'])
                ->whereHas('job', function($q) use ($agency) {
                    $q->where('agency_id', $agency->id);
                })
                ->latest()
                ->paginate(10);
        } else {
            $candidates = collect([]);
        }

        return view('applications.agency.candidates.index', compact('candidates')); 
    }
    public function agencyTraining() { return view('applications.agency.candidates.training'); }
    public function agencyFlown() { return view('applications.agency.candidates.flown'); }
    public function agencyVouchers() { return view('applications.agency.vouchers'); }
    public function agencyPromotions() { return view('applications.agency.promotions'); }
    public function agencyReports() { return view('applications.agency.reports'); }
    public function agencyFinance() { return view('applications.agency.finance'); }
    public function agencyDocuments() { return view('applications.agency.documents'); }

    // --- TRAINING PARTNER ---
    public function trainingCandidates() { 
        $user = Auth::user();
        $trainingCenter = $user->trainingCenter;
        
        if ($trainingCenter) {
             $candidates = TrainingEnrollment::with(['candidate.profile', 'candidate.candidateDetail', 'training'])
                ->whereHas('training', function($q) use ($trainingCenter) {
                    $q->where('training_center_id', $trainingCenter->id);
                })
                ->latest()
                ->paginate(10);
        } else {
             $candidates = collect([]); // Return empty collection if no training center
        }

        return view('applications.training.candidates.index', compact('candidates', 'trainingCenter')); 
    }
    public function trainingTraining() {
        $user = Auth::user();
        $trainingCenter = $user->trainingCenter;
        
        $enrollments = collect([]);
        if ($trainingCenter) {
            $enrollments = TrainingEnrollment::with(['candidate.profile', 'candidate.candidateDetail', 'training'])
                ->whereHas('training', function($q) use ($trainingCenter) {
                    $q->where('training_center_id', $trainingCenter->id);
                })
                ->where('status', 'active')
                ->latest()
                ->paginate(9); // Grid view 3x3
        }
        
        return view('applications.training.candidates.training', compact('enrollments', 'trainingCenter'));
    }
    public function trainingFlown() { return view('applications.training.candidates.flown'); }
    public function trainingVouchers() { return view('applications.training.vouchers'); }
    public function trainingPromotions() { return view('applications.training.promotions'); }
    public function trainingReports() { return view('applications.training.reports'); }
    public function trainingFinance() { return view('applications.training.finance'); }

    public function trainingDocuments() {
        $user = Auth::user();
        $trainingCenter = $user->trainingCenter;
        return view('applications.training.documents', compact('trainingCenter'));
    }

    // --- Training Programs Management ---
    public function trainingPrograms() {
        $user = Auth::user();
        $trainingCenter = $user->trainingCenter;
        
        $trainings = $trainingCenter ? $trainingCenter->trainings()->latest()->paginate(10) : collect([]);
        
        return view('applications.training.programs.index', compact('trainings'));
    }

    public function trainingProgramCreate() {
        return view('applications.training.programs.create');
    }

    public function trainingProgramStore(Request $request) {
        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'description' => 'required|string',
            'duration' => 'required|string',
            'fee' => 'required|numeric|min:0',
            'start_date' => 'required|date',
            'instructor' => 'required|string|max:255',
            'level' => 'required|integer|min:1|max:5',
            'method' => 'required|in:online,offline',
            'syllabus' => 'nullable|string',
        ]);

        $user = Auth::user();
        $trainingCenter = $user->trainingCenter;

        if (!$trainingCenter) {
             $trainingCenter = TrainingCenter::create([
                'user_id' => $user->id,
                'institution_name' => $user->name . ' Training Center',
                'status' => 'active',
             ]);
        }

        $training = new Training($request->all());
        $training->training_center_id = $trainingCenter->id;
        $training->save();

        return redirect()->route('training.programs')->with('success', 'Program pelatihan berhasil ditambahkan.');
    }
}
