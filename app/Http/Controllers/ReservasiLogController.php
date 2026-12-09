<?php

namespace App\Http\Controllers;

use App\Models\Reservasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ReservasiLogController extends Controller
{
    private const TRANSISI = [
        'confirmed' => ['pending'],
        'cancelled' => ['pending', 'confirmed'],
    ];

    public function index()
    {
        return $this->kembali();
    }

    public function update(Request $request, Reservasi $reservasi)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(self::TRANSISI))],
        ]);

        $berhasil = DB::transaction(function () use ($reservasi, $data) {
            $reservasi = Reservasi::whereKey($reservasi->id)->lockForUpdate()->first();

            if (! $reservasi || ! in_array($reservasi->status, self::TRANSISI[$data['status']], true)) {
                return false;
            }

            if ($data['status'] === 'cancelled') {
                $reservasi->load('products');
                foreach ($reservasi->products as $produk) {
                    $produk->increment('stock', (int) $produk->pivot->quantity);
                }
            }

            $reservasi->update(['status' => $data['status']]);

            return true;
        });

        if (! $berhasil) {
            return $this->kembali(null, 'Status reservasi ini sudah berubah, muat ulang halaman.');
        }

        return $this->kembali(
            $data['status'] === 'confirmed' ? 'Reservasi berhasil dikonfirmasi.' : 'Reservasi berhasil dibatalkan.'
        );
    }

    private function kembali(?string $pesan = null, ?string $error = null)
    {
        $redirect = redirect()->to(route('admin.dashboard') . '#reservasi');

        if ($pesan) {
            $redirect->with('pesan_reservasi', $pesan);
        }

        if ($error) {
            $redirect->with('error_reservasi', $error);
        }

        return $redirect;
    }
}
