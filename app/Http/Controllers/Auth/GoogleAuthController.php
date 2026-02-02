<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Profile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class GoogleAuthController extends Controller
{
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();
            
            $user = User::where('email', $googleUser->getEmail())->first();

            if ($user) {
                // Update google_id if not present
                if (!$user->google_id) {
                    $user->update([
                        'google_id' => $googleUser->getId(),
                        'avatar' => $googleUser->getAvatar(),
                    ]);
                }
                
                // Ensure profile exists
                if (!$user->profile) {
                    Profile::create(['user_id' => $user->id]);
                }

                Auth::login($user);
                
                return redirect()->intended('/dashboard');
            } else {
                // Create new user
                $user = User::create([
                    'name' => $googleUser->getName(),
                    'email' => $googleUser->getEmail(),
                    'google_id' => $googleUser->getId(),
                    'password' => Hash::make(Str::random(16)), // Random password
                    'role' => 'candidate', // Default role
                    'status' => 'active',
                    'avatar' => $googleUser->getAvatar(),
                    'email_verified_at' => now(), // Trusted from Google
                ]);

                // Create profile
                Profile::create(['user_id' => $user->id]);

                Auth::login($user);
                
                // If phone is missing, redirect to profile or phone setup
                return redirect()->intended('/dashboard')->with('status', 'Please update your phone number in profile settings.');
            }
        } catch (\Exception $e) {
            return redirect()->route('login')->with('error', 'Google Authentication Failed: ' . $e->getMessage());
        }
    }
}
