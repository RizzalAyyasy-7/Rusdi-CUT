@php
    $services = $services ?? \App\Models\Service::where('is_active', true)->orderBy('id')->get();
    $hasServices = $services->isNotEmpty();
    $steps = [
        [1, 'Layanan', false],
        [2, 'Jadwal', false],
        [3, 'Barber', false],
        [4, 'Produk', true],
        [5, 'Ringkasan', false],
    ];
@endphp

<form id="form-reservasi" method="POST" action="{{ route('reservasi.store') }}"
      data-pelanggan="{{ auth()->user()->name ?? '' }}"
      data-has-services="{{ $hasServices ? '1' : '0' }}"
      class="grid items-start gap-8 md:grid-cols-3">
    @csrf
    <input type="hidden" name="service_id" id="r-service">
    <input type="hidden" name="barber_id" id="r-barber">
    <input type="hidden" name="reservation_date" id="r-tanggal">
    <input type="hidden" name="time_slot" id="r-jam">

    <div class="min-w-0 md:col-span-2">
        <div id="r-product-inputs" class="hidden"></div>
        <div class="rise">
            <p class="eyebrow text-mute">Langkah <span id="r-step-no">1</span> dari 5</p>
            <h1 id="r-step-title" class="display mt-2 text-4xl md:text-5xl">
                Pilih<br><span class="text-flame">&rarr;</span> Layanan.
            </h1>
        </div>

        <ol class="mb-8 mt-6 grid grid-cols-5 gap-1.5" aria-label="Progres reservasi">
            @foreach ($steps as [$no, $judul, $opsional])
                <li class="flex flex-col gap-2">
                    <span data-prog-bar="{{ $no }}" class="h-1.5 rounded-full transition-colors {{ $no === 1 ? 'bg-flame' : 'bg-ink/10' }}"></span>
                    <span data-prog-txt="{{ $no }}" class="hidden text-xs font-bold uppercase sm:block {{ $no === 1 ? 'text-ink' : 'text-mute' }}">
                        {{ $judul }}@if ($opsional) <span class="font-normal normal-case">(opsional)</span>@endif
                    </span>
                </li>
            @endforeach
        </ol>

        {{-- LANGKAH 1: LAYANAN --}}
        <div data-step-panel="1" class="rise">
            @if ($services->isEmpty())
                <p class="rounded-2xl bg-snow p-6 text-sm text-mute">Belum ada layanan tersedia. Anda tetap bisa lanjut ke pemilihan barber.</p>
            @else
                <div class="grid gap-3 sm:grid-cols-2">
                    @foreach ($services as $s)
                        <button type="button"
                                data-id="{{ $s->id }}"
                                data-nama="{{ $s->name }}"
                                data-harga="{{ (float) $s->price }}"
                                data-durasi="{{ $s->duration_minutes }}"
                                aria-pressed="false"
                                class="pilih-layanan rounded-2xl border-2 border-transparent bg-snow p-5 text-left transition-colors hover:border-ink/20">
                            <div class="flex items-start justify-between gap-3">
                                <h3 class="display text-2xl">{{ $s->name }}</h3>
                                <span class="layanan-check grid h-6 w-6 shrink-0 place-items-center rounded-full border-2 border-ink/20 text-snow">
                                    <i data-lucide="check" class="hidden h-3.5 w-3.5"></i>
                                </span>
                            </div>
                            <p class="mt-2 text-sm leading-relaxed text-mute">{{ $s->description ?: 'Layanan barbershop profesional.' }}</p>
                            <div class="mt-4 flex items-center justify-between text-sm">
                                <span class="eyebrow">{{ $s->duration_minutes }} menit</span>
                                <span class="font-bold">Rp {{ number_format($s->price, 0, ',', '.') }}</span>
                            </div>
                        </button>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- LANGKAH 3: BARBER (hanya yang kosong di jadwal terpilih) --}}
        <div data-step-panel="3" class="hidden rise">
            <p id="r-barber-info" class="eyebrow mb-3 text-mute"></p>
            <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
                @forelse ($barbers as $b)
                    <button type="button"
                            data-id="{{ $b->id }}"
                            data-nama="{{ $b->name }}"
                            data-spesialisasi="{{ $b->specialization }}"
                            data-foto="{{ $b->photoUrl() }}"
                            aria-pressed="false"
                            class="pilih-barber group overflow-hidden rounded-2xl border-2 border-transparent bg-snow text-left transition-colors hover:border-ink/20">
                        <div class="aspect-[4/5] overflow-hidden bg-ink">
                            <img src="{{ $b->photoUrl() }}" alt="Barber {{ $b->name }}"
                                 class="barber-foto h-full w-full object-cover object-top grayscale transition group-hover:grayscale-0">
                        </div>
                        <div class="p-4">
                            <h3 class="display text-xl">{{ $b->name }}</h3>
                            <p class="mt-1 text-sm text-mute">{{ $b->specialization }}</p>
                        </div>
                    </button>
                @empty
                    <p class="text-sm text-mute sm:col-span-3">Belum ada barber yang punya jadwal.</p>
                @endforelse
            </div>
        </div>

        {{-- LANGKAH 2: JADWAL --}}
        <div data-step-panel="2" class="hidden rise">
            <p id="r-tgl-info" class="eyebrow mb-3 text-mute">Pilih tanggal</p>
            <div id="r-tgl-chip" class="no-scrollbar flex gap-2 overflow-x-auto pb-2"></div>

            <div class="mt-8 flex items-center justify-between">
                <h3 class="eyebrow">Pilih jam</h3>
                <span id="r-jam-info" class="text-xs font-bold text-flame"></span>
            </div>
            <div id="r-slots" class="mt-3 grid grid-cols-3 gap-2 sm:grid-cols-5">
                <p class="col-span-full text-sm text-mute">Pilih tanggal dulu.</p>
            </div>
            <p class="mt-4 flex items-center gap-2 text-sm text-mute">
                <i data-lucide="info" class="h-4 w-4 shrink-0"></i>
                Jam yang dicoret sudah penuh atau sudah lewat. Barber yang tersedia kamu pilih di langkah berikutnya.
            </p>
        </div>

        {{-- LANGKAH 4: PRODUK OPSIONAL --}}
        <div data-step-panel="4" class="hidden rise">
            <div class="mb-4 flex items-start gap-3 rounded-2xl bg-snow/70 p-4">
                <span class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-flame text-snow">
                    <i data-lucide="shopping-bag" class="h-4 w-4"></i>
                </span>
                <p class="text-sm leading-relaxed text-mute">
                    <span class="font-bold text-ink">Opsional.</span> Mau sekalian bawa pulang hair product? Tambahkan di bawah, kami siapkan saat kamu datang. Tidak memilih pun tetap bisa lanjut.
                </p>
            </div>

            @if ($products->isEmpty())
                <p class="text-sm text-mute">Belum ada produk.</p>
            @else
                <div class="flex flex-col gap-3">
                    @foreach ($products as $p)
                        <div class="produk-card flex items-center gap-4 rounded-2xl border-2 border-transparent bg-snow p-3 transition-colors {{ $p->stock > 0 ? '' : 'opacity-60' }}"
                             data-id="{{ $p->id }}" data-nama="{{ $p->name }}" data-harga="{{ $p->price }}" data-stok="{{ $p->stock }}">
                            <img src="{{ $p->imageUrl() }}" alt="{{ $p->name }}" class="h-16 w-16 rounded-xl bg-paper object-cover">
                            <div class="min-w-0 flex-1">
                                <h3 class="truncate font-black uppercase">{{ $p->name }}</h3>
                                <p class="text-sm text-mute">Rp {{ number_format($p->price, 0, ',', '.') }}</p>
                            </div>
                            @if ($p->stock <= 0)
                                <span class="rounded-full bg-ink px-3 py-1 text-xs font-bold uppercase text-snow">Habis</span>
                            @else
                                <div class="flex items-center gap-1 rounded-full bg-paper p-1">
                                    <button type="button" class="produk-kurang grid h-8 w-8 place-items-center rounded-full hover:bg-snow" aria-label="Kurangi {{ $p->name }}">
                                        <i data-lucide="minus" class="h-4 w-4"></i>
                                    </button>
                                    <span class="produk-qty w-6 text-center text-sm font-bold" aria-live="polite">0</span>
                                    <button type="button" class="produk-tambah grid h-8 w-8 place-items-center rounded-full bg-ink text-snow hover:bg-flame" aria-label="Tambah {{ $p->name }}">
                                        <i data-lucide="plus" class="h-4 w-4"></i>
                                    </button>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- LANGKAH 5: CEK RINGKASAN --}}
        <div data-step-panel="5" class="hidden rise">
            <div class="flex flex-col gap-5 rounded-3xl bg-snow p-6">
                <div class="flex justify-between gap-4">
                    <span class="eyebrow text-mute">Layanan</span>
                    <span id="r-rev-layanan" class="text-right font-bold">—</span>
                </div>
                <div class="flex justify-between gap-4 border-t border-ink/10 pt-5">
                    <span class="eyebrow text-mute">Jadwal</span>
                    <span id="r-rev-jadwal" class="text-right font-bold">—</span>
                </div>
                <div class="flex justify-between gap-4 border-t border-ink/10 pt-5">
                    <span class="eyebrow text-mute">Barber</span>
                    <span id="r-rev-barber" class="text-right font-bold">—</span>
                </div>
                <div class="flex justify-between gap-4 border-t border-ink/10 pt-5">
                    <span class="eyebrow text-mute">Produk</span>
                    <span id="r-rev-produk" class="text-right font-bold">Tidak menambah produk</span>
                </div>
                <div class="flex justify-between gap-4 border-t border-ink/10 pt-5">
                    <span class="eyebrow text-mute">Pembayaran</span>
                    <span class="text-right font-bold">Bayar di kasir</span>
                </div>
                <button type="button" id="r-ubah-pilihan" class="self-start text-sm font-bold text-flame hover:underline">Ubah pilihan</button>
            </div>
            <label class="mt-4 flex flex-col gap-2">
                <span class="eyebrow">Catatan untuk barber (opsional)</span>
                <textarea name="notes" id="r-notes" class="field min-h-24" placeholder="Contoh: tipis di samping, atas jangan terlalu pendek">{{ old('notes') }}</textarea>
            </label>
        </div>

        {{-- NAVIGASI NEXT / BACK --}}
        <div class="mt-8 flex items-center justify-between gap-4">
            <button type="button" id="r-back" class="hidden items-center gap-2 rounded-full border border-ink/20 px-5 py-2.5 text-sm font-bold uppercase tracking-wide transition-colors hover:border-ink">
                <i data-lucide="arrow-left" class="h-4 w-4"></i>Kembali
            </button>
            <span id="r-back-spacer"></span>

            <button type="button" id="r-next" disabled
                    class="group inline-flex items-center gap-3 rounded-full bg-ink/20 py-1.5 pl-5 pr-1.5 text-sm font-bold uppercase tracking-wide text-mute transition-colors cursor-not-allowed">
                <span id="r-next-text">Lanjut</span>
                <span id="r-next-icon" class="grid h-8 w-8 place-items-center rounded-full bg-ink/10 text-snow">
                    <i data-lucide="arrow-right" class="h-4 w-4"></i>
                </span>
            </button>

            <button type="submit" id="r-submit"
                    class="hidden group items-center gap-3 rounded-full bg-flame py-1.5 pl-5 pr-1.5 text-sm font-bold uppercase tracking-wide text-snow transition-colors hover:bg-ink">
                <span id="r-submit-text">Konfirmasi reservasi</span>
                <span class="grid h-8 w-8 place-items-center rounded-full bg-ink text-snow transition-transform group-hover:rotate-45">
                    <i data-lucide="check" class="h-4 w-4"></i>
                </span>
            </button>
        </div>
    </div>

    <style>@media (min-width: 768px) { .r-aside { margin-top: 8.25rem; } }</style>
    {{-- RINGKASAN (STICKY DI KANAN) --}}
    <aside class="flex flex-col gap-6 self-start rounded-3xl bg-ink p-6 text-snow md:sticky md:top-8 r-aside">
        <h2 class="display text-2xl">Ringkasan</h2>
        <dl class="flex flex-col">
            @foreach ([['layanan', 'Layanan', 'sparkles'], ['jadwal', 'Jadwal', 'calendar-days'], ['barber', 'Barber', 'scissors']] as [$k, $l, $ic])
                <div class="flex items-center gap-3 border-t border-snow/10 py-4">
                    <span class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-snow/10 text-flame">
                        <i data-lucide="{{ $ic }}" class="h-4 w-4"></i>
                    </span>
                    <div class="min-w-0">
                        <dt class="text-xs text-snow/50">{{ $l }}</dt>
                        <dd id="r-sum-{{ $k }}" class="truncate font-bold text-snow/40">Belum dipilih</dd>
                    </div>
                </div>
            @endforeach
            <div id="r-sum-produk-wrap" class="hidden border-t border-snow/10 py-4">
                <dt class="text-xs text-snow/50">Produk</dt>
                <div id="r-sum-produk" class="mt-2 space-y-1 text-sm"></div>
            </div>
        </dl>
        <div class="flex items-end justify-between border-t border-snow/10 pt-5">
            <span class="text-sm text-snow/60">Total</span>
            <span id="r-sum-total" class="display text-3xl">Rp 0</span>
        </div>
        <p class="text-xs leading-relaxed text-snow/50">Bayar di kasir setelah layanan.</p>
    </aside>
</form>

@push('scripts')
<script>
(() => {
    const tanggalTersedia = @json($tanggalTersedia), urlTersedia = @json(route('reservasi.tersedia')), $ = id => document.getElementById(id);
    const form = $('form-reservasi');
    const hasServices = form.dataset.hasServices === '1';
    const SLOT = 'rounded-xl bg-snow py-3 text-sm font-bold hover:bg-ink hover:text-snow transition-colors',
          PILIH = 'rounded-xl bg-flame py-3 text-sm font-bold text-snow',
          PENUH = 'rounded-xl bg-snow/50 py-3 text-sm text-mute/60 line-through cursor-not-allowed';
    const HEADINGS = {
        1: ['Pilih', 'Layanan.'],
        2: ['Atur', 'Jadwal.'],
        3: ['Pilih', 'Barbermu.'],
        4: ['Tambah', 'Produk?'],
        5: ['Cek', 'Ringkasan.'],
    };

    let barberPerJam = {}, step = 1, namaLayanan = '', durasiLayanan = 0, hargaLayanan = 0, namaBarber = '', spesialisasiBarber = '', permintaan = 0;
    const produkDipilih = new Map();
    const rupiah = n => 'Rp ' + new Intl.NumberFormat('id-ID').format(Number(n) || 0);
    const tglPanjang = t => new Date(t + 'T00:00:00Z').toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'long', timeZone: 'UTC' });
    const tglPendek = t => new Date(t + 'T00:00:00Z').toLocaleDateString('id-ID', { day: 'numeric', month: 'short', timeZone: 'UTC' });
    const hariChip = t => new Date(t + 'T00:00:00Z').toLocaleDateString('id-ID', { weekday: 'short', timeZone: 'UTC' });
    const tglAngka = t => new Date(t + 'T00:00:00Z').toLocaleDateString('id-ID', { day: '2-digit', timeZone: 'UTC' });
    const blnChip = t => new Date(t + 'T00:00:00Z').toLocaleDateString('id-ID', { month: 'short', timeZone: 'UTC' });

    function pesanSlot(teks) { const p = document.createElement('p'); p.className = 'col-span-full text-sm text-mute'; p.textContent = teks; $('r-slots').replaceChildren(p); }

    function canProceed() {
        if (step === 1) return !hasServices || Boolean($('r-service').value);
        if (step === 2) return Boolean($('r-tanggal').value && $('r-jam').value);
        if (step === 3) return Boolean($('r-barber').value);
        return true;
    }

    function updateWizardUI() {
        $('r-step-no').textContent = String(step);
        const [a, b] = HEADINGS[step];
        $('r-step-title').innerHTML = `${a}<br><span class="text-flame">&rarr;</span> ${b}`;

        document.querySelectorAll('[data-step-panel]').forEach(p => {
            p.classList.toggle('hidden', Number(p.dataset.stepPanel) !== step);
        });
        document.querySelectorAll('[data-prog-bar]').forEach(bar => {
            const on = Number(bar.dataset.progBar) <= step;
            bar.classList.toggle('bg-flame', on);
            bar.classList.toggle('bg-ink/10', !on);
        });
        document.querySelectorAll('[data-prog-txt]').forEach(txt => {
            const on = Number(txt.dataset.progTxt) === step;
            txt.classList.toggle('text-ink', on);
            txt.classList.toggle('text-mute', !on);
        });

        const showBack = step > 1;
        $('r-back').classList.toggle('hidden', !showBack);
        $('r-back').classList.toggle('inline-flex', showBack);
        $('r-back-spacer').classList.toggle('hidden', showBack);

        const isLast = step === 5;
        $('r-next').classList.toggle('hidden', isLast);
        $('r-next').classList.toggle('inline-flex', !isLast);
        $('r-submit').classList.toggle('hidden', !isLast);
        $('r-submit').classList.toggle('inline-flex', isLast);

        if (!isLast) {
            const ok = canProceed();
            $('r-next').disabled = !ok;
            $('r-next-text').textContent = (step === 4 && produkDipilih.size === 0) ? 'Lanjut tanpa produk' : 'Lanjut';
            $('r-next').className = 'group inline-flex items-center gap-3 rounded-full py-1.5 pl-5 pr-1.5 text-sm font-bold uppercase tracking-wide transition-colors '
                + (ok ? 'bg-ink text-snow hover:bg-flame' : 'bg-ink/20 text-mute cursor-not-allowed');
            $('r-next-icon').className = 'grid h-8 w-8 place-items-center rounded-full text-snow ' + (ok ? 'bg-flame' : 'bg-ink/10');
        }
    }

    function goStep(n) {
        step = Math.max(1, Math.min(5, n));
        if (step === 3) filterBarber();
        updateWizardUI();
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    function ringkasan() {
        const tgl = $('r-tanggal').value, jam = $('r-jam').value;
        const isiSum = (id, teks) => {
            const el = $(id);
            el.textContent = teks || 'Belum dipilih';
            el.classList.toggle('text-snow/40', !teks);
        };
        isiSum('r-sum-layanan', namaLayanan);
        isiSum('r-sum-barber', namaBarber);
        isiSum('r-sum-jadwal', tgl ? tglPendek(tgl) + (jam ? ' · ' + jam + ' WIB' : '') : '');

        $('r-rev-layanan').textContent = namaLayanan ? (namaLayanan + ' · ' + durasiLayanan + ' menit') : '—';
        $('r-rev-barber').textContent = namaBarber ? (namaBarber + (spesialisasiBarber ? ' — ' + spesialisasiBarber : '')) : '—';
        $('r-rev-jadwal').textContent = tgl && jam ? tglPanjang(tgl) + ', ' + jam + ' WIB' : '—';

        let totalProduk = 0;
        const rows = [], revNames = [];
        produkDipilih.forEach(p => {
            const sub = Number(p.harga) * p.qty;
            totalProduk += sub;
            revNames.push(p.nama + ' ×' + p.qty);
            const dd = document.createElement('dd');
            dd.className = 'flex justify-between gap-2';
            const l = document.createElement('span'); l.textContent = p.nama + ' ×' + p.qty;
            const r = document.createElement('span'); r.className = 'font-bold'; r.textContent = rupiah(sub);
            dd.append(l, r);
            rows.push(dd);
        });
        $('r-rev-produk').textContent = revNames.length ? revNames.join(', ') : 'Tidak menambah produk';
        $('r-sum-produk').replaceChildren(...rows);
        $('r-sum-produk-wrap').classList.toggle('hidden', rows.length === 0);
        $('r-sum-total').textContent = rupiah(hargaLayanan + totalProduk);
        updateWizardUI();
    }

    function resetBarber() {
        $('r-barber').value = ''; namaBarber = ''; spesialisasiBarber = '';
        document.querySelectorAll('.pilih-barber').forEach(x => {
            x.setAttribute('aria-pressed', 'false');
            x.classList.remove('border-flame'); x.classList.add('border-transparent');
            x.querySelector('.barber-foto').classList.add('grayscale');
        });
    }

    function filterBarber() {
        const jam = $('r-jam').value, tgl = $('r-tanggal').value;
        const ids = (barberPerJam[jam] || []).map(String);
        let jumlah = 0;
        document.querySelectorAll('.pilih-barber').forEach(x => {
            const ada = ids.includes(x.dataset.id);
            x.classList.toggle('hidden', !ada);
            if (ada) jumlah++;
        });
        if ($('r-barber').value && !ids.includes($('r-barber').value)) resetBarber();
        $('r-barber-info').textContent = jam
            ? (jumlah ? jumlah + ' barber tersedia · ' + tglPendek(tgl) + ' · ' + jam + ' WIB' : 'Tidak ada barber tersedia di jam ini. Kembali dan pilih jam lain.')
            : 'Pilih jadwal dulu.';
        updateWizardUI();
    }

    function pilihJam(jam) {
        $('r-jam').value = jam; $('r-jam-info').textContent = 'Jam: ' + jam + ' WIB';
        $('r-slots').querySelectorAll('button').forEach(b => { if (!b.disabled) b.className = b.dataset.jam === jam ? PILIH : SLOT; });
        filterBarber(); ringkasan();
    }

    function tampilSlot(daftar) {
        if (!daftar.length) return pesanSlot('Belum ada jadwal barber di tanggal tersebut.');
        $('r-slots').replaceChildren(...daftar.map(s => {
            const b = document.createElement('button'); b.type = 'button'; b.textContent = s.time; b.dataset.jam = s.time;
            if (s.available) { b.className = SLOT; b.addEventListener('click', () => pilihJam(s.time)); }
            else { b.disabled = true; b.title = 'Penuh'; b.className = PENUH; }
            return b;
        }));
    }

    function syncChips() {
        const cur = $('r-tanggal').value;
        $('r-tgl-chip').querySelectorAll('button').forEach(c => {
            const on = c.dataset.tgl === cur;
            c.className = 'shrink-0 w-20 rounded-2xl py-3 text-center transition-colors ' + (on ? 'bg-ink text-snow' : 'bg-snow hover:bg-ink/5');
            const w = c.querySelector('[data-w]');
            if (w) w.className = 'block eyebrow ' + (on ? 'text-flame' : 'text-mute');
        });
    }

    async function muatSlot() {
        $('r-jam').value = ''; $('r-jam-info').textContent = ''; barberPerJam = {}; resetBarber(); syncChips(); ringkasan();
        const tanggal = $('r-tanggal').value;
        if (!tanggal) return pesanSlot('Pilih tanggal dulu.');
        const id = ++permintaan; pesanSlot('Memuat jam...');
        try {
            const res = await fetch(urlTersedia + '?date=' + encodeURIComponent(tanggal), { headers: { Accept: 'application/json' }, credentials: 'same-origin' });
            if (!res.ok) throw new Error('gagal');
            const data = await res.json();
            if (id !== permintaan) return;
            data.forEach(s => { barberPerJam[s.time] = s.barbers; });
            tampilSlot(data);
        } catch (e) { if (id === permintaan) pesanSlot('Gagal memuat jam, coba lagi.'); }
    }

    function tampilTanggal() {
        $('r-tgl-info').textContent = tanggalTersedia.length ? 'Pilih tanggal' : 'Belum ada jadwal barber yang tersedia.';
        $('r-tgl-chip').replaceChildren(...tanggalTersedia.map(t => {
            const b = document.createElement('button'); b.type = 'button'; b.dataset.tgl = t;
            b.className = 'shrink-0 w-20 rounded-2xl bg-snow py-3 text-center transition-colors hover:bg-ink/5';
            b.innerHTML = `<span data-w class="block eyebrow text-mute">${hariChip(t)}</span><span class="block display mt-1 text-3xl">${tglAngka(t)}</span><span class="mt-1 block text-xs">${blnChip(t)}</span>`;
            b.addEventListener('click', () => { $('r-tanggal').value = t; muatSlot(); });
            return b;
        }));
        syncChips();
    }

    document.querySelectorAll('.pilih-layanan').forEach(btn => btn.addEventListener('click', () => {
        document.querySelectorAll('.pilih-layanan').forEach(x => {
            const aktif = x === btn;
            x.setAttribute('aria-pressed', aktif ? 'true' : 'false');
            x.classList.toggle('border-flame', aktif);
            x.classList.toggle('border-transparent', !aktif);
            const chk = x.querySelector('.layanan-check');
            chk.classList.toggle('border-flame', aktif);
            chk.classList.toggle('bg-flame', aktif);
            chk.classList.toggle('border-ink/20', !aktif);
            chk.querySelector('svg, i')?.classList.toggle('hidden', !aktif);
        });
        $('r-service').value = btn.dataset.id;
        namaLayanan = btn.dataset.nama;
        durasiLayanan = Number(btn.dataset.durasi) || 0;
        hargaLayanan = Number(btn.dataset.harga) || 0;
        ringkasan();
    }));

    document.querySelectorAll('.pilih-barber').forEach(btn => btn.addEventListener('click', () => {
        document.querySelectorAll('.pilih-barber').forEach(x => {
            const aktif = x === btn;
            x.setAttribute('aria-pressed', aktif ? 'true' : 'false');
            x.classList.toggle('border-flame', aktif);
            x.classList.toggle('border-transparent', !aktif);
            x.querySelector('.barber-foto').classList.toggle('grayscale', !aktif);
        });
        $('r-barber').value = btn.dataset.id;
        namaBarber = btn.dataset.nama;
        spesialisasiBarber = btn.dataset.spesialisasi || '';
        ringkasan();
    }));

    function perbaruiProduk() {
        const wadah = $('r-product-inputs');
        wadah.replaceChildren();
        produkDipilih.forEach(p => {
            const iId = document.createElement('input');
            iId.type = 'hidden'; iId.name = 'product_ids[]'; iId.value = p.id;
            const iQty = document.createElement('input');
            iQty.type = 'hidden'; iQty.name = 'quantities[]'; iQty.value = p.qty;
            wadah.append(iId, iQty);
        });
        ringkasan();
    }

    document.querySelectorAll('.produk-card').forEach(kartu => {
        const stok = Number(kartu.dataset.stok), qtyEl = kartu.querySelector('.produk-qty');
        if (!qtyEl || stok <= 0) return;
        const atur = n => {
            n = Math.max(0, Math.min(stok, n));
            qtyEl.textContent = String(n);
            kartu.classList.toggle('border-flame', n > 0);
            kartu.classList.toggle('border-transparent', n === 0);
            if (n > 0) produkDipilih.set(kartu.dataset.id, { id: kartu.dataset.id, nama: kartu.dataset.nama, harga: kartu.dataset.harga, qty: n });
            else produkDipilih.delete(kartu.dataset.id);
            perbaruiProduk();
        };
        kartu.querySelector('.produk-tambah').addEventListener('click', () => atur(Number(qtyEl.textContent) + 1));
        kartu.querySelector('.produk-kurang').addEventListener('click', () => atur(Number(qtyEl.textContent) - 1));
    });

    $('r-next').addEventListener('click', () => { if (canProceed()) goStep(step + 1); });
    $('r-back').addEventListener('click', () => goStep(step - 1));
    $('r-ubah-pilihan').addEventListener('click', () => goStep(1));
    form.addEventListener('submit', () => {
        $('r-submit').disabled = true;
        $('r-submit-text').textContent = 'Memproses...';
    });
    addEventListener('pageshow', () => {
        $('r-submit').disabled = false;
        $('r-submit-text').textContent = 'Konfirmasi reservasi';
    });

    tampilTanggal();
    ringkasan();
})();
</script>
@endpush
