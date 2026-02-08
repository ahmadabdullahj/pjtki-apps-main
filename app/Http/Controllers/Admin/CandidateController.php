<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Participant;
use App\Models\Profile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class CandidateController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('role', 'candidate')->with('profile', 'participant');

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        $candidates = $query->latest()->paginate(10);

        $stats = [
            'total' => User::where('role', 'candidate')->count(),
            'active' => User::where('role', 'candidate')->where('status', 'active')->count(),
            'pending' => User::where('role', 'candidate')->where('status', 'pending')->count(),
            'banned' => User::where('role', 'candidate')->where('status', 'banned')->count(),
        ];

        return view('admin.candidates.index', compact('candidates', 'stats'));
    }

    public function create()
    {
        $salesPartners = \App\Models\SalesPartner::with('user')->get();
        return view('admin.candidates.create', compact('salesPartners'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'status' => 'required|in:active,pending,banned',
            'sales_partner_id' => 'nullable|exists:sales_partners,id',
            'voucher_code' => 'nullable|string|max:50',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password, // Model casts will handle hashing if set, otherwise Hash::make($request->password) if not using casts
            'role' => 'candidate',
            'status' => $request->status,
        ]);

        Profile::create([
            'user_id' => $user->id,
            'phone' => $request->phone,
            'address' => $request->address,
        ]);

        $salesPartner = null;
        if ($request->sales_partner_id) {
            $salesPartner = \App\Models\SalesPartner::find($request->sales_partner_id);
        }

        Participant::create([
            'user_id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'status' => 'pending',
            'progress' => 0,
            'sales_partner_id' => $request->sales_partner_id,
            'voucher_code' => $request->voucher_code,
            // Automatically fill referred_by if sales partner is selected, for backward compatibility
            'referred_by' => $salesPartner ? $salesPartner->code : null,
        ]);

        return redirect()->route('admin.candidates.index')->with('success', 'Kandidat berhasil ditambahkan.');
    }

    public function show($id)
    {
        $candidate = User::where('role', 'candidate')->with('profile', 'participant', 'candidateDetail')->findOrFail($id);
        return view('admin.candidates.show', compact('candidate'));
    }

    public function edit($id)
    {
        $candidate = User::where('role', 'candidate')->with('profile', 'participant')->findOrFail($id);
        $salesPartners = \App\Models\SalesPartner::with('user')->get();
        return view('admin.candidates.edit', compact('candidate', 'salesPartners'));
    }

    public function update(Request $request, $id)
    {
        $user = User::where('role', 'candidate')->findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'phone' => 'nullable|string|max:20',
            'identity_no' => 'required|numeric|digits:16',
            'address' => 'nullable|string',
            'status' => 'required|in:active,pending,banned',
            'avatar' => 'nullable|image|max:2048',
            'sales_partner_id' => 'nullable|exists:sales_partners,id',
            'voucher_code' => 'nullable|string|max:50',
        ]);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'status' => $request->status,
        ]);

        if ($request->hasFile('avatar')) {
            $path = $request->file('avatar')->store('avatars', 'public');
            $user->avatar = $path;
            $user->save();
            
            // Sync with profile table
            $user->profile()->updateOrCreate(
                ['user_id' => $user->id],
                ['avatar' => $path]
            );
        }

        if ($request->filled('password')) {
            $user->update(['password' => $request->password]);
        }

        $user->profile()->updateOrCreate(
            ['user_id' => $user->id],
            [
                'phone' => $request->phone,
                'identity_no' => $request->identity_no,
                'address' => $request->address,
            ]
        );

        $salesPartner = null;
        if ($request->sales_partner_id) {
            $salesPartner = \App\Models\SalesPartner::find($request->sales_partner_id);
        }

        $user->participant()->updateOrCreate(
            ['user_id' => $user->id],
            [
                'name' => $request->name,
                'email' => $request->email,
                'sales_partner_id' => $request->sales_partner_id,
                'voucher_code' => $request->voucher_code,
                // Update referred_by as well for consistency
                'referred_by' => $salesPartner ? $salesPartner->code : null,
            ]
        );

        return redirect()->route('admin.candidates.index')->with('success', 'Data kandidat berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $user = User::where('role', 'candidate')->findOrFail($id);
        $user->delete();

        return redirect()->route('admin.candidates.index')->with('success', 'Kandidat berhasil dihapus.');
    }
}
