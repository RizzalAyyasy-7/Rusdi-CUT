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
@endphp

@section('page')
<<<<<<< HEAD
<section id="tab-about" class="panel rise flex flex-col gap-8">
    <div class="flex flex-col justify-between gap-6 md:flex-row md:items-end">
        <div>
            <p class="eyebrow text-mute">Dashboard pelanggan</p>
            <h1 class="display mt-2 text-5xl md:text-7xl">Halo,<br><span class="text-flame">{{ $namaDepan }}.</span></h1>
        </div>
        <x-pill :href="route('dashboard') . '#reservasi'" variant="flame">Reservasi baru</x-pill>
    </div>

    <div class="grid gap-4 md:grid-cols-3">
        <article class="flex flex-col gap-8 rounded-3xl bg-ink p-6 text-snow md:col-span-2 md:p-8">
            <div class="flex items-start justify-between gap-4">
                <p class="eyebrow text-flame">Reservasi berikutnya</p>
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
                            <img src="{{ asset('img/barber-' . ((($upcoming->barber->id - 1) % 3) + 1) . '.png') }}" alt="{{ $upcoming->barber->name }}" class="h-14 w-14 rounded-full bg-snow/10 object-cover object-top">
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

        <article class="flex flex-col justify-between gap-6 rounded-3xl bg-flame p-6 text-snow md:p-8">
            <p class="eyebrow">Kunjungan selesai</p>
            <p class="display text-7xl">{{ str_pad($selesaiCount, 2, '0', STR_PAD_LEFT) }}</p>
            <p class="text-sm leading-relaxed">Total sesi grooming selesai bersama capster Rusdi Cut.</p>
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
                <h2 class="display text-balance text-3xl md:text-4xl">Rekomendasi<br><span class="text-flame">&rarr;</span> Untuk rambutmu.</h2>
                <a href="#katalog" class="eyebrow hover:text-flame">Lihat semua</a>
            </div>
            <div class="grid grid-cols-2 gap-4 md:grid-cols-4">
                @foreach ($products->take(4) as $p)
                    <article class="group flex flex-col overflow-hidden rounded-2xl bg-snow">
                        <div class="relative aspect-square overflow-hidden bg-paper">
                            <img src="{{ asset('img/prod-' . ((($p->id - 1) % 4) + 1) . '.png') }}" alt="{{ $p->name }}" class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105">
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
=======
<section id="tab-about" class="panel rise">
    <p class="eyebrow text-flame">Halo, {{ auth()->user()->username }}</p>
    <h1 class="display mt-2 text-balance text-5xl md:text-7xl">Tentang<br><span class="text-flame">Rusdi Cut</span>.</h1>

    <hr style="margin-top: 3rem; border: 0; border-top: 1px solid #c4c3bf">

    <div style="font-size: 1.25rem; margin-top: 3rem; column-gap: 4rem" class="grid gap-4 leading-relaxed text-ink/80 md:grid-cols-2">
        <p>Rusdi Cut adalah usaha jasa pangkas rambut pria independen yang berdedikasi menghadirkan layanan potong rambut berkualitas, presisi, dan terjangkau. Kami mengedepankan standar kerapian tinggi serta kebersihan peralatan demi kenyamanan setiap pelanggan.</p>
        <p>Didukung kapster berpengalaman, kami menyediakan potongan klasik maupun modern, pencucian rambut, hingga perawatan jenggot dan kumis. Penampilan yang rapi meningkatkan kepercayaan diri dalam aktivitas harian.</p>
    </div>

    <hr style="margin-top: 4rem; border: 0; border-top: 1px solid #c4c3bf">

    <div style="margin-top: 4rem" class="grid gap-px overflow-hidden rounded-3xl bg-ink/15 md:grid-cols-3">
        @foreach ([['map-pin', 'Alamat', 'Jl. Ngawi Selatan Timur No. 6969'], ['clock', 'Jam operasional', 'Setiap hari 09.00 – 21.00 WIB'], ['phone', 'Kontak', '0812-3456-7890']] as [$ic, $t, $v])
            <div class="bg-snow p-6"><p class="eyebrow flex items-center gap-2 text-flame"><i data-lucide="{{ $ic }}" class="h-4 w-4"></i>{{ $t }}</p><p class="mt-3 font-bold">{{ $v }}</p></div>
>>>>>>> 39be1a2043efe9d500ded093b708dcb21c61535b
        @endforeach
    </div>
</section>

<section id="tab-reservasi" class="panel hidden">@include('reservasi')</section>
@include('katalog')
@include('riwayat')
@endsection
