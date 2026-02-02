<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class VerificationController extends Controller
{
    /**
     * Send verification code (OTP) to phone number.
     * In production, integrate with SMS gateway (Twilio, Nexmo, etc.)
     */
    public function sendPhoneVerification(Request $request)
    {
        $request->validate([
            'phone' => 'required|string|max:20',
        ]);

        $user = $request->user();
        if (!$user) {
            // For guests, we might verify phone for registration flow
            // But usually we verify attached user's phone
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        // Generate OTP (Mock implementation)
        $otp = rand(100000, 999999);
        
        // Save OTP to cache or database (temporary)
        // Cache::put('phone_verification_' . $user->id, $otp, now()->addMinutes(10));
        
        // Mock sending SMS
        Log::info("Sending OTP $otp to {$request->phone}");

        return response()->json([
            'message' => 'Verification code sent successfully',
            'dev_otp' => $otp // Remove in production
        ]);
    }

    /**
     * Verify the OTP code.
     */
    public function verifyPhone(Request $request)
    {
        $request->validate([
            'phone' => 'required|string|max:20',
            'code' => 'required|string|size:6',
        ]);

        $user = $request->user();
        
        // Verify OTP logic (Mock)
        // $cachedOtp = Cache::get('phone_verification_' . $user->id);
        // if ($request->code !== $cachedOtp) { ... }
        
        // For demonstration, accept any code '123456' or whatever logic
        if ($request->code === '123456') { // Mock check
            $user->phone = $request->phone;
            $user->phone_verified_at = now();
            $user->save();

            return response()->json([
                'message' => 'Phone number verified successfully',
                'user' => $user
            ]);
        }

        return response()->json(['message' => 'Invalid verification code'], 400);
    }
    
    /**
     * Resend verification email.
     */
    public function resendEmailVerification(Request $request)
    {
        $request->user()->sendEmailVerificationNotification();

        return response()->json(['message' => 'Verification link sent!']);
    }
}
