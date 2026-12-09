@extends('layouts.admin')
@section('title', 'Dashboard Admin - Rusdi Cut')

@php
    $now = \Illuminate\Support\Carbon::now('Asia/Jakarta');
    $hari = $now->toDateString();
    $statusInfo = [
        'pending'   => ['Menunggu',     'border border-flame text-flame'],
        'confirmed' => ['Dikonfirmasi', 'bg-ink text-snow'],
        'done'      => ['Selesai',      'bg-flame text-snow'],
        'rejected'  => ['Ditolak',      'bg-ink/10 text-mute line-through'],
        'cancelled' => ['Dibatalkan',   'bg-ink/10 text-mute line-through'],
    ];
    $wrap = 'min-w-0 overflow-x-auto rounded-3xl bg-snow';
    $th = 'px-5 py-4 font-semibold';
    $btn = 'rounded-full border border-ink/20 px-3 py-1.5 text-xs font-bold hover:border-ink';
    $btnRed = 'rounded-full border border-red-200 px-3 py-1.5 text-xs font-bold text-red-600 hover:bg-red-50';
    $ok = 'mt-6 rounded-2xl bg-green-100 px-4 py-3 text-sm font-semibold text-green-800';

    $hariIni = \App\Models\Reservasi::with(['user', 'barber', 'service'])->whereDate('reservation_date', $hari)->orderBy('time_slot')->get();
    $menunggu = \App\Models\Reservasi::where('status', 'pending')->count();
    $harga = \App\Models\Service::where('is_active', true)->orderBy('id')->value('price') ?? 0;
    $omzet = $hariIni->whereNotIn('status', ['cancelled', 'rejected'])->sum(fn ($r) => $r->service ? (float) $r->service->price : $harga);
    $minggu = collect(range(6, 0))->map(fn ($i) => $now->copy()->subDays($i));
    $hitung = \App\Models\Reservasi::whereBetween('reservation_date', [$minggu->first()->toDateString(), $hari])->whereNotIn('status', ['cancelled', 'rejected'])->get()
        ->groupBy(fn ($r) => \Illuminate\Support\Carbon::parse($r->reservation_date)->toDateString())->map->count();
    $maks = max(1, $minggu->map(fn ($d) => $hitung[$d->toDateString()] ?? 0)->max());
    $stokTipis = \App\Models\Product::where('is_active', true)->where('stock', '<', 5)->orderBy('stock')->get();
    $kartu = [
        ['Reservasi hari ini', str_pad($hariIni->count(), 2, '0', STR_PAD_LEFT), 'calendar-check', 'bg-ink text-snow'],
        ['Perlu konfirmasi', str_pad($menunggu, 2, '0', STR_PAD_LEFT), 'clock', 'bg-flame text-snow'],
        ['Estimasi omzet', 'Rp ' . number_format($omzet, 0, ',', '.'), 'wallet', 'bg-snow'],
        ['Barber aktif', str_pad(\App\Models\Barber::active()->count(), 2, '0', STR_PAD_LEFT), 'scissors', 'bg-snow'],
    ];
@endphp

@section('page')
<section id="tab-dashboard" class="panel rise flex flex-col gap-6">
    <div class="flex flex-col justify-between gap-4 md:flex-row md:items-end">
        <div>
            <p class="eyebrow text-mute">{{ $now->locale('id')->translatedFormat('l, d F Y') }}</p>
            <h1 class="display mt-2 text-4xl md:text-5xl">Halo, <span class="text-flame">Admin.</span></h1>
        </div>
        <x-pill href="#reservasi" variant="flame">Log reservasi</x-pill>
    </div>

    <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
        @foreach ($kartu as [$l, $v, $i, $c])
            <article class="flex flex-col gap-6 rounded-2xl {{ $c }} p-5">
                <div class="flex items-start justify-between">
                    <p class="eyebrow opacity-80">{{ $l }}</p>
                    <i data-lucide="{{ $i }}" class="h-5 w-5 opacity-80"></i>
                </div>
                <p class="display {{ strlen($v) > 6 ? 'text-2xl md:text-3xl' : 'text-5xl' }}">{{ $v }}</p>
            </article>
        @endforeach
    </div>

    <div class="grid gap-4 lg:grid-cols-3">
        <article class="min-w-0 rounded-2xl bg-snow p-5 md:p-6 lg:col-span-2">
            <div class="mb-4 flex items-center justify-between">
                <h2 class="display text-2xl">Antrean hari ini</h2>
                <a href="#reservasi" class="eyebrow hover:text-flame">Semua &rarr;</a>
            </div>
            <ul>
                @forelse ($hariIni as $r)
                    <li class="flex flex-wrap items-center gap-3 border-t border-ink/10 py-3 sm:flex-nowrap sm:gap-4">
                        <span class="display w-14 shrink-0 text-xl sm:w-16">{{ substr($r->time_slot, 0, 5) }}</span>
                        @if ($r->barber)
                            <img src="{{ asset('img/barber-' . ((($r->barber->id - 1) % 3) + 1) . '.png') }}" alt="{{ $r->barber->name }}" class="h-9 w-9 shrink-0 rounded-full bg-ink/10 object-cover object-top">
                        @endif
                        <span class="min-w-0 flex-1">
                            <span class="block truncate font-bold">{{ $r->user->name ?? '-' }}</span>
                            <span class="block truncate text-sm text-mute">{{ $r->service?->name ? $r->service->name . ' · ' : '' }}{{ $r->barber->name ?? '-' }}</span>
                        </span>
                        <span class="shrink-0 rounded-full px-3 py-1 text-xs font-bold uppercase tracking-wide {{ $statusInfo[$r->status][1] ?? '' }}">{{ $statusInfo[$r->status][0] ?? $r->status }}</span>
                    </li>
                @empty
                    <li class="border-t border-ink/10 py-6 text-sm text-mute">Belum ada reservasi hari ini.</li>
                @endforelse
            </ul>
        </article>

        <div class="flex min-w-0 flex-col gap-4">
            <article class="rounded-2xl bg-ink p-5 text-snow md:p-6">
                <h2 class="display text-2xl">Reservasi 7 hari</h2>
                <div class="mt-6 flex h-36 items-end gap-2" role="img" aria-label="Grafik reservasi tujuh hari terakhir">
                    @foreach ($minggu as $d)@php $n = $hitung[$d->toDateString()] ?? 0; @endphp
                        <div class="flex h-full flex-1 flex-col items-center justify-end gap-2">
                            <span class="text-xs">{{ $n }}</span>
                            <div class="w-full rounded-md {{ $loop->last ? 'bg-flame' : 'bg-snow/20' }}" style="height: {{ max(4, $n / $maks * 100) }}%"></div>
                            <span class="text-xs text-snow/50">{{ $d->locale('id')->translatedFormat('D') }}</span>
                        </div>
                    @endforeach
                </div>
            </article>

            <article class="rounded-2xl bg-snow p-5 md:p-6">
                <div class="flex items-center gap-2 text-flame">
                    <i data-lucide="triangle-alert" class="h-4 w-4"></i>
                    <h2 class="eyebrow">Stok menipis</h2>
                </div>
                @forelse ($stokTipis as $p)
                    <div class="mt-3 flex items-center justify-between">
                        <span class="font-bold">{{ $p->name }}</span>
                        <span class="text-sm font-bold text-flame">{{ $p->stock }} tersisa</span>
                    </div>
                @empty
                    <p class="mt-3 text-sm text-mute">Semua stok aman.</p>
                @endforelse
                <a href="#produk" class="mt-4 inline-block text-sm font-bold hover:text-flame">Kelola produk &rarr;</a>
            </article>
        </div>
    </div>
</section>

@foreach (['layanan' => 'service', 'barber' => 'barber', 'jadwal' => 'schedule', 'reservasi' => 'reservation', 'katalog' => 'order', 'produk' => 'product', 'akun' => 'akun'] as $tab => $file)
    <section id="tab-{{ $tab }}" class="panel rise hidden">@include('admin.' . $file)</section>
@endforeach
@endsection
