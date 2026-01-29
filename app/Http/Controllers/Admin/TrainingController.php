<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Training;
use Illuminate\Http\Request;

class TrainingController extends Controller
{
    public function index()
    {
        $stats = [
            'total' => Training::count(),
            'active' => Training::where('is_active', true)->count(),
            // Assuming we have status or other fields
            'upcoming' => Training::where('start_date', '>', now())->count(),
            'completed' => Training::where('end_date', '<', now())->count(),
        ];

        $trainings = Training::with('trainingCenter')
            ->latest()
            ->paginate(10);

        return view('admin.trainings.index', compact('stats', 'trainings'));
    }
}
