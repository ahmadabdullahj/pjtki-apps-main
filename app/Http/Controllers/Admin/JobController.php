<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Job;
use Illuminate\Http\Request;

class JobController extends Controller
{
    public function index()
    {
        $stats = [
            'total' => Job::count(),
            'active' => Job::where('is_active', true)->count(),
            'inactive' => Job::where('is_active', false)->count(),
            // Assuming status column exists or we infer from other fields
            'filled' => Job::where('status', 'filled')->count(), 
        ];

        $jobs = Job::with('agency')
            ->latest()
            ->paginate(10);

        return view('admin.jobs.index', compact('stats', 'jobs'));
    }
}
