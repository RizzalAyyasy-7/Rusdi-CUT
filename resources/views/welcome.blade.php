@extends('layouts.user')
@section('title', 'Rusdi Cut Barbershop')

@php
    $admin = auth()->check() && auth()->user()->role_id === 1;
    $tujuanDash = $admin ? route('admin.dashboard') : route('dashboard');
    $wajibLogin = route('login.required');
    $jumlahProduk = \App\Models\Product::where('is_active', true)->count();
    $kartu = [
        ['Capster aktif', str_pad($barbers->count(), 2, '0', STR_PAD_LEFT), 'scissors', 'bg-ink text-snow'],
        ['Layanan tersedia', str_pad($services->count(), 2, '0', STR_PAD_LEFT), 'calendar-check', 'bg-flame text-snow'],
        ['Produk tersedia', str_pad($jumlahProduk, 2, '0', STR_PAD_LEFT), 'shopping-bag', 'bg-snow'],
        ['Jam buka', '09–21', 'clock', 'bg-snow'],
    ];
@endphp

@section('page')
<section id="tab-about" class="panel rise flex flex-col gap-6">
    <div class="flex flex-col justify-between gap-4 md:flex-row md:items-end">
        <div>
            <p class="eyebrow text-mute">{{ \Illuminate\Support\Carbon::now('Asia/Jakarta')->locale('id')->translatedFormat('l, d F Y') }}</p>
            <h1 class="display mt-2 text-4xl md:text-5xl">Selamat datang di <span class="text-flame">Rusdi Cut.</span></h1>
        </div>
        <div class="flex flex-wrap gap-3">
            @auth
                <x-pill :href="$tujuanDash">Dashboard</x-pill>
            @else
                <x-pill :href="route('login')" variant="flame">Masuk</x-pill>
            @endauth
        </div>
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
        <article class="flex min-w-0 flex-col justify-between gap-8 rounded-2xl bg-ink p-5 text-snow md:p-6 lg:col-span-2">
            <div class="flex items-start justify-between gap-4">
                <h2 class="display text-2xl">Reservasi online</h2>
                <span class="inline-flex items-center rounded-full border border-flame px-3 py-1 text-xs font-bold uppercase tracking-wide text-flame">Tanpa antre</span>
            </div>
            <div class="flex flex-col justify-between gap-6 sm:flex-row sm:items-end">
                <div>
                    <p class="display text-4xl md:text-6xl">Siap tampil<span class="text-flame"> / </span>lebih tajam.</p>
                    <p class="mt-3 max-w-md leading-relaxed text-snow/70">Pilih capster, tanggal, dan jam yang cocok. Masuk dulu untuk mulai memesan.</p>
                </div>
                <x-pill :href="auth()->check() ? route('dashboard') . '#reservasi' : $wajibLogin" variant="flame">Buat reservasi</x-pill>
            </div>
        </article>

        <article class="min-w-0 rounded-2xl bg-snow p-5 md:p-6">
            <h2 class="display mb-2 text-2xl">Capster kami</h2>
            <ul>
                @forelse ($barbers as $b)
                    <li class="flex items-center gap-3 border-t border-ink/10 py-3">
                        <img src="{{ $b->photoUrl() }}" alt="Barber {{ $b->name }}" class="h-11 w-11 shrink-0 rounded-full bg-paper object-cover object-top">
                        <span class="min-w-0 flex-1">
                            <span class="block truncate font-bold">{{ $b->name }}</span>
                            <span class="block truncate text-xs text-mute">{{ $b->specialization }}</span>
                        </span>
                    </li>
                @empty
                    <li class="border-t border-ink/10 py-6 text-sm text-mute">Belum ada barber yang tersedia.</li>
                @endforelse
            </ul>
        </article>
    </div>

    <div class="grid gap-4 sm:grid-cols-3">
        @foreach ([
            ['calendar-plus', 'Buat reservasi', 'Pilih tanggal, jam & barber', '#reservasi'],
            ['history', 'Riwayat', 'Lihat semua kunjunganmu', '#riwayat'],
            ['shopping-bag', 'Produk', 'Pomade, oil & hair care', '#katalog'],
        ] as [$ic, $t, $d, $tab])
            <a href="{{ auth()->check() ? route('dashboard') . $tab : $wajibLogin }}" class="group flex items-center justify-between gap-4 rounded-2xl bg-snow p-5 text-left transition-colors hover:bg-ink hover:text-snow">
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

    @if ($services->isNotEmpty())
        <div>
            <div class="mb-5 flex items-end justify-between">
                <h2 class="display text-balance text-3xl md:text-4xl">Layanan <span class="text-flame">kami.</span></h2>
            </div>
            <ul class="overflow-hidden rounded-2xl bg-snow">
                @foreach ($services as $s)
                    <li class="grid grid-cols-12 items-center gap-4 border-t border-ink/10 px-5 py-4 first:border-t-0">
                        <h3 class="col-span-12 font-black uppercase sm:col-span-4">{{ $s->name }}</h3>
                        <p class="col-span-7 text-sm leading-relaxed text-mute sm:col-span-5">{{ $s->description }}</p>
                        <p class="eyebrow col-span-2 sm:col-span-1">{{ $s->duration_minutes }}m</p>
                        <p class="col-span-3 text-right font-bold sm:col-span-2">Rp {{ number_format($s->price, 0, ',', '.') }}</p>
                    </li>
                @endforeach
            </ul>
        </div>
    @endif

    @if ($products->isNotEmpty())
        <div>
            <div class="mb-5 flex items-end justify-between">
                <h2 class="display text-balance text-3xl md:text-4xl">Rekomendasi <span class="text-flame">produk.</span></h2>
                <a href="{{ auth()->check() ? route('dashboard') . '#katalog' : $wajibLogin }}" class="eyebrow hover:text-flame">Lihat semua</a>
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
                                <a href="{{ auth()->check() ? route('dashboard') . '#katalog' : $wajibLogin }}" class="grid h-9 w-9 place-items-center rounded-full bg-ink text-snow transition-colors hover:bg-flame" aria-label="Buka katalog {{ $p->name }}">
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
@endsection
