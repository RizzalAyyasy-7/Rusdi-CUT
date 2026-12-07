<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class OrderLogController extends Controller
{
    // status tujuan => status asal yang boleh
    private const TRANSISI = [
        'done'      => ['pending'],
        'cancelled' => ['pending'],
    ];

    public function index()
    {
        return $this->kembali();
    }

    public function update(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(self::TRANSISI))],
        ]);

        $berhasil = DB::transaction(function () use ($order, $data) {
            // kunci baris lalu cek status lagi, supaya stok tidak dikembalikan dua kali
            $order = Order::whereKey($order->id)->lockForUpdate()->first();

            if (! $order || ! in_array($order->status, self::TRANSISI[$data['status']], true)) {
                return false;
            }

            if ($data['status'] === 'cancelled') {
                foreach ($order->items as $item) {
                    if ($item->product_id) {
                        Product::whereKey($item->product_id)->increment('stock', $item->quantity);
                    }
                }
            }

            $order->update(['status' => $data['status']]);

            return true;
        });

        if (! $berhasil) {
            return $this->kembali(null, 'Status pesanan ini sudah berubah, muat ulang halaman.');
        }

        return $this->kembali(
            $data['status'] === 'done' ? 'Pesanan ditandai selesai.' : 'Pesanan berhasil dibatalkan, stok dikembalikan.'
        );
    }

    private function kembali(?string $pesan = null, ?string $error = null)
    {
        $redirect = redirect()->to(route('admin.dashboard') . '#katalog');

        if ($pesan) {
            $redirect->with('pesan_order', $pesan);
        }

        if ($error) {
            $redirect->with('error_order', $error);
        }

        return $redirect;
    }
}
