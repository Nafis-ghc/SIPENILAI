<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller {
    public function showLogin() {
        if (Auth::check()) {
            $user = Auth::user();
            return match ($user->role) {
                'siswa' => redirect()->route('student.portal'),
                'wali' => redirect()->route('parent.portal'),
                default => redirect()->route('dashboard'),
            };
        }

        return view('auth.login');
    }

    public function login(Request $r) {
        $credentials = $r->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($credentials, $r->boolean('remember'))) {
            $r->session()->regenerate();
            $user = Auth::user();

            return match ($user->role) {
                'siswa' => redirect()->route('student.portal'),
                'wali' => redirect()->route('parent.portal'),
                default => redirect()->route('dashboard'),
            };
        }

        return back()
            ->withErrors(['username' => 'Username atau password salah'])
            ->withInput($r->only('username'));
    }

    public function logout(Request $r) {
        Auth::logout();
        $r->session()->invalidate();
        $r->session()->regenerateToken();

        return redirect()->route('login');
    }
}
