<div>
    @if (session('error_pelanggan'))
        <div class="mb-6 px-4 py-3 rounded-md bg-red-50 border border-red-200 text-sm text-red-700">{{ session('error_pelanggan') }}</div>
    @endif

    <form id="form-reservasi" method="POST" action="{{ route('reservasi.store') }}"
          data-pelanggan="{{ auth()->user()->name ?? '' }}" data-biaya="{{ $biaya ?? '' }}" class="space-y-10">
        @csrf
        <input type="hidden" name="barber_id" id="r-barber">
        <input type="hidden" name="time_slot" id="r-jam">

        <div>
            <div class="flex items-center justify-between mb-4">
                <h2 class="font-semibold">1. Pilih Barber / Kapster</h2>
                <span id="r-terpilih" class="text-xs text-textMuted"></span>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                @forelse ($barbers as $barber)
                    @php
                        $inisial = collect(preg_split('/\s+/', trim($barber->name)))
                            ->take(2)
                            ->map(fn ($kata) => mb_strtoupper(mb_substr($kata, 0, 1)))
                            ->implode('');
                    @endphp
                    <div class="bg-white rounded-md p-4 text-center shadow-sm">
                        <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-gray-200 text-sm font-semibold text-gray-600">{{ $inisial }}</div>
                        <p class="font-semibold">{{ $barber->name }}</p>
                        <p class="text-xs text-textMuted">{{ $barber->specialization }}</p>
                        <button type="button" data-id="{{ $barber->id }}" data-nama="{{ $barber->name }}" data-spesialisasi="{{ $barber->specialization }}"
                                class="pilih-barber mt-3 w-full rounded-sm bg-gray-200 py-2 text-sm font-medium">Pilih Barber</button>
                    </div>
                @empty
                    <p class="text-sm text-textMuted">Belum ada barber yang tersedia.</p>
                @endforelse
            </div>
        </div>

        <div>
            <h2 class="font-semibold mb-4">2. Pilih Tanggal &amp; Waktu</h2>

            <label class="block text-sm">Pilih Tanggal
                <input type="date" name="reservation_date" id="r-tanggal" min="{{ $hariIni }}" required
                       class="mt-2 block w-full max-w-xs rounded-sm bg-white px-4 py-2.5 text-sm outline-none focus:ring-1 focus:ring-black">
            </label>
            <p id="r-tgl-info" class="mt-2 text-xs text-textMuted">Pilih barber untuk melihat tanggal yang punya jadwal.</p>
            <div id="r-tgl-chip" class="mt-2 flex flex-wrap gap-2"></div>

            <div class="mt-6 flex items-center justify-between">
                <h3 class="text-sm">Pilihan Jam Tersedia</h3>
                <span id="r-jam-info" class="text-xs text-textMuted"></span>
            </div>
            <div id="r-slots" class="mt-3 grid grid-cols-2 sm:grid-cols-5 gap-2">
                <p class="col-span-full text-sm text-textMuted">Pilih barber dan tanggal dulu.</p>
            </div>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-4 rounded-sm bg-gray-100 px-5 py-4">
            <div>
                <p class="text-xs uppercase tracking-wider text-textMuted">Ringkasan Sementara</p>
                <p id="r-ringkas" class="mt-1 text-sm font-semibold">Belum ada pilihan</p>
            </div>
            <button type="submit" id="r-lanjut" disabled
                    class="rounded-sm bg-black px-6 py-3 text-sm font-medium text-white disabled:cursor-not-allowed disabled:opacity-40">Lanjut ke Konfirmasi</button>
        </div>
    </form>

    <div class="mt-12">
        <h2 class="font-semibold mb-4">3. Katalog Produk</h2>
        @if ($products->isEmpty())
            <p class="text-sm text-textMuted">Belum ada produk.</p>
        @else
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                @foreach ($products as $produk)
                    <div class="rounded-md bg-white p-4 shadow-sm">
                        <p class="text-sm font-semibold">{{ $produk->name }}</p>
                        <p class="mt-1 text-sm text-textMuted">Rp {{ number_format($produk->price, 0, ',', '.') }}</p>
                        @if ($produk->stock <= 0)
                            <span class="mt-2 inline-block rounded bg-gray-200 px-2 py-0.5 text-[11px] text-gray-600">Habis</span>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>

<script>
(() => {
    const jadwal = @json($jadwal);
    const urlSlots = @json(route('reservasi.slots'));

    const $ = id => document.getElementById(id);
    const KELAS_SLOT   = 'rounded-sm bg-white py-2 text-sm hover:bg-gray-50';
    const KELAS_PILIH  = 'rounded-sm bg-black py-2 text-sm text-white';
    const KELAS_PENUH  = 'rounded-sm bg-gray-200 py-2 text-sm text-gray-400 line-through cursor-not-allowed';
    const KELAS_CHIP   = 'rounded-full border border-gray-300 bg-white px-3 py-1 text-xs hover:bg-gray-100';

    let namaBarber = '';
    let permintaan = 0;

    const tglPanjang = t => new Date(t + 'T00:00:00Z').toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric', timeZone: 'UTC' });
    const tglPendek  = t => new Date(t + 'T00:00:00Z').toLocaleDateString('id-ID', { weekday: 'short', day: 'numeric', month: 'short', timeZone: 'UTC' });

    function pesanSlot(teks) {
        const p = document.createElement('p');
        p.className = 'col-span-full text-sm text-textMuted';
        p.textContent = teks;
        $('r-slots').replaceChildren(p);
    }

    function ringkasan() {
        const lengkap = $('r-barber').value && $('r-tanggal').value && $('r-jam').value;
        $('r-ringkas').textContent = lengkap
            ? namaBarber + ' • ' + tglPanjang($('r-tanggal').value) + ' • ' + $('r-jam').value + ' WIB'
            : 'Belum ada pilihan';
        $('r-lanjut').disabled = !lengkap;
    }

    function pilihJam(jam) {
        $('r-jam').value = jam;
        $('r-jam-info').textContent = 'Jam: ' + jam + ' WIB';
        $('r-slots').querySelectorAll('button').forEach(b => {
            if (!b.disabled) b.className = (b.dataset.jam === jam) ? KELAS_PILIH : KELAS_SLOT;
        });
        ringkasan();
    }

    function tampilSlot(daftar) {
        if (!daftar.length) return pesanSlot('Barber ini tidak punya jadwal di tanggal tersebut.');
        const tombol = daftar.map(s => {
            const b = document.createElement('button');
            b.type = 'button';
            b.textContent = s.time;
            b.dataset.jam = s.time;
            if (s.available) {
                b.className = KELAS_SLOT;
                b.addEventListener('click', () => pilihJam(s.time));
            } else {
                b.disabled = true;
                b.title = 'Sudah dipesan';
                b.className = KELAS_PENUH;
            }
            return b;
        });
        $('r-slots').replaceChildren(...tombol);
    }

    async function muatSlot() {
        $('r-jam').value = '';
        $('r-jam-info').textContent = '';
        ringkasan();

        const barber = $('r-barber').value, tanggal = $('r-tanggal').value;
        if (!barber) return pesanSlot('Pilih barber dulu.');
        if (!tanggal) return pesanSlot('Pilih tanggal dulu.');

        const id = ++permintaan;
        pesanSlot('Memuat jam...');
        try {
            const res = await fetch(urlSlots + '?barber_id=' + encodeURIComponent(barber) + '&date=' + encodeURIComponent(tanggal),
                { headers: { Accept: 'application/json' }, credentials: 'same-origin' });
            if (!res.ok) throw new Error('gagal');
            const data = await res.json();
            if (id === permintaan) tampilSlot(data);
        } catch (e) {
            if (id === permintaan) pesanSlot('Gagal memuat jam, coba lagi.');
        }
    }

    function tampilTanggal(idBarber) {
        const daftar = jadwal[idBarber] || [];
        $('r-tgl-info').textContent = daftar.length
            ? 'Tanggal yang punya jadwal (klik untuk memilih):'
            : 'Barber ini belum punya jadwal mendatang.';
        $('r-tgl-chip').replaceChildren(...daftar.slice(0, 14).map(t => {
            const b = document.createElement('button');
            b.type = 'button';
            b.className = KELAS_CHIP;
            b.textContent = tglPendek(t);
            b.addEventListener('click', () => { $('r-tanggal').value = t; muatSlot(); });
            return b;
        }));
    }

    document.querySelectorAll('.pilih-barber').forEach(btn => btn.addEventListener('click', () => {
        document.querySelectorAll('.pilih-barber').forEach(x => {
            const aktif = x === btn;
            x.textContent = aktif ? 'Terpilih' : 'Pilih Barber';
            x.classList.toggle('bg-black', aktif);
            x.classList.toggle('text-white', aktif);
            x.classList.toggle('bg-gray-200', !aktif);
        });
        $('r-barber').value = btn.dataset.id;
        namaBarber = btn.dataset.nama;
        $('form-reservasi').dataset.barberNama = namaBarber;
        $('form-reservasi').dataset.barberSpesialisasi = btn.dataset.spesialisasi || '';
        $('r-terpilih').textContent = 'Terpilih: ' + namaBarber;
        tampilTanggal(btn.dataset.id);
        muatSlot();
    }));

    $('r-tanggal').addEventListener('change', muatSlot);
    ringkasan();
})();
</script>
