@extends('layouts.app')
@section('title', 'Rusdi Cut Barbershop')

@php
    $tujuanDash = auth()->check()
        ? (auth()->user()->role_id === 1 ? route('admin.dashboard') : route('dashboard'))
        : route('login');
    $tujuanReservasi = auth()->check()
        ? (auth()->user()->role_id === 1 ? route('admin.dashboard') : route('dashboard') . '#reservasi')
        : route('login');
    $tujuanKatalog = auth()->check()
        ? (auth()->user()->role_id === 1 ? route('admin.dashboard') : route('dashboard') . '#katalog')
        : '#produk';
@endphp

@section('content')
<header class="mx-auto flex max-w-7xl items-center justify-between px-4 py-5 md:px-8">
    <x-logo />
    <nav class="hidden items-center gap-8 text-sm font-semibold uppercase tracking-wide md:flex" aria-label="Utama">
        <a href="#barber" class="hover:text-flame">Barber</a>
        <a href="#layanan" class="hover:text-flame">Layanan</a>
        <a href="#produk" class="hover:text-flame">Produk</a>
        <a href="#lokasi" class="hover:text-flame">Lokasi</a>
    </nav>
    @auth
        <x-pill :href="$tujuanDash">Dashboard</x-pill>
    @else
        <x-pill :href="route('login')">Masuk</x-pill>
    @endauth
</header>

<main class="overflow-x-clip">
    <section class="rise mx-auto max-w-7xl px-4 md:px-8">
        <div class="flex items-end justify-between gap-4 pb-6 pt-4">
            <p class="eyebrow max-w-56">Barbershop &amp; Grooming Studio</p>
            <p class="eyebrow hidden text-right sm:block">Setiap hari<br>09.00 — 21.00 WIB</p>
        </div>
        <div class="relative overflow-hidden">
            <div class="relative aspect-[4/5] overflow-hidden rounded-3xl bg-[#d9d8d6] sm:aspect-[16/8]">
                <img src="{{ asset('img/hero.png') }}" alt="Pelanggan Rusdi Cut" class="absolute inset-0 h-full w-full object-cover object-top">
                <div class="absolute right-4 top-4 hidden max-w-52 rounded-2xl bg-snow p-4 sm:block md:right-6 md:top-6">
                    <p class="eyebrow text-flame">Barber aktif</p>
                    <p class="display mt-1 text-3xl">{{ str_pad($barbers->count(), 2, '0', STR_PAD_LEFT) }} Capster</p>
                    <p class="mt-1 text-sm leading-relaxed text-mute">Reservasi online, tanpa antre.</p>
                </div>
            </div>
            <h1 class="wordmark relative z-10 -mt-[8vw] select-none text-[15vw] text-flame xl:-mt-24 xl:text-[11rem]">rusdi cut</h1>
        </div>
        <div class="grid items-end gap-6 py-10 md:grid-cols-3 md:gap-10">
            <p class="display text-balance text-2xl md:col-span-2 md:text-3xl">Potongan presisi, karakter tegas. <span class="text-flame">Rambut yang bicara</span> sebelum kamu.</p>
            <div class="flex flex-wrap gap-3 md:justify-end">
                <x-pill :href="$tujuanReservasi" variant="flame">Reservasi</x-pill>
                <a href="{{ $tujuanKatalog }}" class="inline-flex items-center rounded-full border border-ink/20 px-5 py-2.5 text-sm font-bold uppercase tracking-wide transition-colors hover:border-ink">Katalog</a>
            </div>
        </div>
    </section>

    <section id="barber" class="mx-auto max-w-7xl border-t border-ink/15 px-4 py-16 md:px-8">
        <div class="mb-10 flex flex-col justify-between gap-6 md:flex-row md:items-end">
            <h2 class="display text-balance text-4xl md:text-6xl">Dibuat untuk<br><span class="text-flame">&rarr;</span> Tampilan tajam.</h2>
            <p class="max-w-xs leading-relaxed text-mute">Pilih capster yang paling cocok dengan gayamu saat reservasi.</p>
        </div>
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            @forelse ($barbers as $b)
                <article class="group relative aspect-[3/4] overflow-hidden rounded-2xl bg-ink {{ $loop->index % 3 === 1 ? 'sm:translate-y-8' : '' }}">
                    <img src="{{ asset('img/barber-' . ((($b->id - 1) % 3) + 1) . '.png') }}" alt="Barber {{ $b->name }}" class="absolute inset-0 h-full w-full object-cover transition-transform duration-700 group-hover:scale-105">
                    <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-ink/90 to-transparent p-5 text-snow">
                        <span class="inline-block rounded-full bg-flame px-3 py-1 text-xs font-bold uppercase tracking-wide">{{ $b->specialization }}</span>
                        <h3 class="display mt-3 text-3xl">{{ $b->name }}</h3>
                    </div>
                </article>
            @empty
                <p class="text-mute sm:col-span-3">Belum ada barber yang tersedia.</p>
            @endforelse
        </div>
    </section>

    @if ($services->isNotEmpty())
    <section id="layanan" class="mx-auto max-w-7xl px-4 py-16 md:px-8 md:py-24">
        <div class="mb-10 flex flex-col justify-between gap-6 md:flex-row md:items-end">
            <h2 class="display text-balance text-4xl md:text-6xl">Apa yang<br><span class="text-flame">&rarr;</span> Kami kerjakan.</h2>
            <x-pill :href="$tujuanReservasi">Lihat jadwal</x-pill>
        </div>
        <ul class="border-t border-ink">
            @foreach ($services as $s)
                <li class="group grid grid-cols-12 items-center gap-4 rounded-lg border-b border-ink/15 px-2 py-5 transition-colors hover:bg-snow">
                    <h3 class="display col-span-12 text-2xl transition-colors group-hover:text-flame sm:col-span-5 md:text-3xl">{{ $s->name }}</h3>
                    <p class="col-span-7 leading-relaxed text-mute sm:col-span-4">{{ $s->description }}</p>
                    <p class="eyebrow col-span-2 sm:col-span-1">{{ $s->duration_minutes }}m</p>
                    <p class="col-span-3 text-right font-bold sm:col-span-2">Rp {{ number_format($s->price, 0, ',', '.') }}</p>
                </li>
            @endforeach
        </ul>
    </section>
    @endif

    <section id="produk" class="mx-auto max-w-7xl border-t border-ink/15 px-4 py-16 md:px-8">
        <div class="mb-10 flex flex-col justify-between gap-6 md:flex-row md:items-end">
            <h2 class="display text-balance text-4xl md:text-6xl">Bawa pulang<br><span class="text-flame">&rarr;</span> Hasilnya.</h2>
            <x-pill :href="$tujuanKatalog">Lihat katalog</x-pill>
        </div>
        <div class="grid grid-cols-2 gap-4 md:grid-cols-4">
            @forelse ($products as $p)
                <article class="group flex flex-col overflow-hidden rounded-2xl bg-snow">
                    <div class="relative aspect-square overflow-hidden bg-paper">
                        <img src="{{ asset('img/prod-' . ((($p->id - 1) % 4) + 1) . '.png') }}" alt="{{ $p->name }}" class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105">
                        @if ($p->stock <= 0)<span class="absolute left-3 top-3 rounded-full bg-ink px-3 py-1 text-xs font-bold uppercase text-snow">Habis</span>@endif
                    </div>
                    <div class="flex flex-1 flex-col gap-1 p-4">
                        <h3 class="font-black uppercase leading-tight">{{ $p->name }}</h3>
                        <p class="flex-1 text-sm leading-relaxed text-mute">{{ \Illuminate\Support\Str::limit($p->description, 50) }}</p>
                        <p class="mt-2 font-bold">Rp {{ number_format($p->price, 0, ',', '.') }}</p>
                    </div>
                </article>
            @empty
                <p class="text-mute md:col-span-4">Belum ada produk.</p>
            @endforelse
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 pb-16 md:px-8">
        <div class="relative grid overflow-hidden rounded-3xl bg-ink text-snow md:grid-cols-2">
            <div class="flex flex-col justify-between gap-10 p-8 md:p-12">
                <p class="eyebrow text-flame">Reservasi online</p>
                <h2 class="display text-balance text-5xl md:text-7xl">Siap tampil<br><span class="text-flame">lebih tajam</span><br>hari ini?</h2>
                <div><x-pill :href="$tujuanReservasi" variant="flame">Buat reservasi</x-pill></div>
            </div>
            <div class="relative min-h-64 bg-flame"><img src="{{ asset('img/shop.png') }}" alt="Interior Rusdi Cut" class="duo absolute inset-0 h-full w-full object-cover"></div>
        </div>
    </section>
</main>

<footer id="lokasi" class="overflow-hidden bg-ink text-snow">
    <div class="mx-auto grid max-w-7xl gap-8 px-4 pt-14 text-sm sm:grid-cols-2 md:grid-cols-4 md:px-8">
        <div><x-logo dark /><p class="mt-3 leading-relaxed text-snow/60">Barbershop independen untuk potongan berkarakter.</p></div>
        <div><p class="eyebrow mb-3 flex items-center gap-2 text-flame"><i data-lucide="map-pin" class="h-4 w-4"></i>Alamat</p><p class="leading-relaxed text-snow/80">Jl. Dharmahusada No. 127</p></div>
        <div><p class="eyebrow mb-3 flex items-center gap-2 text-flame"><i data-lucide="clock" class="h-4 w-4"></i>Jam buka</p><p class="leading-relaxed text-snow/80">Setiap hari<br>09.00 – 21.00 WIB</p></div>
        <div><p class="eyebrow mb-3 flex items-center gap-2 text-flame"><i data-lucide="phone" class="h-4 w-4"></i>Kontak</p><p class="leading-relaxed text-snow/80">0812-3456-7890</p></div>
    </div>
    <p class="wordmark -mb-[3vw] mt-10 select-none text-center text-[18vw] text-snow/10 xl:text-[15rem]" aria-hidden="true">rusdi cut</p>
</footer>
@endsection
