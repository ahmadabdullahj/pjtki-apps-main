<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Job;
use App\Models\Agency;
use App\Models\Country;
use Illuminate\Http\Request;

class JobController extends Controller
{
    public function index(Request $request)
    {
        $query = Job::with('agency', 'countryRef');

        if ($request->has('search')) {
            $search = $request->search;
            $query->where('title', 'like', "%{$search}%")
                  ->orWhere('company', 'like', "%{$search}%");
        }

        if ($request->has('status') && $request->status != '') {
            if ($request->status == 'active') {
                $query->where('is_active', true);
            } elseif ($request->status == 'inactive') {
                $query->where('is_active', false);
            }
        }

        $jobs = $query->latest()->paginate(10);

        $stats = [
            'total' => Job::count(),
            'active' => Job::where('is_active', true)->count(),
            'inactive' => Job::where('is_active', false)->count(),
            'filled' => Job::where('status', 'filled')->count(),
        ];

        return view('admin.jobs.index', compact('jobs', 'stats'));
    }

    public function create()
    {
        $agencies = Agency::where('status', 'verified')->get();
        $countries = Country::all();
        return view('admin.jobs.create', compact('agencies', 'countries'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'agency_id' => 'required|exists:agencies,id',
            'country_id' => 'required|exists:countries,id',
            'company' => 'required|string|max:255',
            'description' => 'required|string',
            'salary' => 'required|numeric|min:0',
            'contract_type' => 'required|string',
            'requirements' => 'required|string',
            'deadline' => 'required|date',
            'quota' => 'required|integer|min:1',
            'flight_fee' => 'required|numeric|min:0',
            'is_active' => 'boolean',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $country = Country::find($request->country_id);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('jobs', 'public');
        }

        Job::create([
            'title' => $request->title,
            'agency_id' => $request->agency_id,
            'country_id' => $request->country_id,
            'country' => $country->name, // Legacy/Redundant field support
            'company' => $request->company,
            'description' => $request->description,
            'salary' => $request->salary,
            'contract_type' => $request->contract_type,
            'requirements' => $request->requirements,
            'deadline' => $request->deadline,
            'quota' => $request->quota,
            'flight_fee' => $request->flight_fee,
            'is_active' => $request->has('is_active') ? $request->is_active : true,
            'status' => 'open',
            'image' => $imagePath,
        ]);

        return redirect()->route('admin.jobs.index')->with('success', 'Lowongan pekerjaan berhasil ditambahkan.');
    }

    public function show($id)
    {
        $job = Job::with('agency', 'countryRef', 'applications')->findOrFail($id);
        return view('admin.jobs.show', compact('job'));
    }

    public function edit($id)
    {
        $job = Job::findOrFail($id);
        $agencies = Agency::where('status', 'verified')->get();
        $countries = Country::all();
        return view('admin.jobs.edit', compact('job', 'agencies', 'countries'));
    }

    public function update(Request $request, $id)
    {
        $job = Job::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'agency_id' => 'required|exists:agencies,id',
            'country_id' => 'required|exists:countries,id',
            'company' => 'required|string|max:255',
            'description' => 'required|string',
            'salary' => 'required|numeric|min:0',
            'contract_type' => 'required|string',
            'requirements' => 'required|string',
            'deadline' => 'required|date',
            'quota' => 'required|integer|min:1',
            'flight_fee' => 'required|numeric|min:0',
            'is_active' => 'boolean',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $country = Country::find($request->country_id);

        $data = [
            'title' => $request->title,
            'agency_id' => $request->agency_id,
            'country_id' => $request->country_id,
            'country' => $country->name,
            'company' => $request->company,
            'description' => $request->description,
            'salary' => $request->salary,
            'contract_type' => $request->contract_type,
            'requirements' => $request->requirements,
            'deadline' => $request->deadline,
            'quota' => $request->quota,
            'flight_fee' => $request->flight_fee,
            'is_active' => $request->boolean('is_active'),
        ];

        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($job->image && \Illuminate\Support\Facades\Storage::disk('public')->exists($job->image)) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($job->image);
            }
            $data['image'] = $request->file('image')->store('jobs', 'public');
        }

        $job->update($data);

        return redirect()->route('admin.jobs.index')->with('success', 'Lowongan pekerjaan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $job = Job::findOrFail($id);
        $job->delete();

        return redirect()->route('admin.jobs.index')->with('success', 'Lowongan pekerjaan berhasil dihapus.');
    }
}
