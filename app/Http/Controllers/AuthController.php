<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

class AuthController extends Controller
{

    public function showLoginForm()
    {
        return view('loginadmin');
    }

    public function handleLogin(Request $request)
    {
        // 1. Validasi input
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $adminEmail = 'resepsionis@bpk.go.id';
        $adminPassword = 'bpkuntukedukasi';

        if ($credentials['email'] === $adminEmail && $credentials['password'] === $adminPassword) {
            // Jika cocok, simpan status login di session
            $request->session()->put('is_admin_logged_in', true);
            $request->session()->regenerate();

            return redirect()->intended(route('tamu.index'));
        }

        return back()->withErrors([
            'email' => 'Email atau Password yang Anda masukkan salah.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
