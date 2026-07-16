<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class AuthController extends Controller
{
    public function showLogin()
    {
        // Jika sudah login, redirect ke dashboard
        if (Auth::check()) {
            if (Auth::user()->role === 'admin_lapangan') {
                return redirect('/admin/dashboard');
            }
            return redirect('/member/dashboard');
        }
        
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        Log::info('Login attempt', ['email' => $request->email]);

        if (Auth::attempt($credentials, $request->filled('remember'))) {
            $request->session()->regenerate();
            
            Log::info('Login successful', ['user_id' => Auth::id(), 'role' => Auth::user()->role]);
            
            if (Auth::user()->role === 'admin_lapangan') {
                return redirect()->intended('/admin/dashboard');
            }
            
            return redirect()->intended('/member/dashboard');
        }

        Log::warning('Login failed', ['email' => $request->email]);
        
        return back()->withErrors([
            'email' => 'Email atau password yang Anda masukkan salah.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect('/login')->with('success', 'Anda berhasil logout.');
    }

    public function dashboard()
    {
        if (!Auth::check()) {
            return redirect('/login');
        }
        
        if (Auth::user()->role === 'admin_lapangan') {
            return redirect('/admin/dashboard');
        }
        
        return redirect('/member/dashboard');
    }
}