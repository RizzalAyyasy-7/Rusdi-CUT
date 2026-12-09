<div class="rise">
    <p class="eyebrow text-flame">Reservasi</p>
    <h1 class="display mt-2 text-balance text-5xl md:text-7xl">Pilih barber,<br><span class="text-flame">&rarr;</span> tanggal &amp; jam.</h1>
</div>

<form id="form-reservasi" method="POST" action="{{ route('reservasi.store') }}" data-pelanggan="{{ auth()->user()->name ?? '' }}" data-biaya="{{ $biaya ?? '' }}" class="mt-10 space-y-12">
    @csrf
    <input type="hidden" name="barber_id" id="r-barber">
    <input type="hidden" name="time_slot" id="r-jam">
    <div id="r-product-inputs"></div>

    <div>
        <div class="mb-4 flex items-center justify-between"><h2 class="display text-2xl">1. Barber</h2><span id="r-terpilih" class="text-xs font-semibold text-flame"></span></div>
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            @forelse ($barbers as $b)
                <article class="overflow-hidden rounded-2xl bg-snow transition-shadow">
                    <div class="aspect-[4/3] bg-ink/10"><img src="{{ asset('img/barber-' . ((($b->id - 1) % 3) + 1) . '.png') }}" alt="Barber {{ $b->name }}" class="h-full w-full object-cover object-top"></div>
                    <div class="p-4">
                        <h3 class="font-black uppercase leading-tight">{{ $b->name }}</h3>
                        <p class="text-sm text-mute">{{ $b->specialization }}</p>
                        <button type="button" data-id="{{ $b->id }}" data-nama="{{ $b->name }}" data-spesialisasi="{{ $b->specialization }}" class="pilih-barber mt-3 w-full rounded-full bg-ink py-2.5 text-sm font-bold uppercase tracking-wide text-snow transition-colors hover:bg-flame">Pilih barber</button>
                    </div>
                </article>
            @empty
                <p class="text-sm text-mute">Belum ada barber yang tersedia.</p>
            @endforelse
        </div>
    </div>

    <div>
        <h2 class="display mb-4 text-2xl">2. Tanggal &amp; jam</h2>
        <label class="block max-w-xs text-sm font-semibold">Pilih tanggal
            <input type="date" name="reservation_date" id="r-tanggal" min="{{ $hariIni }}" required class="field mt-2">
        </label>
        <p id="r-tgl-info" class="mt-3 text-xs text-mute">Pilih barber untuk melihat tanggal yang punya jadwal.</p>
        <div id="r-tgl-chip" class="mt-2 flex flex-wrap gap-2"></div>
        <div class="mt-8 flex items-center justify-between"><h3 class="eyebrow">Jam tersedia</h3><span id="r-jam-info" class="text-xs font-semibold text-flame"></span></div>
        <div id="r-slots" class="mt-3 grid grid-cols-2 gap-2 sm:grid-cols-5"><p class="col-span-full text-sm text-mute">Pilih barber dan tanggal dulu.</p></div>
    </div>

    <div class="mt-16">
    <h2 class="display mb-1 text-2xl">3. Tambah produk</h2>
    <p class="mb-4 text-sm text-mute">Opsional. Produk dibayar di kasir bersama reservasi.</p>
    @if ($products->isEmpty())
        <p class="text-sm text-mute">Belum ada produk.</p>
    @else
        <div class="grid grid-cols-2 gap-4 md:grid-cols-4">
            @foreach ($products as $p)
                <div class="produk-card overflow-hidden rounded-2xl bg-snow transition-shadow {{ $p->stock > 0 ? '' : 'opacity-60' }}"
                     data-id="{{ $p->id }}" data-nama="{{ $p->name }}" data-harga="{{ $p->price }}" data-stok="{{ $p->stock }}">
                    <img src="{{ asset('img/prod-' . ((($p->id - 1) % 4) + 1) . '.png') }}" alt="{{ $p->name }}" class="aspect-square w-full object-cover">
                    <div class="p-4">
                        <p class="font-black uppercase leading-tight">{{ $p->name }}</p>
                        <p class="mt-1 text-sm text-mute">Rp {{ number_format($p->price, 0, ',', '.') }}</p>
                        @if ($p->stock <= 0)
                            <span class="mt-2 inline-block rounded-full bg-ink px-2 py-0.5 text-[11px] font-bold uppercase text-snow">Habis</span>
                        @else
                            <p class="mt-1 text-xs text-mute">Stok: {{ $p->stock }}</p>
                            <button type="button" class="produk-toggle mt-3 w-full rounded-full bg-ink py-2.5 text-xs font-bold uppercase tracking-wide text-snow transition-colors hover:bg-flame">Tambah</button>
                            <div class="produk-kontrol mt-3 hidden items-center justify-between rounded-full bg-paper p-1">
                                <button type="button" class="produk-kurang grid h-8 w-8 place-items-center rounded-full bg-snow font-black" aria-label="Kurangi {{ $p->name }}">-</button>
                                <span class="produk-qty text-sm font-black">1</span>
                                <button type="button" class="produk-tambah grid h-8 w-8 place-items-center rounded-full bg-snow font-black" aria-label="Tambah {{ $p->name }}">+</button>
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

    <div class="flex flex-wrap items-center justify-between gap-4 rounded-3xl bg-ink p-6 text-snow">
        <div><p class="eyebrow text-snow/60">Ringkasan sementara</p><p id="r-ringkas" class="mt-1 font-bold">Belum ada pilihan</p></div>
        <button type="submit" id="r-lanjut" disabled class="rounded-full bg-flame px-6 py-3 text-sm font-bold uppercase tracking-wide text-snow transition-colors hover:bg-snow hover:text-ink disabled:cursor-not-allowed disabled:opacity-40">Lanjut ke konfirmasi</button>
    </div>
</form>



@push('scripts')
<script>
(() => {
    const jadwal = @json($jadwal), urlSlots = @json(route('reservasi.slots')), $ = id => document.getElementById(id);
    const SLOT = 'rounded-xl bg-snow py-3 text-sm font-bold hover:bg-ink hover:text-snow', PILIH = 'rounded-xl bg-flame py-3 text-sm font-bold text-snow',
          PENUH = 'rounded-xl bg-ink/10 py-3 text-sm text-mute line-through cursor-not-allowed', CHIP = 'rounded-full border border-ink/20 bg-snow px-3 py-1 text-xs font-semibold hover:border-ink';
    let namaBarber = '', permintaan = 0;
    const produkDipilih = new Map();
    const rupiah = n => 'Rp ' + new Intl.NumberFormat('id-ID').format(Number(n) || 0);
    const tglPanjang = t => new Date(t + 'T00:00:00Z').toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric', timeZone: 'UTC' });
    const tglPendek = t => new Date(t + 'T00:00:00Z').toLocaleDateString('id-ID', { weekday: 'short', day: 'numeric', month: 'short', timeZone: 'UTC' });

    function pesanSlot(teks) { const p = document.createElement('p'); p.className = 'col-span-full text-sm text-mute'; p.textContent = teks; $('r-slots').replaceChildren(p); }
    function ringkasan() {
        const ok = $('r-barber').value && $('r-tanggal').value && $('r-jam').value;
        let teks = ok ? namaBarber + ' • ' + tglPanjang($('r-tanggal').value) + ' • ' + $('r-jam').value + ' WIB' : 'Belum ada pilihan';
        if (produkDipilih.size) {
            let total = 0; produkDipilih.forEach(p => { total += Number(p.harga) * p.qty; });
            teks += ' • ' + produkDipilih.size + ' produk (' + rupiah(total) + ')';
        }
        $('r-ringkas').textContent = teks;
        $('r-lanjut').disabled = !ok;
    }
    function pilihJam(jam) {
        $('r-jam').value = jam; $('r-jam-info').textContent = 'Jam: ' + jam + ' WIB';
        $('r-slots').querySelectorAll('button').forEach(b => { if (!b.disabled) b.className = b.dataset.jam === jam ? PILIH : SLOT; });
        ringkasan();
    }
    function tampilSlot(daftar) {
        if (!daftar.length) return pesanSlot('Barber ini tidak punya jadwal di tanggal tersebut.');
        $('r-slots').replaceChildren(...daftar.map(s => {
            const b = document.createElement('button'); b.type = 'button'; b.textContent = s.time; b.dataset.jam = s.time;
            if (s.available) { b.className = SLOT; b.addEventListener('click', () => pilihJam(s.time)); }
            else { b.disabled = true; b.title = 'Sudah dipesan'; b.className = PENUH; }
            return b;
        }));
    }
    async function muatSlot() {
        $('r-jam').value = ''; $('r-jam-info').textContent = ''; ringkasan();
        const barber = $('r-barber').value, tanggal = $('r-tanggal').value;
        if (!barber) return pesanSlot('Pilih barber dulu.');
        if (!tanggal) return pesanSlot('Pilih tanggal dulu.');
        const id = ++permintaan; pesanSlot('Memuat jam...');
        try {
            const res = await fetch(urlSlots + '?barber_id=' + encodeURIComponent(barber) + '&date=' + encodeURIComponent(tanggal), { headers: { Accept: 'application/json' }, credentials: 'same-origin' });
            if (!res.ok) throw new Error('gagal');
            const data = await res.json(); if (id === permintaan) tampilSlot(data);
        } catch (e) { if (id === permintaan) pesanSlot('Gagal memuat jam, coba lagi.'); }
    }
    function tampilTanggal(idBarber) {
        const daftar = jadwal[idBarber] || [];
        $('r-tgl-info').textContent = daftar.length ? 'Tanggal yang punya jadwal (klik untuk memilih):' : 'Barber ini belum punya jadwal mendatang.';
        $('r-tgl-chip').replaceChildren(...daftar.slice(0, 14).map(t => {
            const b = document.createElement('button'); b.type = 'button'; b.className = CHIP; b.textContent = tglPendek(t);
            b.addEventListener('click', () => { $('r-tanggal').value = t; muatSlot(); }); return b;
        }));
    }
    document.querySelectorAll('.pilih-barber').forEach(btn => btn.addEventListener('click', () => {
        document.querySelectorAll('.pilih-barber').forEach(x => {
            const aktif = x === btn; x.textContent = aktif ? 'Terpilih' : 'Pilih barber';
            x.classList.toggle('bg-flame', aktif); x.classList.toggle('bg-ink', !aktif);
            x.closest('article').classList.toggle('ring-4', aktif); x.closest('article').classList.toggle('ring-flame', aktif);
        });
        $('r-barber').value = btn.dataset.id; namaBarber = btn.dataset.nama;
        const f = $('form-reservasi'); f.dataset.barberNama = namaBarber; f.dataset.barberSpesialisasi = btn.dataset.spesialisasi || '';
        $('r-terpilih').textContent = 'Terpilih: ' + namaBarber;
        tampilTanggal(btn.dataset.id); muatSlot();
    }));
    $('r-tanggal').addEventListener('change', muatSlot);

    function perbaruiProduk() {
        const wadah = $('r-product-inputs'), f = $('form-reservasi'), daftar = []; let total = 0;
        wadah.replaceChildren();
        produkDipilih.forEach(p => {
            [['product_ids[]', p.id], ['quantities[]', p.qty]].forEach(([nama, nilai]) => {
                const i = document.createElement('input'); i.type = 'hidden'; i.name = nama; i.value = nilai; wadah.appendChild(i);
            });
            daftar.push(p.qty + 'x ' + p.nama); total += Number(p.harga) * p.qty;
        });
        f.dataset.produk = daftar.join(', '); f.dataset.totalProduk = total ? String(total) : '';
        ringkasan();
    }
    document.querySelectorAll('.produk-card').forEach(kartu => {
        const stok = Number(kartu.dataset.stok), qtyEl = kartu.querySelector('.produk-qty');
        if (!qtyEl || stok <= 0) return;
        const atur = n => {
            n = Math.max(0, Math.min(stok, n));
            qtyEl.textContent = String(n);
            const kontrol = kartu.querySelector('.produk-kontrol');
            kontrol.classList.toggle('hidden', n === 0); kontrol.classList.toggle('flex', n > 0);
            kartu.querySelector('.produk-toggle').classList.toggle('hidden', n > 0);
            kartu.classList.toggle('ring-4', n > 0); kartu.classList.toggle('ring-flame', n > 0);
            if (n > 0) produkDipilih.set(kartu.dataset.id, { id: kartu.dataset.id, nama: kartu.dataset.nama, harga: kartu.dataset.harga, qty: n });
            else produkDipilih.delete(kartu.dataset.id);
            perbaruiProduk();
        };
        kartu.querySelector('.produk-toggle').addEventListener('click', () => atur(1));
        kartu.querySelector('.produk-tambah').addEventListener('click', () => atur(Number(qtyEl.textContent) + 1));
        kartu.querySelector('.produk-kurang').addEventListener('click', () => atur(Number(qtyEl.textContent) - 1));
    });
    ringkasan();
})();
</script>
@endpush
