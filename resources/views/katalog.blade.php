@php
    $categories = \App\Models\Categorie::orderBy('name')->get();
    $pesananSaya = \App\Models\Order::with('items')
        ->where('user_id', auth()->id())
        ->latest()
        ->get();
    $labelPesanan = \App\Http\Controllers\OrderController::STATUS;
    $badgePesanan = [
        'pending'   => 'border border-flame text-flame',
        'done'      => 'bg-flame text-snow',
        'cancelled' => 'bg-ink/10 text-mute line-through',
    ];
@endphp

<section id="tab-katalog" class="panel hidden">
    <div class="rise">
        <p class="eyebrow text-flame">Katalog</p>
        <h1 class="display mt-2 text-balance text-5xl md:text-7xl">Beli produk,<br><span class="text-flame">&rarr;</span> tanpa reservasi.</h1>
        <p class="mt-4 max-w-xl text-sm text-mute">Pilih produk perawatan, lalu checkout. Pembayaran dilakukan di kasir dan riwayat pesanan produk tampil di bawah.</p>
    </div>

    <form id="k-form" method="POST" action="{{ route('katalog.checkout') }}" class="mt-8">
        @csrf
        <div id="k-inputs"></div>

        @if ($categories->isNotEmpty() && $products->isNotEmpty())
            <div class="no-scrollbar mb-6 flex gap-2 overflow-x-auto pb-1" role="tablist" aria-label="Filter kategori produk">
                <button type="button" role="tab" data-k-filter="all" aria-selected="true"
                        class="k-kat-btn shrink-0 rounded-full bg-ink px-4 py-2 text-sm font-bold uppercase text-snow transition-colors">
                    Semua
                </button>
                @foreach ($categories as $cat)
                    <button type="button" role="tab" data-k-filter="{{ $cat->id }}" aria-selected="false"
                            class="k-kat-btn shrink-0 rounded-full bg-snow px-4 py-2 text-sm font-bold uppercase transition-colors hover:bg-ink/5">
                        {{ $cat->name }}
                    </button>
                @endforeach
            </div>
        @endif

        @if ($products->isEmpty())
            <p class="text-sm text-mute">Belum ada produk.</p>
        @else
            <div id="k-grid" class="grid grid-cols-2 gap-4 md:grid-cols-4">
                @foreach ($products as $p)
                    <div class="k-card overflow-hidden rounded-2xl bg-snow transition-shadow {{ $p->stock > 0 ? '' : 'opacity-60' }}"
                         data-id="{{ $p->id }}" data-kategori="{{ $p->categorie_id ?? '' }}" data-nama="{{ $p->name }}" data-harga="{{ $p->price }}" data-stok="{{ $p->stock }}">
                        <img src="{{ $p->imageUrl() }}" alt="{{ $p->name }}" class="aspect-square w-full object-cover">
                        <div class="p-4">
                            <p class="font-black uppercase leading-tight">{{ $p->name }}</p>
                            @if ($p->description)
                                <p class="mt-1 text-xs text-mute">{{ \Illuminate\Support\Str::limit($p->description, 60) }}</p>
                            @endif
                            <p class="mt-2 text-sm font-bold">Rp {{ number_format($p->price, 0, ',', '.') }}</p>

                            @if ($p->stock <= 0)
                                <span class="mt-2 inline-block rounded-full bg-ink px-2 py-0.5 text-[11px] font-bold uppercase text-snow">Habis</span>
                            @else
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
            <p id="k-kat-empty" class="hidden rounded-2xl bg-snow p-10 text-center text-sm text-mute">Belum ada produk di kategori ini.</p>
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

    {{-- PESANAN PRODUK SAYA --}}
    <div class="mt-14">
        <h2 class="display text-2xl md:text-3xl">Pesanan <span class="text-flame">produk saya.</span></h2>
        <ul class="mt-4 flex flex-col gap-3">
            @forelse ($pesananSaya as $o)
                @php $batalOrd = $o->status === 'cancelled'; @endphp
                <li class="grid grid-cols-[auto_1fr] items-center gap-4 rounded-2xl bg-snow p-4 md:grid-cols-[auto_1fr_auto_auto] md:gap-6 md:p-5">
                    <div class="w-16 rounded-xl py-2 text-center md:w-20 {{ $batalOrd ? 'bg-paper text-mute' : 'bg-ink text-snow' }}">
                        <span class="display block text-3xl">{{ $o->created_at?->format('d') }}</span>
                        <span class="eyebrow block {{ $batalOrd ? '' : 'text-flame' }}">{{ $o->created_at?->locale('id')->translatedFormat('M') }}</span>
                    </div>

                    <div class="min-w-0">
                        <p class="eyebrow text-mute">#ORD-{{ str_pad($o->id, 3, '0', STR_PAD_LEFT) }} · {{ $o->created_at?->format('H:i') }} WIB</p>
                        <h3 class="mt-1 font-black uppercase {{ $batalOrd ? 'text-mute' : '' }}">
                            {{ $o->items->map(fn ($it) => $it->product_name . ' ×' . $it->quantity)->implode(', ') }}
                        </h3>
                        <p class="mt-1 text-sm text-mute">Bayar di kasir</p>
                    </div>

                    <div class="col-span-2 flex items-center justify-between gap-2 md:col-span-1 md:flex-col md:items-end">
                        <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-bold uppercase tracking-wide {{ $badgePesanan[$o->status] ?? 'bg-ink/10 text-ink' }}">
                            {{ $labelPesanan[$o->status][0] ?? $o->status }}
                        </span>
                        <span class="font-bold">Rp {{ number_format($o->total, 0, ',', '.') }}</span>
                    </div>

                    <div class="col-span-2 flex justify-end gap-2 md:col-span-1">
                        @if ($o->status === 'pending')
                            <form method="POST" action="{{ route('katalog.batal', $o) }}" onsubmit="return confirm('Yakin batalkan pesanan ini?')">
                                @csrf @method('PATCH')
                                <button type="submit" class="rounded-full border border-ink/20 px-4 py-2 text-xs font-bold uppercase transition-colors hover:border-flame hover:text-flame">Batalkan</button>
                            </form>
                        @endif
                    </div>
                </li>
            @empty
                <li class="rounded-2xl bg-snow p-10 text-center text-mute">Belum ada pesanan produk.</li>
            @endforelse
        </ul>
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

    document.querySelectorAll('.k-kat-btn').forEach(btn => btn.addEventListener('click', () => {
        const f = btn.dataset.kFilter;
        document.querySelectorAll('.k-kat-btn').forEach(t => {
            const on = t === btn;
            t.setAttribute('aria-selected', on ? 'true' : 'false');
            t.className = 'k-kat-btn shrink-0 rounded-full px-4 py-2 text-sm font-bold uppercase transition-colors ' + (on ? 'bg-ink text-snow' : 'bg-snow hover:bg-ink/5');
        });
        let visible = 0;
        document.querySelectorAll('.k-card').forEach(card => {
            const show = f === 'all' || card.dataset.kategori === f;
            card.classList.toggle('hidden', !show);
            if (show) visible++;
        });
        const empty = $('k-kat-empty');
        if (empty) empty.classList.toggle('hidden', visible > 0);
    }));

    render();
})();
</script>
@endpush
