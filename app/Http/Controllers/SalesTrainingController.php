<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Training;
use App\Models\TrainingCenter;
use App\Models\TrainingEnrollment;
use Illuminate\Support\Facades\Auth;

class SalesTrainingController extends Controller
{
    /**
     * Display a listing of the resource.
     * Menampilkan data kandidat yang sudah mendaftar/masuk pelatihan.
     */
    public function index()
    {
        // Mengambil data enrollment (pendaftaran) dengan relasi yang dibutuhkan
        // Relasi: 
        // - candidate: User (Kandidat)
        // - training: Training (Pelatihan) -> TrainingCenter (LPK)
        
        $enrollments = TrainingEnrollment::with([
                'candidate.profile', 
                'candidate.candidateDetail', 
                'training.trainingCenter'
            ])
            ->latest() // Urutkan dari yang terbaru
            ->paginate(10);

        // Mengirim data ke view
        return view('applications.sales.candidates.training', compact('enrollments'));
    }
}
