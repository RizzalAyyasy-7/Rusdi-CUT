<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index()
    {
        return $this->kembali();
    }

    public function store(Request $request)
    {
        Service::create($this->validated($request));

        return $this->kembali('Layanan berhasil ditambahkan.');
    }

    public function update(Request $request, Service $service)
    {
        $service->update($this->validated($request));

        return $this->kembali('Layanan berhasil diperbarui.');
    }

    public function destroy(Service $service)
    {
        $service->delete();

        return $this->kembali('Layanan berhasil dihapus.');
    }

    private function kembali(?string $pesan = null)
    {
        $redirect = redirect()->to(route('admin.dashboard') . '#layanan');

        return $pesan ? $redirect->with('pesan_layanan', $pesan) : $redirect;
    }

    private function validated(Request $request): array
    {
        $data = $request->validateWithBag('layanan', [
            'name'             => ['required', 'string', 'max:255'],
            'description'      => ['nullable', 'string', 'max:1000'],
            'price'            => ['required', 'numeric', 'min:0', 'max:9999999999'],
            'duration_minutes' => ['required', 'integer', 'min:5', 'max:600'],
        ], [
            'name.required'             => 'Nama layanan wajib diisi!',
            'price.required'            => 'Harga wajib diisi!',
            'price.numeric'             => 'Harga harus berupa angka!',
            'price.min'                 => 'Harga tidak boleh negatif!',
            'duration_minutes.required' => 'Durasi wajib diisi!',
            'duration_minutes.integer'  => 'Durasi harus berupa bilangan bulat (menit)!',
            'duration_minutes.min'      => 'Durasi minimal 5 menit!',
        ]);

        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
