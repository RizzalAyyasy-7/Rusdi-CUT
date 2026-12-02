<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required'],
            'password' => ['required'],
        ], [
            'username.required' => 'Username dan password harus diisi!',
            'password.required' => 'Username dan password harus diisi!',
        ]);

        if (! Auth::attempt($credentials)) {
            return back()
                ->withErrors(['username' => 'Username atau password salah!'])
                ->onlyInput('username');
        }

        // Sama kayak versi PHP native: login pelanggan cuma buat role "user"
        if (Auth::user()->role !== 'user') {
            Auth::logout();
            return back()->withErrors(['username' => 'Akun ini bukan akun pelanggan!']);
        }

        $request->session()->regenerate();

        return redirect()->intended('/dashboard');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
