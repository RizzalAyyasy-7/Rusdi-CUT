<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class OrderController extends Controller
{
    public const STATUS = [
        'pending'   => ['Menunggu',   'bg-gray-200 text-gray-800'],
        'done'      => ['Selesai',    'bg-black text-white'],
        'cancelled' => ['Dibatalkan', 'bg-red-100 text-red-700'],
    ];

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'items'   => ['required', 'array', 'min:1'],
            'items.*' => ['integer', 'min:1', 'max:1000'],
        ]);

        if ($validator->fails()) {
            return $this->ke('katalog', error: 'Keranjang kosong atau jumlah tidak valid.');
        }

        // items[ID_PRODUK] = jumlah
        $items = collect($request->input('items'))
            ->mapWithKeys(fn ($jumlah, $id) => [(int) $id => (int) $jumlah]);

        $hasil = DB::transaction(function () use ($items, $request) {
            // urut per id supaya urutan kunci selalu sama (menghindari deadlock)
            $produk = Product::whereIn('id', $items->keys()->all())
                ->where('is_active', true)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            if ($produk->count() !== $items->count()) {
                return ['order' => null, 'error' => 'Ada produk yang sudah tidak tersedia.'];
            }

            foreach ($items as $id => $jumlah) {
                if ($produk[$id]->stock < $jumlah) {
                    return ['order' => null, 'error' => 'Stok "' . $produk[$id]->name . '" tidak mencukupi.'];
                }
            }

            $order = Order::create([
                'user_id' => $request->user()->id,
                'total'   => 0,
                'status'  => 'pending',
            ]);

            $total = 0;
            foreach ($items as $id => $jumlah) {
                $p = $produk[$id];

                $order->items()->create([
                    'product_id'   => $p->id,
                    'product_name' => $p->name,
                    'quantity'     => $jumlah,
                    'unit_price'   => $p->price,
                ]);

                $p->decrement('stock', $jumlah);
                $total += (float) $p->price * $jumlah;
            }

            $order->update(['total' => $total]);

            return ['order' => $order, 'error' => null];
        });

        if (! $hasil['order']) {
            return $this->ke('katalog', error: $hasil['error']);
        }

        return $this->ke('riwayat', pesan: 'Pesanan berhasil dibuat. Silakan bayar di kasir.');
    }

    public function batal(Order $order)
    {
        abort_unless((int) $order->user_id === (int) Auth::id(), 404);

        $dibatalkan = DB::transaction(function () use ($order) {
            // kunci baris pesanan lalu cek status lagi, supaya stok tidak dikembalikan dua kali
            $order = Order::whereKey($order->id)->lockForUpdate()->first();

            if (! $order || $order->status !== 'pending') {
                return false;
            }

            foreach ($order->items as $item) {
                if ($item->product_id) {
                    Product::whereKey($item->product_id)->increment('stock', $item->quantity);
                }
            }

            $order->update(['status' => 'cancelled']);

            return true;
        });

        if (! $dibatalkan) {
            return $this->ke('riwayat', error: 'Hanya pesanan yang masih menunggu yang bisa dibatalkan.');
        }

        return $this->ke('riwayat', pesan: 'Pesanan berhasil dibatalkan.');
    }

    private function ke(string $tab, ?string $pesan = null, ?string $error = null)
    {
        $redirect = redirect()->to(route('dashboard') . '#' . $tab);

        if ($pesan) {
            $redirect->with('status', $pesan);
        }

        if ($error) {
            $redirect->with('error_pelanggan', $error);
        }

        return $redirect;
    }
}
