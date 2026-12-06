<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

// ✅ IMPORTANT: User Model Import
use App\Models\User;

class AuthController extends Controller
{
    // Show Login Form
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // Handle Login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required', // ✅ FIX: Yahan backtick (`) hata kar single quote (') lagaya hai
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerateToken();

            // Get User
            // ✅ Fix: Auth::user() use kar rahe hain (Laravel Default)
            $user = Auth::user();

            // Redirect Logic
            if ($user->role === 'admin') {
                return redirect()->intended(route('admin.dashboard'));
            } elseif ($user->role === 'staff') {
                return redirect()->intended(route('staff.dashboard'));
            }

            // Fallback (Agar koi nahi hoga)
            return redirect()->route('home');
        }

        return redirect()->back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    // Handle Logout
    public function logout()
    {
        Auth::logout();
        return redirect()->route('login');
    }
}