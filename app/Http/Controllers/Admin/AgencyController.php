<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Agency;
use Illuminate\Http\Request;

class AgencyController extends Controller
{
    public function index()
    {
        $stats = [
            'total' => Agency::count(),
            'verified' => Agency::where('status', 'verified')->count(),
            'pending' => Agency::where('status', 'pending')->count(),
            'rejected' => Agency::where('status', 'rejected')->count(),
        ];

        $agencies = Agency::with('user')
            ->latest()
            ->paginate(10);

        return view('admin.agencies.index', compact('stats', 'agencies'));
    }

    public function create()
    {
        // For admin to create an agency, they likely need to create a user first or select an existing one.
        // Assuming we just show a form to create both or link.
        // For simplicity, let's assume we link to a user who doesn't have an agency yet.
        $users = \App\Models\User::where('role', 'agency_partner')->doesntHave('agency')->get();
        return view('admin.agencies.create', compact('users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id|unique:agencies,user_id',
            'company_name' => 'required|string|max:255',
            'license_number' => 'required|string|max:255',
            'description' => 'required|string',
            'address' => 'required|string',
            'status' => 'required|in:verified,pending,rejected',
            'logo' => 'nullable|image|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('avatars', 'public');
        }

        Agency::create($data);

        return redirect()->route('admin.agencies.index')->with('success', 'Agensi berhasil ditambahkan.');
    }

    public function show($id)
    {
        $agency = Agency::with('user', 'jobs')->findOrFail($id);
        return view('admin.agencies.show', compact('agency'));
    }

    public function edit($id)
    {
        $agency = Agency::findOrFail($id);
        return view('admin.agencies.edit', compact('agency'));
    }

    public function update(Request $request, $id)
    {
        $agency = Agency::findOrFail($id);

        $request->validate([
            'company_name' => 'required|string|max:255',
            'license_number' => 'required|string|max:255',
            'description' => 'required|string',
            'address' => 'required|string',
            'status' => 'required|in:verified,pending,rejected',
            'logo' => 'nullable|image|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('logo')) {
            if ($agency->logo && \Illuminate\Support\Facades\Storage::disk('public')->exists($agency->logo)) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($agency->logo);
            }
            $data['logo'] = $request->file('logo')->store('avatars', 'public');
        }

        $agency->update($data);

        return redirect()->route('admin.agencies.index')->with('success', 'Data agensi berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $agency = Agency::findOrFail($id);
        $agency->delete();

        return redirect()->route('admin.agencies.index')->with('success', 'Agensi berhasil dihapus.');
    }
}
