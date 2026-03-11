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
        $loginField = filter_var($request->input('login'), FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        $request->merge([$loginField => $request->input('login')]);

        $credentials = $request->validate([
            'login' => ['required'],
            'password' => ['required'],
        ]);

        $authCredentials = [
            $loginField => $request->input('login'),
            'password' => $request->input('password'),
            'status' => true, // Only allow active users
        ];

        if (Auth::attempt($authCredentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended('dashboard');
        }

        return back()->withErrors([
            'login' => 'The provided credentials do not match our records or your account is deactivated.',
        ])->onlyInput('login');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->init();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
