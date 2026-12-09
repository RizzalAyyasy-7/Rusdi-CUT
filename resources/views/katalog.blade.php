@php
    $pesananSaya = \App\Models\Order::with('items')
        ->where('user_id', auth()->id())
        ->latest()
        ->get();

    $labelPesanan = \App\Http\Controllers\OrderController::STATUS;
    $badgePesanan = ['pending' => 'bg-ink/10 text-ink', 'done' => 'bg-ink text-snow', 'cancelled' => 'bg-red-100 text-red-700'];
@endphp

<section id="tab-katalog" class="panel hidden">
    <div class="rise">
        <p class="eyebrow text-flame">Katalog</p>
        <h1 class="display mt-2 text-balance text-5xl md:text-7xl">Beli produk,<br><span class="text-flame">&rarr;</span> tanpa reservasi.</h1>
        <p class="mt-4 max-w-xl text-sm text-mute">Pilih produk perawatan, lalu checkout. Pembayaran dilakukan di kasir.</p>
    </div>

    @if (session('error_katalog'))
        <div class="mt-8 rounded-2xl bg-red-100 px-4 py-3 text-sm font-semibold text-red-700">{{ session('error_katalog') }}</div>
    @endif

    <form id="k-form" method="POST" action="{{ route('katalog.checkout') }}" class="mt-10">
        @csrf
        <div id="k-inputs"></div>

        @if ($products->isEmpty())
            <p class="text-sm text-mute">Belum ada produk.</p>
        @else
            <div class="grid grid-cols-2 gap-4 md:grid-cols-4">
                @foreach ($products as $p)
                    <div class="k-card overflow-hidden rounded-2xl bg-snow transition-shadow {{ $p->stock > 0 ? '' : 'opacity-60' }}"
                         data-id="{{ $p->id }}" data-nama="{{ $p->name }}" data-harga="{{ $p->price }}" data-stok="{{ $p->stock }}">
                        <img src="{{ asset('img/prod-' . ((($p->id - 1) % 4) + 1) . '.png') }}" alt="{{ $p->name }}" class="aspect-square w-full object-cover">
                        <div class="p-4">
                            <p class="font-black uppercase leading-tight">{{ $p->name }}</p>
                            @if ($p->description)
                                <p class="mt-1 text-xs text-mute">{{ \Illuminate\Support\Str::limit($p->description, 60) }}</p>
                            @endif
                            <p class="mt-2 text-sm font-bold">Rp {{ number_format($p->price, 0, ',', '.') }}</p>

                            @if ($p->stock <= 0)
                                <span class="mt-2 inline-block rounded-full bg-ink px-2 py-0.5 text-[11px] font-bold uppercase text-snow">Habis</span>
                            @else
                                <p class="mt-1 text-xs text-mute">Stok: {{ $p->stock }}</p>
                                <div class="mt-3 flex items-center justify-between rounded-full bg-paper p-1">
                                    <button type="button" class="k-kurang grid h-8 w-8 place-items-center rounded-full bg-snow font-black" aria-label="Kurangi {{ $p->name }}">-</button>
                                    <span class="k-qty text-sm font-black">0</span>
                                    <button type="button" class="k-tambah grid h-8 w-8 place-items-center rounded-full bg-snow font-black" aria-label="Tambah {{ $p->name }}">+</button>
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        <div class="mt-8 flex flex-wrap items-center justify-between gap-4 rounded-3xl bg-ink p-6 text-snow">
            <div>
                <p class="eyebrow text-snow/60">Keranjang</p>
                <p id="k-ringkas" class="mt-1 font-bold">Keranjang masih kosong</p>
            </div>
            <button type="button" id="k-checkout" disabled
                    class="rounded-full bg-flame px-6 py-3 text-sm font-bold uppercase tracking-wide text-snow transition-colors hover:bg-snow hover:text-ink disabled:cursor-not-allowed disabled:opacity-40">Checkout</button>
        </div>
    </form>

    {{-- MODAL KONFIRMASI CHECKOUT --}}
    <div id="k-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="k-modal-judul">
        <div id="k-modal-bg" class="absolute inset-0 bg-ink/60"></div>
        <div class="relative max-h-full w-full max-w-lg overflow-y-auto rounded-3xl bg-paper p-6 shadow-2xl">
            <h2 id="k-modal-judul" class="display text-3xl">Konfirmasi<br><span class="text-flame">pesanan.</span></h2>
            <p class="mt-2 text-sm text-mute">Periksa kembali pesananmu sebelum checkout.</p>

            <div class="mt-5 rounded-2xl bg-snow p-5">
                <div id="k-daftar" class="divide-y divide-ink/10 text-sm"></div>
                <div class="mt-3 flex items-center justify-between rounded-xl bg-paper px-3 py-3">
                    <span class="font-bold">Total</span>
                    <span id="k-total" class="text-lg font-black"></span>
                </div>
                <p class="mt-4 rounded-xl bg-paper p-3 text-xs leading-relaxed text-mute">Pembayaran: bayar di kasir.</p>
            </div>

            <div class="mt-5 flex items-center justify-between gap-3">
                <button type="button" id="k-batal" class="rounded-full border border-ink/20 px-5 py-2.5 text-sm font-bold uppercase tracking-wide hover:border-ink">Ubah</button>
                <button type="button" id="k-konfirmasi" class="rounded-full bg-ink px-6 py-2.5 text-sm font-bold uppercase tracking-wide text-snow hover:bg-flame disabled:opacity-60">Konfirmasi pesanan</button>
            </div>
        </div>
    </div>

    {{-- PESANAN SAYA --}}
    <div class="mt-16">
        <h2 class="display mb-4 text-2xl">Pesanan produk saya</h2>

        <div class="overflow-x-auto rounded-3xl bg-snow">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-ink/10 text-xs uppercase tracking-wider text-mute">
                    <tr>
                        @foreach (['No', 'ID Pesanan', 'Produk', 'Total', 'Tanggal', 'Status', 'Aksi'] as $h)
                            <th class="px-5 py-4 font-semibold">{{ $h }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody class="divide-y divide-ink/10">
                    @forelse ($pesananSaya as $o)
                        <tr>
                            <td class="px-5 py-4 text-mute">{{ $loop->iteration }}</td>
                            <td class="whitespace-nowrap px-5 py-4 font-bold">#ORD-{{ str_pad($o->id, 3, '0', STR_PAD_LEFT) }}</td>
                            <td class="min-w-[160px] px-5 py-4 text-xs">
                                @foreach ($o->items as $item)
                                    <p class="leading-5">{{ $item->product_name }} <span class="text-mute">&times;{{ $item->quantity }}</span></p>
                                @endforeach
                            </td>
                            <td class="whitespace-nowrap px-5 py-4 font-bold">Rp {{ number_format($o->total, 0, ',', '.') }}</td>
                            <td class="whitespace-nowrap px-5 py-4">{{ $o->created_at?->locale('id')->translatedFormat('d F Y, H:i') }}</td>
                            <td class="px-5 py-4">
                                <span class="whitespace-nowrap rounded-full px-3 py-1 text-xs font-bold {{ $badgePesanan[$o->status] ?? $badgePesanan['pending'] }}">{{ $labelPesanan[$o->status][0] ?? $o->status }}</span>
                            </td>
                            <td class="whitespace-nowrap px-5 py-4">
                                @if ($o->status === 'pending')
                                    <form method="POST" action="{{ route('katalog.batal', $o) }}" onsubmit="return confirm('Yakin batalkan pesanan ini?')">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="font-bold text-red-600 underline">Batal</button>
                                    </form>
                                @else
                                    <span class="text-mute">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-5 py-12 text-center text-mute">Belum ada pesanan produk.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</section>

@push('scripts')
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

    document.querySelectorAll('.k-card').forEach(kartu => {
        const stok = Number(kartu.dataset.stok);
        const qtyEl = kartu.querySelector('.k-qty');
        if (!qtyEl || stok <= 0) return;

        const atur = n => {
            n = Math.max(0, Math.min(stok, n));
            qtyEl.textContent = String(n);
            kartu.classList.toggle('ring-4', n > 0);
            kartu.classList.toggle('ring-flame', n > 0);

            if (n > 0) {
                keranjang.set(kartu.dataset.id, { id: kartu.dataset.id, nama: kartu.dataset.nama, harga: kartu.dataset.harga, qty: n });
            } else {
                keranjang.delete(kartu.dataset.id);
            }
            render();
        };

        kartu.querySelector('.k-tambah').addEventListener('click', () => atur(Number(qtyEl.textContent) + 1));
        kartu.querySelector('.k-kurang').addEventListener('click', () => atur(Number(qtyEl.textContent) - 1));
    });

    const modal = $('k-modal');
    const buka = () => { modal.classList.remove('hidden'); modal.classList.add('flex'); document.body.classList.add('overflow-hidden'); $('k-konfirmasi').focus(); };
    const tutup = () => { modal.classList.add('hidden'); modal.classList.remove('flex'); document.body.classList.remove('overflow-hidden'); };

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
            kanan.className = 'font-bold';
            kanan.textContent = rupiah(subtotal);

            div.append(kiri, kanan);
            return div;
        });

        $('k-daftar').replaceChildren(...baris);
        $('k-total').textContent = rupiah(total);
        buka();
    });

    $('k-batal').addEventListener('click', tutup);
    $('k-modal-bg').addEventListener('click', tutup);
    document.addEventListener('keydown', e => { if (e.key === 'Escape' && !modal.classList.contains('hidden')) tutup(); });

    $('k-konfirmasi').addEventListener('click', () => {
        $('k-konfirmasi').disabled = true;
        $('k-konfirmasi').textContent = 'Memproses...';
        $('k-form').submit();
    });

    // kembali lewat tombol back browser: reset tombol dan tutup modal
    addEventListener('pageshow', () => {
        $('k-konfirmasi').disabled = false;
        $('k-konfirmasi').textContent = 'Konfirmasi pesanan';
        tutup();
    });

    render();
})();
</script>
@endpush
