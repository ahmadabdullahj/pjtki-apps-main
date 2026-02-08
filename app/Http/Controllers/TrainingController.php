<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Training;
use App\Models\TrainingEnrollment;
use Illuminate\Support\Facades\Auth;

class TrainingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Training::where('is_active', true)->with('trainingCenter');

        if ($request->has('search')) {
            $search = $request->search;
            $query->where('title', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%");
        }

        if ($request->has('category') && $request->category != '') {
            $query->where('category', $request->category);
        }

        $trainings = $query->latest()->paginate(9);

        $recommendedTrainings = collect();
        if (Auth::check() && Auth::user()->role === 'candidate') {
            $user = Auth::user();
            $skills = [];
            
            // Try to get skills from CandidateDetail
            if ($user->candidateDetail && $user->candidateDetail->skills) {
                $skills = $user->candidateDetail->skills;
            }
            
            if (!empty($skills)) {
                $recommendedTrainings = Training::where('is_active', true)
                    ->where(function($q) use ($skills) {
                        foreach ($skills as $skill) {
                            $q->orWhere('title', 'like', "%$skill%")
                              ->orWhere('description', 'like', "%$skill%")
                              ->orWhere('category', 'like', "%$skill%");
                        }
                    })
                    ->take(3)
                    ->get();
            }
        }

        return view('pages.training.skill-training', compact('trainings', 'recommendedTrainings'));
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $training = Training::with('trainingCenter')->where('is_active', true)->findOrFail($id);
        
        $hasEnrolled = false;
        if (Auth::check()) {
            $hasEnrolled = TrainingEnrollment::where('training_id', $id)
                ->where('candidate_id', Auth::id())
                ->exists();
        }

        return view('trainings.show', compact('training', 'hasEnrolled'));
    }

    /**
     * Enroll in a training.
     */
    public function enroll(Request $request, $id)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login untuk mendaftar pelatihan.');
        }

        if (Auth::user()->role !== 'candidate') {
            return back()->with('error', 'Hanya kandidat yang dapat mendaftar pelatihan.');
        }

        $training = Training::where('is_active', true)->findOrFail($id);

        $exists = TrainingEnrollment::where('training_id', $id)
            ->where('candidate_id', Auth::id())
            ->exists();

        if ($exists) {
            return back()->with('warning', 'Anda sudah terdaftar di pelatihan ini.');
        }

        TrainingEnrollment::create([
            'training_id' => $id,
            'candidate_id' => Auth::id(),
            'status' => 'pending',
            'current_progress' => 0,
            'payment_status' => 'pending'
        ]);

        return redirect()->route('trainings.show', $id)->with('success', 'Berhasil mendaftar! Silakan tunggu konfirmasi admin/LPK.');
    }
}
