<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::guard('web')->check()) {
            return redirect()->route('dashboard');
        }
        if (Auth::guard('client')->check()) {
            return redirect()->route('client.dashboard');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $remember = $request->boolean('remember');
if (Auth::guard('web')->attempt($credentials)) {
    $request->session()->regenerate();
    $user = Auth::guard('web')->user();

    // Fakt Super Admin ne All Branches boxes par moklo
    if ($user->role === 'Super Admin') {
        session()->forget(['active_branch_id', 'active_branch_name']);
        return redirect()->route('branches.index');
    }

    // Branch Admin, Manager ane Staff seedha potani branch na dashboard par jase
    return redirect()->route('dashboard');
}
        if (Auth::guard('web')->attempt($credentials, $remember)) {
            $request->session()->regenerate();

            if (Auth::guard('web')->user()->status !== 'Active') {
                Auth::guard('web')->logout();
                return back()->withErrors(['email' => 'Your staff account is currently inactive.']);
            }

            return redirect()->intended(route('dashboard'));
        }

        if (Auth::guard('client')->attempt($credentials, $remember)) {
            $request->session()->regenerate();

            if (Auth::guard('client')->user()->status === 'Inactive') {
                Auth::guard('client')->logout();
                return back()->withErrors(['email' => 'Your client account is currently inactive.']);
            }

            return redirect()->intended(route('client.dashboard'));
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        if (Auth::guard('web')->check()) {
            Auth::guard('web')->logout();
        }
        if (Auth::guard('client')->check()) {
            Auth::guard('client')->logout();
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}