<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Reservasi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminAccountController extends Controller
{
    private const ADMIN_ROLE_ID = 1;

    public function store(Request $request)
    {
        $data = $this->validated($request);

        User::create([
            'name'     => $data['name'],
            'username' => $data['username'],
            'email'    => $data['email'],
            'password' => $data['password'],
            'role_id'  => self::ADMIN_ROLE_ID,
        ]);

        return $this->kembali('Akun admin berhasil ditambahkan.');
    }

    public function update(Request $request, User $user)
    {
        abort_unless($user->role_id === self::ADMIN_ROLE_ID, 404);

        $data = $this->validated($request, $user);

        $user->name     = $data['name'];
        $user->username = $data['username'];
        $user->email    = $data['email'];

        if (! empty($data['password'])) {
            $user->password = $data['password'];
        }

        $user->save();

        return $this->kembali('Akun admin berhasil diperbarui.');
    }

    public function destroy(Request $request, User $user)
    {
        abort_unless($user->role_id === self::ADMIN_ROLE_ID, 404);

        if ($user->is($request->user())) {
            return $this->kembali(null, 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        if (Reservasi::where('user_id', $user->id)->exists() || Order::where('user_id', $user->id)->exists()) {
            return $this->kembali(null, 'Akun ini memiliki data reservasi atau pesanan dan tidak bisa dihapus.');
        }

        $user->delete();

        return $this->kembali('Akun admin berhasil dihapus.');
    }

    private function validated(Request $request, ?User $user = null): array
    {
        return $request->validateWithBag('akun', [
            'name'     => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'min:4', 'max:50', 'alpha_dash',
                           Rule::unique('users', 'username')->ignore($user?->id)],
            'email'    => ['required', 'email', 'max:255',
                           Rule::unique('users', 'email')->ignore($user?->id)],
            'password' => [$user ? 'nullable' : 'required', 'string', 'min:8', 'confirmed'],
        ], [
            'name.required'       => 'Nama lengkap wajib diisi!',
            'username.required'   => 'Username wajib diisi!',
            'username.min'        => 'Username minimal 4 karakter!',
            'username.alpha_dash' => 'Username hanya boleh huruf, angka, strip, dan underscore!',
            'username.unique'     => 'Username sudah dipakai!',
            'email.required'      => 'Email wajib diisi!',
            'email.email'         => 'Format email tidak valid!',
            'email.unique'        => 'Email sudah terdaftar!',
            'password.required'   => 'Password wajib diisi!',
            'password.min'        => 'Password minimal 8 karakter!',
            'password.confirmed'  => 'Konfirmasi password tidak cocok!',
        ]);
    }

    private function kembali(?string $pesan = null, ?string $error = null)
    {
        $redirect = redirect()->to(route('admin.dashboard') . '#akun');

        if ($error) {
            return $redirect->with('error_akun', $error);
        }

        return $pesan ? $redirect->with('pesan_akun', $pesan) : $redirect;
    }
}
