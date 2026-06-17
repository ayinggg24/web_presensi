<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Tampilkan halaman login
    public function showLogin()
    {
        // Kalau sudah login, langsung redirect ke dashboard
        if (Auth::check()) {
            return redirect('/');
        }

        return view('auth.login');
    }

    // Proses login
    public function login(Request $request)
{
    $request->validate([
        'email'    => 'required',
        'password' => 'required',
    ], [
        'email.required'    => 'Username/Email wajib diisi.',
        'password.required' => 'Password wajib diisi.',
    ]);

    $login    = $request->email; // field input tetap 'email'
    $password = $request->password;

    $field = filter_var($login, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

    if (Auth::attempt([$field => $login, 'password' => $password], $request->boolean('remember'))) {
        $request->session()->regenerate();
        return redirect()->intended('/');
    }

    return back()
        ->withErrors(['email' => 'Username/Email atau password salah.'])
        ->onlyInput('email');
}

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}
