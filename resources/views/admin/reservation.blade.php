@php
    $log = \App\Models\Reservasi::with(['user', 'barber', 'products', 'service'])
        ->when(request('res_status'), fn ($q, $v) => $q->where('status', $v))
        ->when(request('res_tanggal'), fn ($q, $v) => $q->whereDate('reservation_date', $v))
        ->orderByRaw("case when status = 'pending' then 0 else 1 end")->orderByDesc('reservation_date')->orderByDesc('time_slot')
        ->paginate(10, ['*'], 'reservasi_page')->withQueryString()->fragment('reservasi');
    $counts = \App\Models\Reservasi::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');
    $totalSemua = $counts->sum();
@endphp

<div class="flex flex-col justify-between gap-4 md:flex-row md:items-end">
    <div>
        <p class="eyebrow text-mute">Update status pelanggan</p>
        <h1 class="display mt-2 text-4xl md:text-5xl">Log <span class="text-flame">reservasi.</span></h1>
    </div>
    <span class="inline-flex items-center gap-2 self-start rounded-full bg-flame px-4 py-2 text-xs font-bold uppercase text-snow md:self-auto">{{ $menunggu }} menunggu persetujuan</span>
</div>
@if (session('pesan_reservasi'))<div class="{{ $ok }}">{{ session('pesan_reservasi') }}</div>@endif
@if (session('error_reservasi'))<div class="mt-6 rounded-2xl bg-red-100 px-4 py-3 text-sm font-semibold text-red-700">{{ session('error_reservasi') }}</div>@endif

<div class="mt-6 flex flex-col justify-between gap-4 lg:flex-row lg:items-center">
    <div class="no-scrollbar flex gap-2 overflow-x-auto pb-1">
        @foreach (['' => ['Semua', $totalSemua], 'pending' => ['Menunggu', $counts['pending'] ?? 0], 'confirmed' => ['Dikonfirmasi', $counts['confirmed'] ?? 0], 'done' => ['Selesai', $counts['done'] ?? 0], 'cancelled' => ['Dibatalkan', $counts['cancelled'] ?? 0]] as $kode => [$label, $jml])
            <a href="{{ route('admin.dashboard', array_filter(['res_status' => $kode ?: null, 'res_tanggal' => request('res_tanggal')])) }}#reservasi"
               class="shrink-0 rounded-full px-4 py-2 text-xs font-bold uppercase transition-colors {{ request('res_status', '') === $kode ? 'bg-ink text-snow' : 'bg-snow hover:bg-ink/5' }}">
                {{ $label }} <span class="opacity-60">{{ $jml }}</span>
            </a>
        @endforeach
    </div>

    <div class="flex flex-wrap items-center gap-2">
        <label class="relative">
            <span class="sr-only">Cari reservasi</span>
            <span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-mute"><i data-lucide="search" class="h-4 w-4"></i></span>
            <input type="search" id="res-cari" placeholder="Cari kode, pelanggan, barber..." class="field !rounded-full !pl-10 sm:!w-64">
        </label>
        <form method="GET" action="{{ route('admin.dashboard') }}#reservasi" class="flex items-center gap-2">
            @if (request('res_status'))<input type="hidden" name="res_status" value="{{ request('res_status') }}">@endif
            <input type="date" name="res_tanggal" value="{{ request('res_tanggal') }}" onchange="this.form.submit()" class="field !w-auto !rounded-full">
            @if (request()->filled('res_status') || request()->filled('res_tanggal'))
                <a href="{{ route('admin.dashboard') }}#reservasi" class="text-xs font-bold text-mute hover:text-ink">Reset</a>
            @endif
        </form>
    </div>
</div>

<div class="mt-4 {{ $wrap }}">
    <table class="w-full whitespace-nowrap text-left text-sm">
        <thead class="border-b border-ink/10 text-xs uppercase tracking-wider text-mute">
            <tr>@foreach (['Kode', 'Pelanggan', 'Layanan & Produk', 'Barber', 'Jadwal', 'Status', 'Aksi'] as $h)<th class="{{ $th }}">{{ $h }}</th>@endforeach</tr>
        </thead>
        <tbody class="divide-y divide-ink/10">
            @forelse ($log as $r)
                @php
                    [$lb, $bd] = $statusInfo[$r->status] ?? [$r->status, 'bg-ink/10'];
                    $kode = '#RSV-' . str_pad($r->id, 3, '0', STR_PAD_LEFT);
                    $tgl = \Illuminate\Support\Carbon::parse($r->reservation_date);
                    $jam = substr($r->time_slot, 0, 5);
                    $daftarProduk = $r->products->map(fn ($p) => [
                        'nama'     => $p->name,
                        'qty'      => (int) $p->pivot->quantity,
                        'subtotal' => (float) $p->pivot->unit_price * (int) $p->pivot->quantity,
                    ])->values();
                @endphp
                <tr class="res-baris hover:bg-paper/40" data-cari="{{ mb_strtolower($kode . ' ' . ($r->user->name ?? '') . ' ' . ($r->user->username ?? '') . ' ' . ($r->barber->name ?? '')) }}">
                    <td class="px-5 py-4 font-black">{{ $kode }}</td>
                    <td class="px-5 py-4"><span class="font-bold">{{ $r->user->name ?? '-' }}</span><p class="text-xs text-mute">{{ '@' . ($r->user->username ?? '-') }}</p></td>
                    <td class="whitespace-normal px-5 py-4 text-xs">
                        @if ($r->service)
                            <p class="font-bold text-ink">{{ $r->service->name }}</p>
                        @endif
                        @forelse ($daftarProduk as $item)
                            <p class="leading-5 text-mute">{{ $item['nama'] }} &times;{{ $item['qty'] }}</p>
                        @empty
                            @if (! $r->service)<span class="text-mute">-</span>@endif
                        @endforelse
                    </td>
                    <td class="px-5 py-4">
                        <span class="flex items-center gap-2">
                            @if ($r->barber)
                                <img src="{{ asset('img/barber-' . ((($r->barber->id - 1) % 3) + 1) . '.png') }}" alt="" class="h-7 w-7 rounded-full bg-ink/10 object-cover object-top">
                            @endif
                            {{ $r->barber->name ?? '-' }}
                        </span>
                    </td>
                    <td class="px-5 py-4"><span class="font-bold">{{ $tgl->locale('id')->translatedFormat('d M Y') }}</span><p class="text-xs text-mute">{{ $jam }} WIB</p></td>
                    <td class="px-5 py-4"><span class="rounded-full px-3 py-1 text-xs font-bold uppercase tracking-wide {{ $bd }}">{{ $lb }}</span></td>
                    <td class="px-5 py-4">
                        <div class="flex items-center gap-2">
                            @if ($r->status === 'pending')
                                <form method="POST" action="{{ route('admin.reservations.update', $r) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="confirmed"><button type="submit" class="rounded-full bg-ink px-3 py-1.5 text-xs font-bold text-snow hover:bg-flame">Konfirmasi</button></form>
                            @endif
                            <button type="button" class="btn-detail-res {{ $btn }}" data-kode="{{ $kode }}" data-user="{{ $r->user->name ?? '-' }}" data-email="{{ $r->user->email ?? '-' }}" data-barber="{{ $r->barber->name ?? '-' }}"
                                data-tanggal="{{ $tgl->locale('id')->translatedFormat('l, d M Y') }}" data-jam="{{ $jam }} WIB" data-status="{{ $lb }}" data-catatan="{{ $r->notes }}" data-produk="{{ $daftarProduk->toJson() }}" data-dibuat="{{ $r->created_at?->translatedFormat('d M Y, H:i') }}">Detail</button>
                            @if (in_array($r->status, ['pending', 'confirmed'], true))
                                <form method="POST" action="{{ route('admin.reservations.update', $r) }}" onsubmit="return confirm('Yakin batalkan reservasi ini?')">@csrf @method('PATCH')<input type="hidden" name="status" value="cancelled"><button type="submit" class="{{ $btnRed }}">Batalkan</button></form>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="px-5 py-14 text-center text-mute">Belum ada reservasi masuk.</td></tr>
            @endforelse
        </tbody>
    </table>
    @if ($log->hasPages())<div class="border-t border-ink/10 px-5 py-4">{{ $log->links() }}</div>@endif
</div>

<dialog id="modal-res" class="m-auto w-full max-w-md rounded-3xl bg-paper p-6 shadow-2xl backdrop:bg-ink/60">
    <h2 class="display text-3xl">Detail <span class="text-flame">reservasi.</span></h2>
    <dl class="mt-5 divide-y divide-ink/10 text-sm">
        @foreach (['kode' => 'Kode', 'user' => 'Pelanggan', 'email' => 'Email', 'barber' => 'Barber', 'tanggal' => 'Tanggal', 'jam' => 'Jam', 'status' => 'Status', 'dibuat' => 'Dibuat'] as $k => $l)
            <div class="flex justify-between gap-4 py-2"><dt class="text-mute">{{ $l }}</dt><dd id="dr-{{ $k }}" class="text-right font-bold"></dd></div>
        @endforeach
    </dl>
    <p class="eyebrow mt-4 text-mute">Produk dipesan</p>
    <div id="dr-produk" class="mt-1 min-h-11 rounded-xl bg-snow px-3 py-2.5 text-sm"></div>
    <p class="eyebrow mt-4 text-mute">Catatan</p>
    <p id="dr-catatan" class="mt-1 min-h-11 rounded-xl bg-snow px-3 py-2.5 text-sm"></p>
    <button type="button" id="dr-tutup" class="mt-5 w-full rounded-full bg-ink py-2.5 text-sm font-bold uppercase text-snow hover:bg-flame">Tutup</button>
</dialog>

@push('scripts')
<script>
(() => {
    const m = document.getElementById('modal-res');
    const rupiah = n => 'Rp ' + Number(n || 0).toLocaleString('id-ID');

    document.querySelectorAll('.btn-detail-res').forEach(b => b.addEventListener('click', () => {
        ['kode', 'user', 'email', 'barber', 'tanggal', 'jam', 'status', 'dibuat', 'catatan'].forEach(k => {
            document.getElementById('dr-' + k).textContent = (b.dataset[k] || '').trim() || (k === 'catatan' ? 'Tidak ada catatan tambahan.' : '-');
        });
        const wadah = document.getElementById('dr-produk');
        wadah.replaceChildren();
        let daftar = [];
        try { daftar = JSON.parse(b.dataset.produk || '[]'); } catch (e) {}
        if (!daftar.length) {
            wadah.textContent = 'Tidak ada produk dipesan.';
        } else {
            let total = 0;
            daftar.forEach(item => {
                total += item.subtotal;
                const row = document.createElement('div'); row.className = 'flex justify-between gap-3 py-0.5';
                const l = document.createElement('span'); l.textContent = item.nama + ' ×' + item.qty;
                const r = document.createElement('span'); r.className = 'font-bold'; r.textContent = rupiah(item.subtotal);
                row.append(l, r); wadah.appendChild(row);
            });
            const sum = document.createElement('div'); sum.className = 'mt-1.5 flex justify-between gap-3 border-t border-ink/10 pt-1.5 font-bold';
            const sl = document.createElement('span'); sl.textContent = 'Total produk';
            const sr = document.createElement('span'); sr.textContent = rupiah(total);
            sum.append(sl, sr); wadah.appendChild(sum);
        }
        m.showModal();
    }));
    document.getElementById('dr-tutup').addEventListener('click', () => m.close());

    const cari = document.getElementById('res-cari');
    if (cari) {
        cari.addEventListener('input', e => {
            const q = e.target.value.trim().toLowerCase();
            document.querySelectorAll('.res-baris').forEach(row => row.classList.toggle('hidden', !row.dataset.cari.includes(q)));
        });
    }
})();
</script>
@endpush
