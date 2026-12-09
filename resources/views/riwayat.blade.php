@php
    $label = \App\Http\Controllers\ReservasiPelangganController::STATUS;
    $badge = [
        'pending'   => 'border border-flame text-flame',
        'confirmed' => 'bg-ink text-snow',
        'done'      => 'bg-flame text-snow',
        'rejected'  => 'bg-ink/10 text-mute line-through',
        'cancelled' => 'bg-ink/10 text-mute line-through',
    ];
    $biayaLayanan = \App\Models\Service::where('is_active', true)->orderBy('id')->value('price') ?? 0;
@endphp

<section id="tab-riwayat" class="panel hidden">
    <div class="flex flex-col justify-between gap-6 md:flex-row md:items-end">
        <div>
            <p class="eyebrow text-flame">Riwayat</p>
            <h1 class="display mt-2 text-balance text-4xl md:text-6xl">Riwayat<br><span class="text-flame">&rarr;</span> Reservasi.</h1>
        </div>
        <x-pill :href="route('dashboard') . '#reservasi'" variant="flame">Reservasi baru</x-pill>
    </div>

    <div class="no-scrollbar mt-8 flex gap-2 overflow-x-auto pb-1" role="tablist" aria-label="Filter status reservasi">
        @foreach (['all' => 'Semua', 'pending' => 'Menunggu', 'confirmed' => 'Disetujui', 'done' => 'Selesai', 'cancelled' => 'Dibatalkan'] as $k => $v)
            <button type="button" role="tab" data-r-filter="{{ $k }}" aria-selected="{{ $k === 'all' ? 'true' : 'false' }}"
                    class="r-filter-tab shrink-0 rounded-full px-4 py-2 text-sm font-bold uppercase transition-colors {{ $k === 'all' ? 'bg-ink text-snow' : 'bg-snow hover:bg-ink/5' }}">
                {{ $v }}
            </button>
        @endforeach
    </div>

    <ul id="r-hist-list" class="mt-6 flex flex-col gap-3">
        @forelse ($riwayat as $r)
            @php
                $tgl = \Illuminate\Support\Carbon::parse($r->reservation_date);
                $hargaJasa = $r->service ? (float) $r->service->price : $biayaLayanan;
                $totalRes = $hargaJasa + $r->products->sum(fn ($p) => (float) $p->pivot->unit_price * (int) $p->pivot->quantity);
                $batal = in_array($r->status, ['cancelled', 'rejected'], true);
            @endphp
            <li data-r-status="{{ $r->status }}" class="r-hist-item grid grid-cols-[auto_1fr] items-center gap-4 rounded-2xl bg-snow p-4 md:grid-cols-[auto_1fr_auto_auto] md:gap-6 md:p-5">
                <div class="w-16 rounded-xl py-2 text-center md:w-20 {{ $batal ? 'bg-paper text-mute' : 'bg-ink text-snow' }}">
                    <span class="display block text-3xl">{{ $tgl->format('d') }}</span>
                    <span class="eyebrow block {{ $batal ? '' : 'text-flame' }}">{{ $tgl->locale('id')->translatedFormat('M') }}</span>
                </div>

                <div class="min-w-0">
                    <p class="eyebrow text-mute">#RSV-{{ str_pad($r->id, 3, '0', STR_PAD_LEFT) }} · {{ substr($r->time_slot, 0, 5) }} WIB</p>
                    <h3 class="display mt-1 text-xl md:text-2xl {{ $batal ? 'text-mute' : '' }}">{{ $r->service->name ?? $r->barber->name ?? '-' }}</h3>
                    <p class="mt-1 text-sm text-mute">
                        bersama {{ $r->barber->name ?? '-' }}
                        @if ($r->products->isNotEmpty())
                            · +{{ $r->products->sum(fn ($p) => (int) $p->pivot->quantity) }} produk
                        @endif
                    </p>
                </div>

                <div class="col-span-2 flex items-center justify-between gap-2 md:col-span-1 md:flex-col md:items-end">
                    <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-bold uppercase tracking-wide {{ $badge[$r->status] ?? 'bg-ink/10 text-ink' }}">
                        {{ $label[$r->status][0] ?? $r->status }}
                    </span>
                    <span class="font-bold">Rp {{ number_format($totalRes, 0, ',', '.') }}</span>
                </div>

                <div class="col-span-2 flex justify-end gap-2 md:col-span-1">
                    <a href="{{ route('reservasi.show', $r) }}" class="rounded-full bg-ink px-4 py-2 text-xs font-bold uppercase text-snow transition-colors hover:bg-flame">Detail</a>
                    @if ($r->status === 'pending')
                        <form method="POST" action="{{ route('reservasi.batal', $r) }}" onsubmit="return confirm('Yakin batalkan reservasi ini?')">
                            @csrf @method('PATCH')
                            <button type="submit" class="rounded-full border border-ink/20 px-4 py-2 text-xs font-bold uppercase transition-colors hover:border-flame hover:text-flame">Batalkan</button>
                        </form>
                    @endif
                </div>
            </li>
        @empty
            <li class="rounded-2xl bg-snow p-10 text-center text-mute">Belum ada riwayat reservasi.</li>
        @endforelse
    </ul>
</section>

@push('scripts')
<script>
(() => {
    document.querySelectorAll('.r-filter-tab').forEach(btn => btn.addEventListener('click', () => {
        const f = btn.dataset.rFilter;
        document.querySelectorAll('.r-filter-tab').forEach(t => {
            const on = t === btn;
            t.setAttribute('aria-selected', on ? 'true' : 'false');
            t.className = 'r-filter-tab shrink-0 rounded-full px-4 py-2 text-sm font-bold uppercase transition-colors ' + (on ? 'bg-ink text-snow' : 'bg-snow hover:bg-ink/5');
        });
        document.querySelectorAll('.r-hist-item').forEach(item => {
            const st = item.dataset.rStatus;
            const show = f === 'all' || st === f || (f === 'cancelled' && st === 'rejected');
            item.classList.toggle('hidden', !show);
        });
    }));
})();
</script>
@endpush
