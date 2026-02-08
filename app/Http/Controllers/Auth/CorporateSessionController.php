<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Illuminate\Validation\ValidationException;

class CorporateSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.corporate-login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        $user = Auth::user();
        $allowedRoles = ['agency', 'training', 'sales', 'finance'];

        // Validate Role
        if (!in_array($user->role, $allowedRoles)) {
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            throw ValidationException::withMessages([
                'login_input' => 'Akun Anda bukan akun Corporate Manager.',
            ]);
        }

        // Redirect based on specific manager role
        if ($user->role === 'agency') {
            return redirect()->intended(route('admin.agency.dashboard'));
        } elseif ($user->role === 'training') {
            return redirect()->intended(route('admin.training.dashboard'));
        } elseif ($user->role === 'sales') {
            return redirect()->intended(route('admin.sales.dashboard'));
        } elseif ($user->role === 'finance') {
            return redirect()->intended(route('admin.finance.index'));
        }

        return redirect()->intended(route('dashboard'));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
