@php
    $log = \App\Models\Reservasi::with(['user', 'barber'])
        ->when(request('res_status'), fn ($q, $v) => $q->where('status', $v))
        ->when(request('res_tanggal'), fn ($q, $v) => $q->whereDate('reservation_date', $v))
        ->orderByRaw("case when status = 'pending' then 0 else 1 end")->orderByDesc('reservation_date')->orderByDesc('time_slot')
        ->paginate(10, ['*'], 'reservasi_page')->withQueryString()->fragment('reservasi');
@endphp
<div class="flex flex-col justify-between gap-4 md:flex-row md:items-end">
    <div><p class="eyebrow text-mute">Update status pelanggan</p><h1 class="display mt-2 text-4xl md:text-5xl">Log <span class="text-flame">reservasi.</span></h1></div>
    <span class="inline-flex items-center gap-2 self-start rounded-full bg-flame px-4 py-2 text-xs font-bold uppercase text-snow md:self-auto">{{ $menunggu }} menunggu persetujuan</span>
</div>
@if (session('pesan_reservasi'))<div class="{{ $ok }}">{{ session('pesan_reservasi') }}</div>@endif
@if (session('error_reservasi'))<div class="mt-6 rounded-2xl bg-red-100 px-4 py-3 text-sm font-semibold text-red-700">{{ session('error_reservasi') }}</div>@endif

<form method="GET" action="{{ route('admin.dashboard') }}#reservasi" class="mt-6 flex flex-wrap items-center gap-2">
    <select name="res_status" onchange="this.form.submit()" class="field !w-auto"><option value="">Semua status</option>@foreach ($statusInfo as $k => $i)<option value="{{ $k }}" @selected(request('res_status') === $k)>{{ $i[0] }}</option>@endforeach</select>
    <input type="date" name="res_tanggal" value="{{ request('res_tanggal') }}" onchange="this.form.submit()" class="field !w-auto">
    @if (request()->filled('res_status') || request()->filled('res_tanggal'))<a href="{{ route('admin.dashboard') }}#reservasi" class="text-xs font-bold text-mute hover:text-ink">Reset</a>@endif
</form>

<div class="mt-4 {{ $wrap }}">
    <table class="w-full whitespace-nowrap text-left text-sm">
        <thead class="border-b border-ink/10 text-xs uppercase tracking-wider text-mute"><tr>@foreach (['No', 'Kode', 'Pelanggan', 'Barber', 'Jadwal', 'Status', 'Aksi'] as $h)<th class="{{ $th }}">{{ $h }}</th>@endforeach</tr></thead>
        <tbody class="divide-y divide-ink/10">
            @forelse ($log as $r)
                @php
                    [$lb, $bd] = $statusInfo[$r->status] ?? [$r->status, 'bg-ink/10'];
                    $kode = '#RSV-' . str_pad($r->id, 3, '0', STR_PAD_LEFT);
                    $tgl = \Illuminate\Support\Carbon::parse($r->reservation_date);
                    $jam = substr($r->time_slot, 0, 5);
                @endphp
                <tr>
                    <td class="px-5 py-4 text-mute">{{ $log->firstItem() + $loop->index }}</td>
                    <td class="px-5 py-4 font-bold">{{ $kode }}</td>
                    <td class="px-5 py-4"><span class="font-bold">{{ $r->user->name ?? '-' }}</span><p class="text-xs text-mute">{{ '@' . ($r->user->username ?? '-') }}</p></td>
                    <td class="px-5 py-4">{{ $r->barber->name ?? '-' }}</td>
                    <td class="px-5 py-4"><span class="font-bold">{{ $tgl->locale('id')->translatedFormat('d M Y') }}</span><p class="text-xs text-mute">{{ $jam }} WIB</p></td>
                    <td class="px-5 py-4"><span class="rounded-full px-3 py-1 text-xs font-bold {{ $bd }}">{{ $lb }}</span></td>
                    <td class="px-5 py-4"><div class="flex items-center gap-2">
                        @if ($r->status === 'pending')
                            <form method="POST" action="{{ route('admin.reservations.update', $r) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="confirmed"><button type="submit" class="rounded-full bg-ink px-3 py-1.5 text-xs font-bold text-snow hover:bg-flame">Konfirmasi</button></form>
                        @endif
                        <button type="button" class="btn-detail-res {{ $btn }}" data-kode="{{ $kode }}" data-user="{{ $r->user->name ?? '-' }}" data-email="{{ $r->user->email ?? '-' }}" data-barber="{{ $r->barber->name ?? '-' }}"
                            data-tanggal="{{ $tgl->locale('id')->translatedFormat('l, d M Y') }}" data-jam="{{ $jam }} WIB" data-status="{{ $lb }}" data-catatan="{{ $r->notes }}" data-dibuat="{{ $r->created_at?->translatedFormat('d M Y, H:i') }}">Detail</button>
                        @if (in_array($r->status, ['pending', 'confirmed'], true))
                            <form method="POST" action="{{ route('admin.reservations.update', $r) }}" onsubmit="return confirm('Yakin batalkan reservasi ini?')">@csrf @method('PATCH')<input type="hidden" name="status" value="cancelled"><button type="submit" class="{{ $btnRed }}">Batalkan</button></form>
                        @endif
                    </div></td>
                </tr>
            @empty<tr><td colspan="7" class="px-5 py-14 text-center text-mute">Belum ada reservasi masuk.</td></tr>@endforelse
        </tbody>
    </table>
    @if ($log->hasPages())<div class="border-t border-ink/10 px-5 py-4">{{ $log->links() }}</div>@endif
</div>

<dialog id="modal-res" class="m-auto w-full max-w-md rounded-3xl bg-paper p-6 shadow-2xl backdrop:bg-ink/60">
    <h2 class="display text-3xl">Detail <span class="text-flame">reservasi.</span></h2>
    <dl class="mt-5 divide-y divide-ink/10 text-sm">@foreach (['kode' => 'Kode', 'user' => 'Pelanggan', 'email' => 'Email', 'barber' => 'Barber', 'tanggal' => 'Tanggal', 'jam' => 'Jam', 'status' => 'Status', 'dibuat' => 'Dibuat'] as $k => $l)<div class="flex justify-between gap-4 py-2"><dt class="text-mute">{{ $l }}</dt><dd id="dr-{{ $k }}" class="text-right font-bold"></dd></div>@endforeach</dl>
    <p class="eyebrow mt-4 text-mute">Catatan</p><p id="dr-catatan" class="mt-1 min-h-11 rounded-xl bg-snow px-3 py-2.5 text-sm"></p>
    <button type="button" id="dr-tutup" class="mt-5 w-full rounded-full bg-ink py-2.5 text-sm font-bold uppercase text-snow hover:bg-flame">Tutup</button>
</dialog>
@push('scripts')
<script>
(() => {
    const m = document.getElementById('modal-res');
    document.querySelectorAll('.btn-detail-res').forEach(b => b.addEventListener('click', () => {
        ['kode', 'user', 'email', 'barber', 'tanggal', 'jam', 'status', 'dibuat', 'catatan'].forEach(k => document.getElementById('dr-' + k).textContent = (b.dataset[k] || '').trim() || (k === 'catatan' ? 'Tidak ada catatan tambahan.' : '-'));
        m.showModal();
    }));
    document.getElementById('dr-tutup').addEventListener('click', () => m.close());
})();
</script>
@endpush
