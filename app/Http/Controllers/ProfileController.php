<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile.
     */
    public function index(Request $request)
    {
        // For now, redirect to edit or show a read-only profile
        // If candidate, show candidate profile
        if ($request->user()->role === 'candidate') {
            return redirect()->route('candidate.profile');
        }
        return view('profile.edit', ['user' => $request->user()]);
    }

    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();
        $validated = $request->validated();

        if ($request->hasFile('avatar')) {
            $validated['avatar'] = $this->uploadFile($request, 'avatar', 'avatars', $user->avatar);
        } else {
            unset($validated['avatar']);
        }

        $user->fill($validated);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        if ($user->avatar) {
            $this->deleteFile($user->avatar);
        }

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }

    public function mitraProfile()
    {
        $user = Auth::user();
        $trainingCenter = $user->trainingCenter;
        $agency = $user->agency; 
        $salesPartner = $user->salesPartner;

        if ($user->role === 'sales_partner') {
            return view('applications.sales.profile', compact('user', 'salesPartner'));
        }

        return view('applications.profile', compact('user', 'trainingCenter', 'agency', 'salesPartner'));
    }

    public function updateMitraProfile(Request $request)
    {
        $user = Auth::user();
        
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'avatar' => 'nullable|image|max:2048',
            'logo' => 'nullable|image|max:2048',
            'documents.*' => 'nullable|file|max:10240',
            'institution_name' => 'nullable|string|max:255',
            'accreditation' => 'nullable|string|max:255',
            'address' => 'nullable|string',
            'description' => 'nullable|string',
            'bio' => 'nullable|string',
            'identity_no' => 'nullable|string|max:50',
        ]);

        $user->name = $request->name;
        $user->phone = $request->phone;

        if ($request->hasFile('avatar')) {
            $user->avatar = $this->uploadFile($request, 'avatar', 'avatars', $user->avatar);
            
            // Sync avatar to Profile model for candidate (backward compatibility)
            if ($user->role === 'candidate') {
                 $user->profile()->updateOrCreate(
                    ['user_id' => $user->id],
                    ['avatar' => $user->avatar]
                );
            }
        }

        $user->save();

        // Common partner data preparation
        $partnerData = [
            'address' => $request->address,
            'description' => $request->description,
        ];

        // Handle Documents (Overwrite strategy for now as append is complex without UI support)
        if ($request->hasFile('documents')) {
            $docs = [];
            foreach($request->file('documents') as $doc) {
                $docs[] = $doc->store('documents', 'public');
            }
            $partnerData['documents'] = $docs;
        }

        if ($user->role === 'training_partner') {
            $partnerData['institution_name'] = $request->institution_name ?? $user->name . ' Training Center';
            $partnerData['accreditation'] = $request->accreditation;
            
            $trainingCenter = $user->trainingCenter;
            if ($request->hasFile('logo')) {
                $oldLogo = $trainingCenter ? $trainingCenter->logo : null;
                $partnerData['logo'] = $this->uploadFile($request, 'logo', 'logos', $oldLogo);
            }

            $user->trainingCenter()->updateOrCreate(
                ['user_id' => $user->id],
                $partnerData
            );

        } elseif ($user->role === 'agency_partner') {
            $partnerData['company_name'] = $request->institution_name ?? $user->name . ' Agency';
            
            $agency = $user->agency;
            if ($request->hasFile('logo')) {
                $oldLogo = $agency ? $agency->logo : null;
                $partnerData['logo'] = $this->uploadFile($request, 'logo', 'logos', $oldLogo);
            }

            $user->agency()->updateOrCreate(
                ['user_id' => $user->id],
                $partnerData
            );

        } elseif ($user->role === 'sales_partner') {
            // Sales partner has fewer fields
            $salesData = [
                'company_name' => $request->institution_name ?? $user->name . ' Sales',
                'address' => $request->address,
            ];

            $salesPartner = $user->salesPartner;
            if ($request->hasFile('logo')) {
                $oldLogo = $salesPartner ? $salesPartner->logo : null;
                $salesData['logo'] = $this->uploadFile($request, 'logo', 'logos', $oldLogo);
            }

            if (isset($partnerData['documents'])) {
                $salesData['documents'] = $partnerData['documents'];
            }

            $user->salesPartner()->updateOrCreate(
                ['user_id' => $user->id],
                $salesData
            );

        } elseif ($user->role === 'candidate') {
            $user->profile()->updateOrCreate(
                ['user_id' => $user->id],
                [
                    'phone' => $request->phone,
                    'address' => $request->address,
                    'bio' => $request->bio,
                    'identity_no' => $request->identity_no,
                ]
            );
        }

        if ($user->role === 'candidate') {
             return redirect()->route('candidate.profile')->with('success', 'Profil berhasil diperbarui.');
        }

        return redirect()->route('mitra.profile')->with('success', 'Profil berhasil diperbarui.');
    }

    /**
     * Upload a file and optionally delete the old one.
     */
    private function uploadFile(Request $request, string $key, string $folder, ?string $oldFile = null): ?string
    {
        if ($request->hasFile($key)) {
            if ($oldFile) {
                $this->deleteFile($oldFile);
            }
            return $request->file($key)->store($folder, 'public');
        }
        return null;
    }

    /**
     * Delete a file from storage.
     */
    private function deleteFile(?string $path): void
    {
        if ($path && \Illuminate\Support\Facades\Storage::disk('public')->exists($path)) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($path);
        }
    }
}
