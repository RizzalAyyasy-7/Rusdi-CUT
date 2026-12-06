@php
    $statusInfo = [
        'pending'   => ['Menunggu',     'bg-yellow-50 text-yellow-700', 'bg-yellow-500'],
        'confirmed' => ['Dikonfirmasi', 'bg-green-50 text-green-700',   'bg-green-500'],
        'rejected'  => ['Ditolak',      'bg-red-50 text-red-700',       'bg-red-500'],
        'cancelled' => ['Dibatalkan',   'bg-red-50 text-red-700',       'bg-red-500'],
        'done'      => ['Selesai',      'bg-blue-50 text-blue-700',     'bg-blue-500'],
    ];

    $logReservasi = \App\Models\Reservasi::with(['user', 'barber', 'products'])
        ->when(request('res_status'), fn ($q, $v) => $q->where('status', $v))
        ->when(request('res_tanggal'), fn ($q, $v) => $q->whereDate('reservation_date', $v))
        ->orderByRaw("case when status = 'pending' then 0 else 1 end")
        ->orderByDesc('reservation_date')
        ->orderByDesc('time_slot')
        ->paginate(10, ['*'], 'reservasi_page')
        ->withQueryString()
        ->fragment('reservasi');

    $menunggu = \App\Models\Reservasi::where('status', 'pending')->count();
@endphp

<div id="reservasi" class="space-y-6">

    {{-- HEADER --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900">
                Log Reservasi Pelanggan
            </h1>
            <p class="text-sm text-gray-500 mt-1">
                Pantau reservasi yang masuk dan setujui jadwal pelanggan.
            </p>
        </div>

        <span class="inline-flex items-center gap-2 bg-yellow-50 border border-yellow-100 text-yellow-700 rounded-xl px-4 py-2 text-xs font-semibold">
            <span class="w-1.5 h-1.5 rounded-full bg-yellow-500"></span>
            {{ $menunggu }} menunggu persetujuan
        </span>
    </div>

    {{-- NOTIFIKASI --}}
    @if (session('pesan_reservasi'))
        <div class="flex items-center gap-3 bg-green-50 border border-green-100 text-green-700 rounded-xl px-4 py-3 text-sm">
            <span class="text-lg">✓</span>
            {{ session('pesan_reservasi') }}
        </div>
    @endif

    @if (session('error_reservasi'))
        <div class="flex items-center gap-3 bg-red-50 border border-red-100 text-red-700 rounded-xl px-4 py-3 text-sm">
            {{ session('error_reservasi') }}
        </div>
    @endif

    {{-- FILTER --}}
    <div class="bg-white border border-gray-200 rounded-2xl p-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="text-sm font-semibold text-gray-900">Daftar Reservasi</h2>
                <p class="text-xs text-gray-500 mt-1">
                    Reservasi yang menunggu persetujuan ditampilkan paling atas.
                </p>
            </div>

            <form method="GET" action="{{ route('admin.dashboard') }}#reservasi"
                  class="flex flex-wrap items-center gap-2">

                <select name="res_status"
                        onchange="this.form.submit()"
                        class="text-sm border border-gray-200 bg-gray-50 rounded-lg px-3 py-2 focus:ring-2 focus:ring-gray-300 outline-none">
                    <option value="">Semua Status</option>
                    @foreach ($statusInfo as $kode => $info)
                        <option value="{{ $kode }}" @selected(request('res_status') === $kode)>{{ $info[0] }}</option>
                    @endforeach
                </select>

                <input type="date"
                       name="res_tanggal"
                       value="{{ request('res_tanggal') }}"
                       onchange="this.form.submit()"
                       class="text-sm border border-gray-200 bg-gray-50 rounded-lg px-3 py-2 focus:ring-2 focus:ring-gray-300 outline-none">

                @if (request()->filled('res_status') || request()->filled('res_tanggal'))
                    <a href="{{ route('admin.dashboard') }}#reservasi"
                       class="text-xs font-medium text-gray-500 hover:text-black px-2 py-2">
                        Reset
                    </a>
                @endif
            </form>
        </div>
    </div>

    {{-- TABEL RESERVASI --}}
    <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden">

        <div class="overflow-x-auto">
            <table class="w-full text-sm whitespace-nowrap">
                <thead>
                    <tr class="bg-gray-50/80 text-left text-xs uppercase tracking-wide text-gray-500">
                        <th class="px-5 py-4 font-semibold">No.</th>
                        <th class="px-5 py-4 font-semibold">ID Booking</th>
                        <th class="px-5 py-4 font-semibold">Pelanggan</th>
                        <th class="px-5 py-4 font-semibold">Barber</th>
                        <th class="px-5 py-4 font-semibold">Produk</th>
                        <th class="px-5 py-4 font-semibold">Jadwal</th>
                        <th class="px-5 py-4 font-semibold">Status</th>
                        <th class="px-5 py-4 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @forelse ($logReservasi as $r)
                        @php
                            [$label, $badge, $dot] = $statusInfo[$r->status] ?? [$r->status, 'bg-gray-100 text-gray-500', 'bg-gray-400'];
                            $kode = '#RSV-' . str_pad($r->id, 3, '0', STR_PAD_LEFT);
                            $tanggal = \Carbon\Carbon::parse($r->reservation_date);
                            $jam = substr($r->time_slot, 0, 5);
                            $daftarProduk = $r->products->map(fn ($p) => [
                                'nama'     => $p->name,
                                'qty'      => (int) $p->pivot->quantity,
                                'subtotal' => (float) $p->pivot->unit_price * (int) $p->pivot->quantity,
                            ])->values();
                        @endphp

                        <tr class="hover:bg-gray-50/70 transition-colors duration-150">

                            <td class="px-5 py-4 text-gray-400 text-xs">
                                {{ $logReservasi->firstItem() + $loop->index }}
                            </td>

                            <td class="px-5 py-4 font-medium text-gray-900">{{ $kode }}</td>

                            <td class="px-5 py-4">
                                <span class="font-medium text-gray-900">{{ $r->user->name ?? '-' }}</span>
                                <p class="text-xs text-gray-400 mt-0.5">{{ '@' . ($r->user->username ?? '-') }}</p>
                            </td>

                            <td class="px-5 py-4 text-gray-700">{{ $r->barber->name ?? '-' }}</td>

                            <td class="px-5 py-4 whitespace-normal min-w-[160px] max-w-[220px]">
                                @forelse ($daftarProduk as $item)
                                    <p class="text-xs text-gray-700 leading-5">
                                        {{ $item['nama'] }}
                                        <span class="text-gray-400">&times;{{ $item['qty'] }}</span>
                                    </p>
                                @empty
                                    <span class="text-xs text-gray-400">-</span>
                                @endforelse
                            </td>

                            <td class="px-5 py-4">
                                <span class="font-medium text-gray-800">{{ $tanggal->translatedFormat('d M Y') }}</span>
                                <p class="text-xs text-gray-400 mt-0.5">{{ $jam }} WIB</p>
                            </td>

                            <td class="px-5 py-4">
                                <span class="inline-flex items-center gap-1.5 {{ $badge }} rounded-full px-3 py-1 text-xs font-medium">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $dot }}"></span>
                                    {{ $label }}
                                </span>
                            </td>

                            <td class="px-5 py-4">
                                <div class="flex justify-end items-center gap-2">

                                    @if ($r->status === 'pending')
                                        <form method="POST" action="{{ route('admin.reservations.update', $r) }}">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="confirmed">
                                            <button type="submit"
                                                    class="px-3 py-1.5 rounded-lg bg-gray-900 text-xs font-medium text-white hover:bg-gray-700 transition">
                                                Konfirmasi
                                            </button>
                                        </form>
                                    @endif

                                    <button type="button"
                                            class="btn-detail-reservasi px-3 py-1.5 rounded-lg border border-gray-200 text-xs font-medium text-gray-600 hover:bg-gray-100 hover:text-gray-900 transition"
                                            data-kode="{{ $kode }}"
                                            data-user="{{ $r->user->name ?? '-' }}"
                                            data-email="{{ $r->user->email ?? '-' }}"
                                            data-barber="{{ $r->barber->name ?? '-' }}"
                                            data-tanggal="{{ $tanggal->translatedFormat('l, d M Y') }}"
                                            data-jam="{{ $jam }} WIB"
                                            data-status="{{ $label }}"
                                            data-catatan="{{ $r->notes }}"
                                            data-produk="{{ $daftarProduk->toJson() }}"
                                            data-dibuat="{{ $r->created_at?->translatedFormat('d M Y, H:i') }}">
                                        Detail
                                    </button>

                                    @if (in_array($r->status, ['pending', 'confirmed'], true))
                                        <form method="POST"
                                              action="{{ route('admin.reservations.update', $r) }}"
                                              onsubmit="return confirm('Yakin ingin membatalkan reservasi ini?')">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="cancelled">
                                            <button type="submit"
                                                    class="px-3 py-1.5 rounded-lg border border-red-100 text-xs font-medium text-red-600 hover:bg-red-50 transition">
                                                Batalkan
                                            </button>
                                        </form>
                                    @endif

                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-5 py-16 text-center">
                                <p class="text-sm font-medium text-gray-700">
                                    Belum ada reservasi masuk
                                </p>
                                <p class="text-xs text-gray-400 mt-1">
                                    Reservasi dari pelanggan akan muncul di sini dan menunggu persetujuan Anda.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($logReservasi->hasPages())
            <div class="border-t border-gray-100 px-5 py-4">
                {{ $logReservasi->links() }}
            </div>
        @endif
    </div>

    {{-- MODAL DETAIL --}}
    <div id="detail-reservasi" class="hidden fixed inset-0 z-50 items-center justify-center bg-black/50 p-4">
        <div class="bg-white rounded-2xl w-full max-w-md p-6 relative">
            <button type="button" data-tutup class="absolute top-4 right-4 text-gray-400 hover:text-gray-700 text-xl leading-none">&times;</button>

            <h2 class="text-base font-bold text-gray-900">Detail Reservasi</h2>
            <p class="text-xs text-gray-500 mt-1">Informasi lengkap reservasi pelanggan.</p>

            <dl class="mt-5 text-sm divide-y divide-gray-100">
                <div class="flex justify-between py-2"><dt class="text-gray-500">ID Booking</dt><dd id="dr-kode" class="font-semibold text-gray-900"></dd></div>
                <div class="flex justify-between py-2"><dt class="text-gray-500">Pelanggan</dt><dd id="dr-user" class="font-semibold text-gray-900"></dd></div>
                <div class="flex justify-between py-2"><dt class="text-gray-500">Email</dt><dd id="dr-email" class="font-semibold text-gray-900"></dd></div>
                <div class="flex justify-between py-2"><dt class="text-gray-500">Barber</dt><dd id="dr-barber" class="font-semibold text-gray-900"></dd></div>
                <div class="flex justify-between py-2"><dt class="text-gray-500">Tanggal</dt><dd id="dr-tanggal" class="font-semibold text-gray-900"></dd></div>
                <div class="flex justify-between py-2"><dt class="text-gray-500">Jam</dt><dd id="dr-jam" class="font-semibold text-gray-900"></dd></div>
                <div class="flex justify-between py-2"><dt class="text-gray-500">Status</dt><dd id="dr-status" class="font-semibold text-gray-900"></dd></div>
                <div class="flex justify-between py-2"><dt class="text-gray-500">Dibuat</dt><dd id="dr-dibuat" class="font-semibold text-gray-900"></dd></div>
            </dl>

            <div class="mt-4">
                <p class="text-xs font-semibold text-gray-500">Produk Dipesan</p>
                <div id="dr-produk" class="mt-1 bg-gray-50 border border-gray-100 rounded-xl px-3 py-2.5 text-sm text-gray-700 min-h-[44px]"></div>
            </div>

            <div class="mt-4">
                <p class="text-xs font-semibold text-gray-500">Catatan</p>
                <p id="dr-catatan" class="mt-1 bg-gray-50 border border-gray-100 rounded-xl px-3 py-2.5 text-sm text-gray-700 min-h-[44px]"></p>
            </div>

            <button type="button" data-tutup class="mt-5 w-full bg-gray-900 text-white text-xs font-semibold px-5 py-2.5 rounded-xl hover:bg-gray-700 transition">
                Tutup
            </button>
        </div>
    </div>

    <script>
        (function () {
            const modal = document.getElementById('detail-reservasi');
            if (!modal) return;

            const isi = (id, nilai) => {
                document.getElementById('dr-' + id).textContent = nilai && nilai.trim() !== '' ? nilai : '-';
            };

            const rupiah = n => 'Rp ' + Number(n).toLocaleString('id-ID');

            const isiProduk = (json) => {
                const wadah = document.getElementById('dr-produk');
                wadah.replaceChildren();

                let daftar = [];
                try { daftar = JSON.parse(json || '[]'); } catch (e) {}

                if (!daftar.length) {
                    wadah.textContent = 'Tidak ada produk dipesan.';
                    return;
                }

                let total = 0;
                daftar.forEach(item => {
                    total += item.subtotal;
                    const baris = document.createElement('div');
                    baris.className = 'flex justify-between gap-3 py-0.5';

                    const kiri = document.createElement('span');
                    kiri.textContent = item.nama + ' \u00d7' + item.qty;
                    const kanan = document.createElement('span');
                    kanan.className = 'text-gray-500';
                    kanan.textContent = rupiah(item.subtotal);

                    baris.append(kiri, kanan);
                    wadah.appendChild(baris);
                });

                const jumlah = document.createElement('div');
                jumlah.className = 'flex justify-between gap-3 pt-1.5 mt-1.5 border-t border-gray-200 font-semibold text-gray-900';
                const l = document.createElement('span'); l.textContent = 'Total produk';
                const r = document.createElement('span'); r.textContent = rupiah(total);
                jumlah.append(l, r);
                wadah.appendChild(jumlah);
            };

            const tutup = () => {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            };

            document.querySelectorAll('.btn-detail-reservasi').forEach(btn => btn.addEventListener('click', () => {
                const d = btn.dataset;
                ['kode', 'user', 'email', 'barber', 'tanggal', 'jam', 'status', 'dibuat'].forEach(k => isi(k, d[k]));
                isi('catatan', d.catatan || 'Tidak ada catatan tambahan.');
                isiProduk(d.produk);
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            }));

            modal.querySelectorAll('[data-tutup]').forEach(el => el.addEventListener('click', tutup));
            modal.addEventListener('click', e => { if (e.target === modal) tutup(); });
            document.addEventListener('keydown', e => { if (e.key === 'Escape') tutup(); });
        })();
    </script>
</div>
