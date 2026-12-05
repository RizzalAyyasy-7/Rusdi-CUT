@php
    $produkErr = $errors->getBag('produk');

    $products = \App\Models\Product::query()
        ->when(request('cari_produk'), fn ($q, $v) => $q->whereRaw('LOWER(name) LIKE ?', ['%' . mb_strtolower($v) . '%']))
        ->orderBy('name')
        ->paginate(10, ['*'], 'produk_page')
        ->withQueryString()
        ->fragment('produk');

    $editingProduk = request('edit_produk')
        ? \App\Models\Product::find(request('edit_produk'))
        : null;

    $inputClass = 'mt-2 w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm bg-gray-50 focus:bg-white focus:border-gray-400 focus:ring-2 focus:ring-gray-100 outline-none transition';
@endphp

<div id="produk" class="space-y-6">

    {{-- HEADER --}}
    <div>
        <h1 class="text-2xl font-bold tracking-tight text-gray-900">Kelola Produk</h1>
        <p class="text-sm text-gray-500 mt-1">Kelola daftar produk, harga, dan stok barbershop.</p>
    </div>

    {{-- NOTIFIKASI --}}
    @if (session('pesan_produk'))
        <div class="flex items-center gap-3 bg-green-50 border border-green-100 text-green-700 rounded-xl px-4 py-3 text-sm">
            <span class="text-lg">✓</span>
            {{ session('pesan_produk') }}
        </div>
    @endif

    {{-- PENCARIAN --}}
    <div class="bg-white border border-gray-200 rounded-2xl p-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="text-sm font-semibold text-gray-900">Daftar Produk</h2>
                <p class="text-xs text-gray-500 mt-1">Cari produk berdasarkan nama.</p>
            </div>

            <form method="GET" action="{{ route('admin.dashboard') }}#produk" class="flex flex-wrap items-center gap-2">
                <input type="search" name="cari_produk" value="{{ request('cari_produk') }}" placeholder="Cari nama produk..."
                       class="text-sm border border-gray-200 bg-gray-50 rounded-lg px-3 py-2 w-56 focus:ring-2 focus:ring-gray-300 outline-none">
                <button type="submit" class="bg-gray-900 text-white text-xs font-semibold px-4 py-2.5 rounded-lg hover:bg-gray-700 transition">Cari</button>

                @if (request()->filled('cari_produk'))
                    <a href="{{ route('admin.dashboard') }}#produk" class="text-xs font-medium text-gray-500 hover:text-black px-2 py-2">Reset</a>
                @endif
            </form>
        </div>
    </div>

    {{-- TABEL PRODUK --}}
    <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm whitespace-nowrap">
                <thead>
                    <tr class="bg-gray-50/80 text-left text-xs uppercase tracking-wide text-gray-500">
                        <th class="px-5 py-4 font-semibold">No.</th>
                        <th class="px-5 py-4 font-semibold">Nama Produk</th>
                        <th class="px-5 py-4 font-semibold">Harga</th>
                        <th class="px-5 py-4 font-semibold text-center">Stok</th>
                        <th class="px-5 py-4 font-semibold">Status</th>
                        <th class="px-5 py-4 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @forelse ($products as $p)
                        <tr class="hover:bg-gray-50/70 transition-colors duration-150">
                            <td class="px-5 py-4 text-gray-400 text-xs">{{ $products->firstItem() + $loop->index }}</td>

                            <td class="px-5 py-4">
                                <span class="font-medium text-gray-900">{{ $p->name }}</span>
                                @if ($p->description)
                                    <p class="text-xs text-gray-400 mt-0.5">{{ \Illuminate\Support\Str::limit($p->description, 60) }}</p>
                                @endif
                            </td>

                            <td class="px-5 py-4 text-gray-800 font-medium">Rp {{ number_format($p->price, 0, ',', '.') }}</td>

                            <td class="px-5 py-4 text-center">
                                @if ($p->stock > 0)
                                    <span class="inline-flex items-center bg-gray-100 rounded-lg px-2.5 py-1 text-xs font-semibold text-gray-700">{{ $p->stock }}</span>
                                @else
                                    <span class="inline-flex items-center bg-red-50 rounded-lg px-2.5 py-1 text-xs font-semibold text-red-600">Habis</span>
                                @endif
                            </td>

                            <td class="px-5 py-4">
                                @if ($p->is_active)
                                    <span class="inline-flex items-center gap-1.5 bg-green-50 text-green-700 rounded-full px-3 py-1 text-xs font-medium">
                                        <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span>
                                        Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 bg-gray-100 text-gray-500 rounded-full px-3 py-1 text-xs font-medium">
                                        <span class="w-1.5 h-1.5 rounded-full bg-gray-400"></span>
                                        Nonaktif
                                    </span>
                                @endif
                            </td>

                            <td class="px-5 py-4">
                                <div class="flex justify-end items-center gap-2">
                                    <a href="{{ route('admin.dashboard', array_merge(request()->only('cari_produk'), ['edit_produk' => $p->id])) }}#produk"
                                       class="px-3 py-1.5 rounded-lg border border-gray-200 text-xs font-medium text-gray-600 hover:bg-gray-100 hover:text-gray-900 transition">
                                        Edit
                                    </a>

                                    <form method="POST" action="{{ route('admin.products.destroy', $p) }}"
                                          onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="px-3 py-1.5 rounded-lg border border-red-100 text-xs font-medium text-red-600 hover:bg-red-50 transition">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-16 text-center">
                                <p class="text-sm font-medium text-gray-700">
                                    {{ request()->filled('cari_produk') ? 'Produk tidak ditemukan' : 'Belum ada produk' }}
                                </p>
                                <p class="text-xs text-gray-400 mt-1">
                                    {{ request()->filled('cari_produk') ? 'Coba kata kunci lain.' : 'Tambahkan produk melalui formulir di bawah.' }}
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($products->hasPages())
            <div class="border-t border-gray-100 px-5 py-4">
                {{ $products->links() }}
            </div>
        @endif
    </div>

    {{-- FORM TAMBAH / EDIT --}}
    <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
            <div>
                <h2 class="text-base font-bold text-gray-900">{{ $editingProduk ? 'Edit Produk' : 'Tambah Produk Baru' }}</h2>
                <p class="text-xs text-gray-500 mt-1">
                    {{ $editingProduk ? 'Perbarui informasi produk.' : 'Isi informasi untuk menambahkan produk baru.' }}
                </p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-gray-100 flex items-center justify-center text-lg">
                {{ $editingProduk ? '✏️' : '＋' }}
            </div>
        </div>

        <div class="p-5">
            @if ($produkErr->any())
                <div class="mb-5 bg-red-50 border border-red-100 rounded-xl p-4 text-sm text-red-700">
                    <p class="font-semibold mb-1">Ada informasi yang perlu diperbaiki:</p>
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach ($produkErr->all() as $e)
                            <li>{{ $e }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST"
                  action="{{ $editingProduk ? route('admin.products.update', $editingProduk) : route('admin.products.store') }}">
                @csrf
                @if ($editingProduk)
                    @method('PUT')
                @endif

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-5 gap-y-4">
                    <label class="block sm:col-span-2">
                        <span class="text-xs font-semibold text-gray-700">Nama Produk</span>
                        <input type="text" name="name" required placeholder="Contoh: Pomade Water Based"
                               value="{{ old('name', $editingProduk->name ?? '') }}" class="{{ $inputClass }}">
                    </label>

                    <label class="block sm:col-span-2">
                        <span class="text-xs font-semibold text-gray-700">Deskripsi (opsional)</span>
                        <textarea name="description" rows="3" class="{{ $inputClass }}">{{ old('description', $editingProduk->description ?? '') }}</textarea>
                    </label>

                    <label class="block">
                        <span class="text-xs font-semibold text-gray-700">Harga (Rp)</span>
                        <input type="number" name="price" min="0" step="1" required placeholder="85000"
                               value="{{ old('price', $editingProduk ? (int) $editingProduk->price : '') }}" class="{{ $inputClass }}">
                    </label>

                    <label class="block">
                        <span class="text-xs font-semibold text-gray-700">Stok</span>
                        <input type="number" name="stock" min="0" step="1" required
                               value="{{ old('stock', $editingProduk->stock ?? 0) }}" class="{{ $inputClass }}">
                    </label>

                    <label class="flex items-center gap-3 border border-gray-200 rounded-xl px-4 h-[42px] cursor-pointer hover:bg-gray-50 transition">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" name="is_active" value="1"
                               @checked(old('is_active', $editingProduk ? $editingProduk->is_active : true))
                               class="w-4 h-4 rounded border-gray-300 text-black focus:ring-gray-400">
                        <span class="text-xs font-semibold text-gray-800">Produk Aktif</span>
                    </label>
                </div>

                <div class="flex flex-wrap items-center gap-2 mt-6 pt-5 border-t border-gray-100">
                    <button type="submit"
                            class="bg-gray-900 text-white text-xs font-semibold px-5 py-2.5 rounded-xl hover:bg-gray-700 transition">
                        {{ $editingProduk ? 'Simpan Perubahan' : 'Tambah Produk' }}
                    </button>

                    @if ($editingProduk)
                        <a href="{{ route('admin.dashboard') }}#produk"
                           class="border border-gray-200 text-gray-600 text-xs font-medium px-5 py-2.5 rounded-xl hover:bg-gray-50 transition">
                            Batal Edit
                        </a>
                    @else
                        <button type="reset"
                                class="border border-gray-200 text-gray-600 text-xs font-medium px-5 py-2.5 rounded-xl hover:bg-gray-50 transition">
                            Bersihkan Form
                        </button>
                    @endif
                </div>
            </form>
        </div>
    </div>
</div>
