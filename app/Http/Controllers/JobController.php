<?php

namespace App\Http\Controllers;

use App\Models\Job;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class JobController extends Controller
{
    public function index(Request $request, $country = null)
    {
        $query = Job::where('is_active', true);
        
        if ($country) {
            $countryName = str_replace('-', ' ', $country);
            $query->where('country', 'like', "%{$countryName}%");
        }
        
        $jobs = $query->latest()->paginate(10);
        
        // Pass country name for display title
        $countryTitle = $country ? ucwords(str_replace('-', ' ', $country)) : 'Semua Negara';
        
        // Determine country code
        $countryCode = 'globe';
        if ($country) {
             $codes = [
                'jepang' => 'jp', 'japan' => 'jp',
                'korea' => 'kr', 'korea-selatan' => 'kr', 'korea selatan' => 'kr', 'south korea' => 'kr',
                'malaysia' => 'my',
                'taiwan' => 'tw',
                'hong kong' => 'hk', 'hong-kong' => 'hk',
                'singapura' => 'sg', 'singapore' => 'sg',
                'arab saudi' => 'sa', 'arab-saudi' => 'sa', 'saudi arabia' => 'sa',
                'polandia' => 'pl', 'poland' => 'pl',
                'australia' => 'au',
                'jerman' => 'de', 'germany' => 'de',
            ];
            $lowerName = strtolower(str_replace('-', ' ', $country));
            // Check original slug too just in case
            $slug = strtolower($country);
            $countryCode = $codes[$lowerName] ?? ($codes[$slug] ?? 'globe');
        }
        
        return view('pages.job.job-offer.index', compact('jobs', 'country', 'countryTitle', 'countryCode'));
    }

    public function show(Job $job)
    {
        // Check if it's an independent job (customize logic as needed)
        // For now, let's assume if the route was accessed via 'independent' or based on some attribute
        // Since we don't have a strict type column yet, I'll check contract_type or default to job-offer
        
        // If the user wants specific pages for independent jobs:
        // We can check if the contract_type contains 'mandiri' or similar
        // Or if the previous URL was from independent list (unreliable)
        
        // Let's assume 'independent' jobs have contract_type 'Mandiri' or 'Independent'
        $isIndependent = stripos($job->contract_type, 'mandiri') !== false || 
                         stripos($job->contract_type, 'independent') !== false;
                         
        if ($isIndependent) {
            return view('pages.job.independent-job.detail', compact('job'));
        }

        return view('pages.job.job-offer.detail', compact('job'));
    }

    public function selectCountry()
    {
        // Get all countries from database with active jobs count
        $countries = \App\Models\Country::withCount(['jobs' => function ($query) {
                $query->where('is_active', true);
            }])
            ->get()
            ->map(function($country) {
                // Ensure code is lowercase for flagcdn
                $country->code = strtolower($country->code);
                return $country;
            });

        return view('pages.job.job-offer.select-country', compact('countries'));
    }

    public function independent()
    {
        $jobListings = Job::where('is_active', true)
            // ->where('contract_type', 'like', '%mandiri%') // Uncomment to filter strict independent jobs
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

    public function apply(Request $request, Job $job)
    {
        $user = auth()->user();
        
        // Check if already applied
        $existing = \App\Models\JobApplication::where('job_id', $job->id)
            ->where('candidate_id', $user->id)
            ->first();
            
        if ($existing) {
            return back()->with('error', 'Anda sudah melamar pekerjaan ini sebelumnya.');
        }
        
        // Create application
        \App\Models\JobApplication::create([
            'job_id' => $job->id,
            'candidate_id' => $user->id,
            'status' => 'applied',
            'current_stage' => 'Administrasi',
            'notes' => 'Applied via website'
        ]);
        
        return back()->with('success', 'Lamaran Anda berhasil dikirim!');
    }
}
