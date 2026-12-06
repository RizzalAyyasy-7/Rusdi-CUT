@php
    $statusMap = \App\Http\Controllers\ReservasiPelangganController::STATUS;
@endphp

<section id="tab-riwayat" class="hidden">
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-textPrimary tracking-tight">Riwayat Reservasi Saya</h1>
        <p class="text-sm text-textMuted mt-1">Daftar riwayat pemesanan jadwal cukur Anda.</p>
    </div>

    <hr class="border-gray-200 mb-8" />

    @if (session('error_pelanggan'))
        <div class="mb-6 px-4 py-3 rounded-md bg-red-50 border border-red-200 text-sm text-red-700">{{ session('error_pelanggan') }}</div>
    @endif

    <div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-gray-50 border-b border-gray-200 text-xs uppercase tracking-wider text-textSecondary">
                <tr>
                    <th class="px-5 py-3 font-semibold">No</th>
                    <th class="px-5 py-3 font-semibold">ID Booking</th>
                    <th class="px-5 py-3 font-semibold">Barber</th>
                    <th class="px-5 py-3 font-semibold">Produk</th>
                    <th class="px-5 py-3 font-semibold">Jadwal</th>
                    <th class="px-5 py-3 font-semibold">Status</th>
                    <th class="px-5 py-3 font-semibold text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($riwayat as $r)
                    @php
                        [$label, $badge] = $statusMap[$r->status] ?? [$r->status, 'bg-gray-200 text-gray-800'];
                        $kode = '#RSV-' . str_pad($r->id, 3, '0', STR_PAD_LEFT);
                        $tanggal = \Illuminate\Support\Carbon::parse($r->reservation_date)->locale('id');
                        $jam = substr($r->time_slot, 0, 5);
                        $daftarProduk = $r->products->map(fn ($p) => [
                            'nama'     => $p->name,
                            'qty'      => (int) $p->pivot->quantity,
                            'subtotal' => (float) $p->pivot->unit_price * (int) $p->pivot->quantity,
                        ])->values();
                    @endphp
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-5 py-4 text-textMuted">{{ $loop->iteration }}</td>
                        <td class="px-5 py-4 font-medium whitespace-nowrap">{{ $kode }}</td>
                        <td class="px-5 py-4 font-medium">{{ $r->barber->name ?? '-' }}</td>
                        <td class="px-5 py-4 min-w-[160px] max-w-[220px]">
                            @forelse ($daftarProduk as $item)
                                <p class="text-xs text-textSecondary leading-5">
                                    {{ $item['nama'] }} <span class="text-textMuted">&times;{{ $item['qty'] }}</span>
                                </p>
                            @empty
                                <span class="text-xs text-textMuted">-</span>
                            @endforelse
                        </td>
                        <td class="px-5 py-4 whitespace-nowrap">
                            <span class="font-medium">{{ $tanggal->translatedFormat('d F Y') }}</span>
                            <p class="text-xs text-textMuted mt-0.5">{{ $jam }} WIB</p>
                        </td>
                        <td class="px-5 py-4">
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold whitespace-nowrap {{ $badge }}">{{ $label }}</span>
                        </td>
                        <td class="px-5 py-4">
                            <div class="flex justify-end items-center gap-3 whitespace-nowrap">
                                <button type="button"
                                        class="btn-detail-riwayat underline text-textPrimary"
                                        data-kode="{{ $kode }}"
                                        data-barber="{{ $r->barber->name ?? '-' }}"
                                        data-tanggal="{{ $tanggal->translatedFormat('l, d F Y') }}"
                                        data-jam="{{ $jam }} WIB"
                                        data-status="{{ $label }}"
                                        data-catatan="{{ $r->notes }}"
                                        data-produk="{{ $daftarProduk->toJson() }}"
                                        data-dibuat="{{ $r->created_at?->locale('id')->translatedFormat('d F Y, H:i') }}">
                                    Detail
                                </button>

                                @if ($r->status === 'pending')
                                    <form method="POST" action="{{ route('reservasi.batal', $r) }}" onsubmit="return confirm('Yakin batalkan reservasi ini?')">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="underline text-red-600">Batal</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-5 py-10 text-center text-textMuted">Belum ada riwayat reservasi.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- MODAL DETAIL --}}
    <div id="detail-riwayat" class="hidden fixed inset-0 z-50 items-center justify-center bg-black/50 p-4">
        <div class="bg-white rounded-lg w-full max-w-md p-6 relative shadow-lg max-h-[90vh] overflow-y-auto">
            <button type="button" data-tutup class="absolute top-4 right-4 text-textMuted hover:text-textPrimary text-xl leading-none">&times;</button>

            <h2 class="text-base font-bold text-textPrimary">Detail Reservasi</h2>
            <p class="text-xs text-textMuted mt-1">Informasi lengkap reservasi Anda.</p>

            <dl class="mt-5 text-sm divide-y divide-gray-100">
                <div class="flex justify-between py-2"><dt class="text-textMuted">ID Booking</dt><dd id="dv-kode" class="font-semibold text-textPrimary"></dd></div>
                <div class="flex justify-between py-2"><dt class="text-textMuted">Barber</dt><dd id="dv-barber" class="font-semibold text-textPrimary"></dd></div>
                <div class="flex justify-between py-2"><dt class="text-textMuted">Tanggal</dt><dd id="dv-tanggal" class="font-semibold text-textPrimary"></dd></div>
                <div class="flex justify-between py-2"><dt class="text-textMuted">Jam</dt><dd id="dv-jam" class="font-semibold text-textPrimary"></dd></div>
                <div class="flex justify-between py-2"><dt class="text-textMuted">Status</dt><dd id="dv-status" class="font-semibold text-textPrimary"></dd></div>
                <div class="flex justify-between py-2"><dt class="text-textMuted">Dibuat</dt><dd id="dv-dibuat" class="font-semibold text-textPrimary"></dd></div>
            </dl>

            <div class="mt-4">
                <p class="text-xs font-semibold text-textMuted">Produk Dipesan</p>
                <div id="dv-produk" class="mt-1 bg-gray-50 border border-gray-100 rounded-md px-3 py-2.5 text-sm text-textSecondary min-h-[44px]"></div>
            </div>

            <div class="mt-4">
                <p class="text-xs font-semibold text-textMuted">Catatan</p>
                <p id="dv-catatan" class="mt-1 bg-gray-50 border border-gray-100 rounded-md px-3 py-2.5 text-sm text-textSecondary min-h-[44px]"></p>
            </div>

            <button type="button" data-tutup class="mt-5 w-full bg-textPrimary text-white text-xs font-semibold px-5 py-2.5 rounded-md hover:opacity-90 transition">
                Tutup
            </button>
        </div>
    </div>

    <script>
        (function () {
            const modal = document.getElementById('detail-riwayat');
            if (!modal) return;

            const isi = (id, nilai) => {
                document.getElementById('dv-' + id).textContent = nilai && nilai.trim() !== '' ? nilai : '-';
            };

            const rupiah = n => 'Rp ' + Number(n).toLocaleString('id-ID');

            const isiProduk = (json) => {
                const wadah = document.getElementById('dv-produk');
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
                    kanan.className = 'text-textMuted';
                    kanan.textContent = rupiah(item.subtotal);

                    baris.append(kiri, kanan);
                    wadah.appendChild(baris);
                });

                const jumlah = document.createElement('div');
                jumlah.className = 'flex justify-between gap-3 pt-1.5 mt-1.5 border-t border-gray-200 font-semibold text-textPrimary';
                const l = document.createElement('span'); l.textContent = 'Total produk';
                const r = document.createElement('span'); r.textContent = rupiah(total);
                jumlah.append(l, r);
                wadah.appendChild(jumlah);
            };

            const tutup = () => {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            };

            document.querySelectorAll('.btn-detail-riwayat').forEach(btn => btn.addEventListener('click', () => {
                const d = btn.dataset;
                ['kode', 'barber', 'tanggal', 'jam', 'status', 'dibuat'].forEach(k => isi(k, d[k]));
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
</section>
