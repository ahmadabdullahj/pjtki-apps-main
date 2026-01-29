<?php

namespace App\Http\Controllers;

use App\Models\Job;
use Illuminate\Http\Request;

class JobController extends Controller
{
    public function index()
    {
        $jobs = Job::where('is_active', true)->latest()->paginate(10);
        return view('pages.jobs.index', compact('jobs'));
    }

    public function show(Job $job)
    {
        return view('pages.jobs.show', compact('job'));
    }

    public function selectCountry()
    {
        // Placeholder view
        return view('pages.jobs.select-country'); 
    }

    public function independent()
    {
        // Placeholder view
        return view('pages.jobs.independent');
    }
}
