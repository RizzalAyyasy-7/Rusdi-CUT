<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showRegister()
    {
        return view('register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'min:4', 'max:50', 'alpha_dash', 'unique:users,username'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'name.required' => 'Nama lengkap harus diisi!',
            'username.required' => 'Username harus diisi!',
            'username.min' => 'Username minimal 4 karakter!',
            'username.alpha_dash' => 'Username hanya boleh huruf, angka, strip, dan underscore!',
            'username.unique' => 'Username sudah dipakai!',
            'email.required' => 'Email harus diisi!',
            'email.email' => 'Format email tidak valid!',
            'email.unique' => 'Email sudah terdaftar!',
            'password.required' => 'Password harus diisi!',
            'password.min' => 'Password minimal 8 karakter!',
            'password.confirmed' => 'Konfirmasi password tidak cocok!',
        ]);


        User::create([
            'name' => $data['name'],
            'username' => $data['username'],
            'email' => $data['email'],
            'password' => $data['password'],
            'role_id' => 2,
        ]);

        return redirect()->route('login')->with('status', 'Registrasi berhasil, silakan login.');
    }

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

        $roleId = (int) Auth::user()->role_id;
            if (! in_array($roleId, [1, 2], true)) {
            Auth::logout();
            return back()->withErrors(['username' => 'Akun tidak punya akses!']);
        }
        $request->session()->regenerate();
        return redirect()->intended($roleId === 1 ? '/admin/dashboard' : '/dashboard');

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
