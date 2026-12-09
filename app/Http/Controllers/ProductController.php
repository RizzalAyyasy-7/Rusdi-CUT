<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    public function index()
    {
        return $this->kembali();
    }

    public function store(Request $request)
    {
        Product::create($this->validated($request));

        return $this->kembali('Produk berhasil ditambahkan.');
    }

    public function update(Request $request, Product $product)
    {
        $product->update($this->validated($request));

        return $this->kembali('Produk berhasil diperbarui.');
    }

    public function destroy(Product $product)
    {
        if (DB::table('reservation_product')->where('product_id', $product->id)->exists()) {
            return $this->kembali(null, 'Produk ini sudah terhubung dengan riwayat reservasi dan tidak dapat dihapus. Nonaktifkan saja produk ini.');
        }

        $product->delete();

        return $this->kembali('Produk berhasil dihapus.');
    }

    private function kembali(?string $pesan = null, ?string $error = null)
    {
        $redirect = redirect()->to(route('admin.dashboard') . '#produk');

        if ($error) {
            return $redirect->with('error_produk', $error);
        }

        return $pesan ? $redirect->with('pesan_produk', $pesan) : $redirect;
    }

    private function validated(Request $request): array
    {
        $data = $request->validateWithBag('produk', [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'price' => ['required', 'numeric', 'min:0', 'max:9999999999'],
            'stock' => ['required', 'integer', 'min:0', 'max:1000000'],
        ], [
            'name.required' => 'Nama produk wajib diisi!',
            'price.required' => 'Harga wajib diisi!',
            'price.numeric' => 'Harga harus berupa angka!',
            'price.min' => 'Harga tidak boleh negatif!',
            'stock.required' => 'Stok wajib diisi!',
            'stock.integer' => 'Stok harus berupa bilangan bulat!',
            'stock.min' => 'Stok tidak boleh negatif!',
        ]);

        // checkbox tidak terkirim kalau tidak dicentang, jadi dibaca terpisah
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
