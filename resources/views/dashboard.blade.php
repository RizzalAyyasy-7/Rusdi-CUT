@extends('layouts.user')
@section('title', 'Dashboard - Rusdi Cut')

@php
    $namaDepan = \Illuminate\Support\Str::of(auth()->user()->name ?? auth()->user()->username)->explode(' ')->first();
    $upcoming = $riwayat
        ->whereIn('status', ['pending', 'confirmed'])
        ->filter(fn ($r) => \Illuminate\Support\Carbon::parse($r->reservation_date)->toDateString() >= $hariIni)
        ->sortBy(fn ($r) => \Illuminate\Support\Carbon::parse($r->reservation_date)->toDateString() . ' ' . $r->time_slot)
        ->first();
    $selesaiCount = $riwayat->where('status', 'done')->count();
    $statusLabel = \App\Http\Controllers\ReservasiPelangganController::STATUS;
    $statusDark = [
        'pending'   => 'border border-flame text-flame',
        'confirmed' => 'bg-snow text-ink',
    ];
    $badge = [
        'pending'   => 'border border-flame text-flame',
        'confirmed' => 'bg-ink text-snow',
        'done'      => 'bg-flame text-snow',
        'rejected'  => 'bg-ink/10 text-mute line-through',
        'cancelled' => 'bg-ink/10 text-mute line-through',
    ];
    $menungguCount = $riwayat->where('status', 'pending')->count();
    $pesananAktif = \App\Models\Order::where('user_id', auth()->id())->where('status', 'pending')->count();
    $kartu = [
        ['Kunjungan selesai', str_pad($selesaiCount, 2, '0', STR_PAD_LEFT), 'scissors', 'bg-ink text-snow'],
        ['Menunggu konfirmasi', str_pad($menungguCount, 2, '0', STR_PAD_LEFT), 'clock', 'bg-flame text-snow'],
        ['Total reservasi', str_pad($riwayat->count(), 2, '0', STR_PAD_LEFT), 'calendar-check', 'bg-snow'],
        ['Pesanan produk aktif', str_pad($pesananAktif, 2, '0', STR_PAD_LEFT), 'shopping-bag', 'bg-snow'],
    ];
@endphp

@section('page')
<section id="tab-about" class="panel rise flex flex-col gap-6">
    <div class="flex flex-col justify-between gap-4 md:flex-row md:items-end">
        <div>
            <p class="eyebrow text-mute">{{ \Illuminate\Support\Carbon::now('Asia/Jakarta')->locale('id')->translatedFormat('l, d F Y') }}</p>
            <h1 class="display mt-2 text-4xl md:text-5xl">Halo, <span class="text-flame">{{ $namaDepan }}.</span></h1>
        </div>
        <x-pill :href="route('dashboard') . '#reservasi'" variant="flame">Reservasi baru</x-pill>
    </div>

    <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
        @foreach ($kartu as [$l, $v, $i, $c])
            <article class="flex flex-col gap-6 rounded-2xl {{ $c }} p-5">
                <div class="flex items-start justify-between gap-2">
                    <p class="eyebrow opacity-80">{{ $l }}</p>
                    <i data-lucide="{{ $i }}" class="h-5 w-5 shrink-0 opacity-80"></i>
                </div>
                <p class="display text-5xl">{{ $v }}</p>
            </article>
        @endforeach
    </div>

    <div class="grid gap-4 lg:grid-cols-3">
        <article class="flex min-w-0 flex-col gap-8 rounded-2xl bg-ink p-5 text-snow md:p-6 lg:col-span-2">
            <div class="flex items-start justify-between gap-4">
                <h2 class="display text-2xl">Reservasi berikutnya</h2>
                @if ($upcoming)
                    <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-bold uppercase tracking-wide {{ $statusDark[$upcoming->status] ?? 'bg-snow text-ink' }}">
                        {{ $statusLabel[$upcoming->status][0] ?? $upcoming->status }}
                    </span>
                @endif
            </div>
            @if ($upcoming)
                <div class="flex flex-col justify-between gap-6 sm:flex-row sm:items-end">
                    <div>
                        <p class="display text-4xl md:text-6xl">
                            {{ \Illuminate\Support\Carbon::parse($upcoming->reservation_date)->locale('id')->translatedFormat('d M') }}<span class="text-flame"> / </span>{{ substr($upcoming->time_slot, 0, 5) }}
                        </p>
                        <p class="mt-3 leading-relaxed text-snow/70">
                            {{ $upcoming->service?->name ? $upcoming->service->name . ' bersama ' : 'Bersama ' }}{{ $upcoming->barber->name ?? '-' }}@if ($upcoming->barber?->specialization) ({{ $upcoming->barber->specialization }})@endif
                        </p>
                    </div>
                    <div class="flex items-center gap-3">
                        @if ($upcoming->barber)
                            <img src="{{ $upcoming->barber->photoUrl() }}" alt="{{ $upcoming->barber->name }}" class="h-14 w-14 rounded-full bg-snow/10 object-cover object-top">
                        @endif
                        <a href="{{ route('reservasi.show', $upcoming) }}" class="eyebrow hover:text-flame">#RSV-{{ str_pad($upcoming->id, 3, '0', STR_PAD_LEFT) }}</a>
                    </div>
                </div>
            @else
                <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                    <p class="display text-3xl">Belum ada jadwal.</p>
                    <a href="#reservasi" class="eyebrow text-flame hover:underline">Booking sekarang &rarr;</a>
                </div>
            @endif
        </article>

        <article class="min-w-0 rounded-2xl bg-snow p-5 md:p-6">
            <div class="mb-2 flex items-center justify-between">
                <h2 class="display text-2xl">Terakhir</h2>
                <a href="#riwayat" class="eyebrow hover:text-flame">Semua &rarr;</a>
            </div>
            <ul>
                @forelse ($riwayat->take(4) as $r)
                    <li class="flex items-center gap-3 border-t border-ink/10 py-3">
                        <span class="display w-12 shrink-0 text-lg leading-none">
                            {{ \Illuminate\Support\Carbon::parse($r->reservation_date)->format('d') }}
                            <span class="eyebrow block text-flame">{{ \Illuminate\Support\Carbon::parse($r->reservation_date)->locale('id')->translatedFormat('M') }}</span>
                        </span>
                        <span class="min-w-0 flex-1">
                            <span class="block truncate font-bold">{{ $r->service->name ?? $r->barber->name ?? '-' }}</span>
                            <span class="block truncate text-xs text-mute">{{ $r->barber->name ?? '-' }} &middot; {{ substr($r->time_slot, 0, 5) }}</span>
                        </span>
                        <span class="shrink-0 rounded-full px-2.5 py-1 text-[11px] font-bold uppercase tracking-wide {{ $badge[$r->status] ?? 'bg-ink/10 text-ink' }}">{{ $statusLabel[$r->status][0] ?? $r->status }}</span>
                    </li>
                @empty
                    <li class="border-t border-ink/10 py-6 text-sm text-mute">Belum ada reservasi. Buat yang pertama.</li>
                @endforelse
            </ul>
        </article>
    </div>

    <div class="grid gap-4 sm:grid-cols-3">
        @foreach ([
            ['calendar-plus', 'Buat reservasi', 'Pilih barber, tanggal & jam', '#reservasi'],
            ['history', 'Riwayat', 'Lihat semua kunjunganmu', '#riwayat'],
            ['shopping-bag', 'Produk', 'Pomade, oil & hair care', '#katalog'],
        ] as [$ic, $t, $d, $href])
            <a href="{{ $href }}" class="group flex items-center justify-between gap-4 rounded-2xl bg-snow p-5 text-left transition-colors hover:bg-ink hover:text-snow">
                <span class="flex items-center gap-4">
                    <span class="grid h-11 w-11 place-items-center rounded-full bg-paper text-ink transition-colors group-hover:bg-flame group-hover:text-snow">
                        <i data-lucide="{{ $ic }}" class="h-5 w-5"></i>
                    </span>
                    <span>
                        <span class="block font-bold uppercase">{{ $t }}</span>
                        <span class="block text-sm opacity-70">{{ $d }}</span>
                    </span>
                </span>
                <i data-lucide="arrow-up-right" class="h-5 w-5 shrink-0 transition-transform group-hover:rotate-45"></i>
            </a>
        @endforeach
    </div>

    @if ($products->isNotEmpty())
        <div>
            <div class="mb-5 flex items-end justify-between">
                <h2 class="display text-balance text-3xl md:text-4xl">Rekomendasi <span class="text-flame">produk.</span></h2>
                <a href="#katalog" class="eyebrow hover:text-flame">Lihat semua</a>
            </div>
            <div class="grid grid-cols-2 gap-4 md:grid-cols-4">
                @foreach ($products->take(4) as $p)
                    <article class="group flex flex-col overflow-hidden rounded-2xl bg-snow">
                        <div class="relative aspect-square overflow-hidden bg-paper">
                            <img src="{{ $p->imageUrl() }}" alt="{{ $p->name }}" class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105">
                            @if ($p->stock <= 0)
                                <span class="absolute left-3 top-3 rounded-full bg-ink px-3 py-1 text-xs font-bold uppercase text-snow">Habis</span>
                            @endif
                        </div>
                        <div class="flex flex-1 flex-col gap-3 p-4">
                            <div class="flex-1">
                                <h3 class="font-black uppercase leading-tight">{{ $p->name }}</h3>
                                @if ($p->description)
                                    <p class="mt-1 text-sm leading-relaxed text-mute">{{ \Illuminate\Support\Str::limit($p->description, 50) }}</p>
                                @endif
                            </div>
                            <div class="flex items-center justify-between gap-2">
                                <p class="font-bold">Rp {{ number_format($p->price, 0, ',', '.') }}</p>
                                <a href="#katalog" class="grid h-9 w-9 place-items-center rounded-full bg-ink text-snow transition-colors hover:bg-flame" aria-label="Buka katalog {{ $p->name }}">
                                    <i data-lucide="plus" class="h-4 w-4"></i>
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    @endif

    <div class="grid gap-px overflow-hidden rounded-3xl bg-ink/15 md:grid-cols-3">
        @foreach ([['map-pin', 'Alamat', 'Jl. Dharmahusada No. 127'], ['clock', 'Jam operasional', 'Setiap hari 09.00 – 21.00 WIB'], ['phone', 'Kontak', '0812-3456-7890']] as [$ic, $t, $v])
            <div class="bg-snow p-6">
                <p class="eyebrow flex items-center gap-2 text-flame"><i data-lucide="{{ $ic }}" class="h-4 w-4"></i>{{ $t }}</p>
                <p class="mt-3 font-bold">{{ $v }}</p>
            </div>
        @endforeach
    </div>
</section>

<section id="tab-reservasi" class="panel hidden">@include('reservasi')</section>
@include('katalog')
@include('riwayat')
@endsection
