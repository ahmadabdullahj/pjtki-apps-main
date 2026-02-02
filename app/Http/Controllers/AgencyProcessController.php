<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AgencyProcess;
use App\Models\JobApplication;
use App\Models\User;
use App\Models\Job;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AgencyProcessController extends Controller
{
    // List of applications/processes for the logged-in agency
    public function index()
    {
        $agency = Auth::user()->agency;
        if (!$agency) {
            return redirect()->back()->with('error', 'Agency profile not found.');
        }

        // Get applications for jobs belonging to this agency
        $applications = JobApplication::with(['user', 'job', 'agencyProcess'])
            ->whereHas('job', function($q) use ($agency) {
                $q->where('agency_id', $agency->id);
            })
            ->latest()
            ->paginate(10);

        return view('applications.agency.applications.index', compact('applications'));
    }

    // Show detail and process flow
    public function show($id)
    {
        $application = JobApplication::with(['user', 'job', 'agencyProcess'])->findOrFail($id);
        
        // Ensure this application belongs to the agency
        if ($application->job->agency_id != Auth::user()->agency->id) {
            abort(403);
        }

        // Initialize process if not exists
        if (!$application->agencyProcess) {
            $process = AgencyProcess::create([
                'agency_id' => $application->job->agency_id,
                'user_id' => $application->candidate_id, // Use candidate_id
                'job_id' => $application->job_id,
                'stage' => 'applied',
                'status' => 'pending',
                'process_date' => now(),
            ]);
            $application->refresh();
        }

        return view('agency.applications.show', compact('application'));
    }

    // Update the process stage
    public function updateStage(Request $request, $id)
    {
        $process = AgencyProcess::findOrFail($id);
        
        // Validate ownership
        if ($process->agency_id != Auth::user()->agency->id) {
            abort(403);
        }

        $request->validate([
            'stage' => 'required|string',
            'status' => 'required|string', // pending, approved, rejected, completed
            'notes' => 'nullable|string',
        ]);

        // Logic to prevent skipping stages or handling dependencies (e.g., Visa failed)
        if ($request->stage == 'visa' && $request->status == 'rejected') {
            // If visa rejected, maybe set a flag to allow retry
            $process->notes .= "\n[System] Visa Rejected. Process halted.";
        }

        $process->update([
            'stage' => $request->stage,
            'status' => $request->status,
            'process_date' => now(),
            'notes' => $request->notes ? $process->notes . "\n" . $request->notes : $process->notes,
        ]);

        // Sync with main application status if needed
        $application = JobApplication::where('user_id', $process->user_id)
            ->where('job_id', $process->job_id)
            ->first();
        
        if ($application) {
            $application->status = $request->stage; // Sync stage to app status
            $application->save();
        }

        return redirect()->back()->with('success', 'Process updated successfully.');
    }

    // Send Offer to Candidate
    public function sendOffer(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'job_id' => 'required|exists:jobs,id',
        ]);

        // Logic to send offer (e.g., create a notification or a specific "Offer" record)
        // For now, we'll just mock it or create a pending application initiated by agency
        
        $exists = JobApplication::where('user_id', $request->user_id)
            ->where('job_id', $request->job_id)
            ->exists();

        if ($exists) {
            return back()->with('error', 'Candidate already applied or offered.');
        }

        JobApplication::create([
            'candidate_id' => $request->user_id,
            'job_id' => $request->job_id,
            'status' => 'offered',
        ]);

        return back()->with('success', 'Offer sent successfully.');
    }
}
