<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'login_input' => 'required|string',
            'password' => 'required|string',
        ]);

        $loginType = filter_var($request->login_input, FILTER_VALIDATE_EMAIL) ? 'email' : 'name';

        if (is_numeric($request->login_input)) {
            $loginType = 'id';
        }

        $credentials = [
            $loginType => $request->login_input,
            'password' => $request->password
        ];

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $user = Auth::user();
            
            if ($user->status == 'banned') {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                return back()->withErrors(['login_input' => 'Akun Anda telah dibanned. Silakan hubungi admin.']);
            }

            $request->session()->regenerate();

            return redirect()->intended('/dashboard');
        }

        return back()->withErrors([
            'login_input' => 'Kredensial yang diberikan tidak cocok dengan data kami.',
        ])->onlyInput('login_input');
    }
    
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
