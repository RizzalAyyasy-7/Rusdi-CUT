@php
    $pesananSaya = \App\Models\Order::with('items')
        ->where('user_id', auth()->id())
        ->latest()
        ->get();

    $statusPesanan = \App\Http\Controllers\OrderController::STATUS;
@endphp

<section id="tab-katalog" class="hidden">
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-textPrimary tracking-tight">Katalog Produk</h1>
        <p class="text-sm text-textMuted mt-1">Beli produk perawatan langsung tanpa reservasi. Pembayaran di kasir.</p>
    </div>

    <hr class="border-gray-200 mb-8" />

    @if (session('error_katalog'))
        <div class="mb-6 px-4 py-3 rounded-md bg-red-50 border border-red-200 text-sm text-red-700">{{ session('error_katalog') }}</div>
    @endif

    <form id="k-form" method="POST" action="{{ route('katalog.checkout') }}">
        @csrf
        <div id="k-inputs"></div>

        @if ($products->isEmpty())
            <p class="text-sm text-textMuted">Belum ada produk.</p>
        @else
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
                @foreach ($products as $produk)
                    <div class="item-katalog flex flex-col rounded-md bg-white p-4 shadow-sm {{ $produk->stock > 0 ? '' : 'opacity-60' }}"
                         data-id="{{ $produk->id }}" data-nama="{{ $produk->name }}"
                         data-harga="{{ $produk->price }}" data-stok="{{ $produk->stock }}">
                        <p class="text-sm font-semibold">{{ $produk->name }}</p>
                        @if ($produk->description)
                            <p class="mt-1 text-xs text-textMuted">{{ \Illuminate\Support\Str::limit($produk->description, 70) }}</p>
                        @endif
                        <p class="mt-2 text-sm font-semibold text-textPrimary">Rp {{ number_format($produk->price, 0, ',', '.') }}</p>

                        @if ($produk->stock <= 0)
                            <span class="mt-2 inline-block self-start rounded bg-gray-200 px-2 py-0.5 text-[11px] text-gray-600">Habis</span>
                        @else
                            <p class="mt-1 text-xs text-textMuted">Stok: {{ $produk->stock }}</p>
                            <div class="mt-auto pt-4">
                                <div class="flex items-center justify-between rounded bg-gray-100 p-2">
                                    <button type="button" class="k-kurang h-7 w-7 rounded bg-white text-sm font-bold" aria-label="Kurangi {{ $produk->name }}">-</button>
                                    <span class="k-qty text-sm font-semibold">0</span>
                                    <button type="button" class="k-tambah h-7 w-7 rounded bg-white text-sm font-bold" aria-label="Tambah {{ $produk->name }}">+</button>
                                </div>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif

        <div class="mt-8 flex flex-wrap items-center justify-between gap-4 rounded-sm bg-gray-100 px-5 py-4">
            <div>
                <p class="text-xs uppercase tracking-wider text-textMuted">Keranjang</p>
                <p id="k-ringkas" class="mt-1 text-sm font-semibold">Keranjang masih kosong</p>
            </div>
            <button type="button" id="k-checkout" disabled
                    class="rounded-sm bg-black px-6 py-3 text-sm font-medium text-white disabled:cursor-not-allowed disabled:opacity-40">Checkout</button>
        </div>
    </form>

    {{-- MODAL KONFIRMASI CHECKOUT --}}
    <div id="k-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4" role="dialog" aria-modal="true">
        <div class="relative max-h-[90vh] w-full max-w-md overflow-y-auto rounded-lg bg-white p-6 shadow-lg">
            <h2 class="text-base font-bold text-textPrimary">Konfirmasi Pesanan</h2>
            <p class="mt-1 text-xs text-textMuted">Periksa kembali pesanan Anda sebelum checkout.</p>

            <div id="k-daftar" class="mt-5 divide-y divide-gray-100 text-sm"></div>

            <div class="mt-4 flex items-center justify-between rounded bg-gray-100 px-3 py-3">
                <span class="text-sm font-semibold">Total</span>
                <span id="k-total" class="text-lg font-semibold"></span>
            </div>

            <p class="mt-3 text-xs text-textMuted">Status pembayaran: Bayar di Kasir (Offline).</p>

            <div class="mt-5 flex justify-end gap-2 text-sm font-medium">
                <button type="button" id="k-batal" class="rounded-md bg-gray-100 px-4 py-2">Batal</button>
                <button type="button" id="k-konfirmasi" class="rounded-md bg-black px-4 py-2 text-white disabled:opacity-40">Konfirmasi Pesanan</button>
            </div>
        </div>
    </div>

    {{-- PESANAN SAYA --}}
    <div class="mt-12">
        <h2 class="text-base font-bold text-textPrimary">Pesanan Produk Saya</h2>
        <p class="text-xs text-textMuted mt-1">Riwayat pembelian produk tanpa reservasi.</p>

        <div class="mt-4 bg-white border border-gray-200 rounded-lg shadow-sm overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 border-b border-gray-200 text-xs uppercase tracking-wider text-textSecondary">
                    <tr>
                        <th class="px-5 py-3 font-semibold">No</th>
                        <th class="px-5 py-3 font-semibold">ID Pesanan</th>
                        <th class="px-5 py-3 font-semibold">Produk</th>
                        <th class="px-5 py-3 font-semibold">Total</th>
                        <th class="px-5 py-3 font-semibold">Tanggal</th>
                        <th class="px-5 py-3 font-semibold">Status</th>
                        <th class="px-5 py-3 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($pesananSaya as $o)
                        @php
                            [$label, $badge] = $statusPesanan[$o->status] ?? [$o->status, 'bg-gray-200 text-gray-800'];
                        @endphp
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-5 py-4 text-textMuted">{{ $loop->iteration }}</td>
                            <td class="px-5 py-4 font-medium whitespace-nowrap">#ORD-{{ str_pad($o->id, 3, '0', STR_PAD_LEFT) }}</td>
                            <td class="px-5 py-4 min-w-[160px] max-w-[240px]">
                                @foreach ($o->items as $item)
                                    <p class="text-xs text-textSecondary leading-5">
                                        {{ $item->product_name }} <span class="text-textMuted">&times;{{ $item->quantity }}</span>
                                    </p>
                                @endforeach
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap font-medium">Rp {{ number_format($o->total, 0, ',', '.') }}</td>
                            <td class="px-5 py-4 whitespace-nowrap text-textSecondary">{{ $o->created_at?->locale('id')->translatedFormat('d F Y, H:i') }}</td>
                            <td class="px-5 py-4">
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold whitespace-nowrap {{ $badge }}">{{ $label }}</span>
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex justify-end whitespace-nowrap">
                                    @if ($o->status === 'pending')
                                        <form method="POST" action="{{ route('katalog.batal', $o) }}" onsubmit="return confirm('Yakin batalkan pesanan ini?')">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="underline text-red-600">Batal</button>
                                        </form>
                                    @else
                                        <span class="text-textMuted">-</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-10 text-center text-textMuted">Belum ada pesanan produk.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script>
    (() => {
        const $ = id => document.getElementById(id);
        const rupiah = n => 'Rp ' + new Intl.NumberFormat('id-ID').format(Number(n) || 0);
        const keranjang = new Map();

        function render() {
            const wadah = $('k-inputs');
            wadah.replaceChildren();

            let jumlahBarang = 0, total = 0;
            keranjang.forEach(p => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'items[' + p.id + ']';
                input.value = p.qty;
                wadah.appendChild(input);

                jumlahBarang += p.qty;
                total += Number(p.harga) * p.qty;
            });

            $('k-ringkas').textContent = keranjang.size
                ? jumlahBarang + ' barang • ' + rupiah(total)
                : 'Keranjang masih kosong';
            $('k-checkout').disabled = keranjang.size === 0;
        }

        document.querySelectorAll('.item-katalog').forEach(kartu => {
            const stok = Number(kartu.dataset.stok);
            const qtyEl = kartu.querySelector('.k-qty');
            if (!qtyEl || stok <= 0) return;

            const atur = n => {
                n = Math.max(0, Math.min(stok, n));
                qtyEl.textContent = String(n);
                kartu.classList.toggle('ring-2', n > 0);
                kartu.classList.toggle('ring-black', n > 0);

                if (n > 0) {
                    keranjang.set(kartu.dataset.id, {
                        id: kartu.dataset.id,
                        nama: kartu.dataset.nama,
                        harga: kartu.dataset.harga,
                        qty: n,
                    });
                } else {
                    keranjang.delete(kartu.dataset.id);
                }
                render();
            };

            kartu.querySelector('.k-tambah').addEventListener('click', () => atur(Number(qtyEl.textContent) + 1));
            kartu.querySelector('.k-kurang').addEventListener('click', () => atur(Number(qtyEl.textContent) - 1));
        });

        const modal = $('k-modal');
        const buka = () => { modal.classList.remove('hidden'); modal.classList.add('flex'); };
        const tutup = () => { modal.classList.add('hidden'); modal.classList.remove('flex'); };

        $('k-checkout').addEventListener('click', () => {
            if (!keranjang.size) return;

            let total = 0;
            const baris = [...keranjang.values()].map(p => {
                const subtotal = Number(p.harga) * p.qty;
                total += subtotal;

                const div = document.createElement('div');
                div.className = 'flex items-center justify-between gap-4 py-2';

                const kiri = document.createElement('span');
                kiri.textContent = p.nama + ' ×' + p.qty;

                const kanan = document.createElement('span');
                kanan.className = 'font-medium';
                kanan.textContent = rupiah(subtotal);

                div.append(kiri, kanan);
                return div;
            });

            $('k-daftar').replaceChildren(...baris);
            $('k-total').textContent = rupiah(total);
            buka();
        });

        $('k-batal').addEventListener('click', tutup);
        modal.addEventListener('click', e => { if (e.target === modal) tutup(); });

        $('k-konfirmasi').addEventListener('click', () => {
            $('k-konfirmasi').disabled = true;
            $('k-form').submit();
        });

        render();
    })();
    </script>
</section>
