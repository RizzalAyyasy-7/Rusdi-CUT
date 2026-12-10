@extends('layouts.app')

@php
    $tamu = auth()->guest();
    $user = auth()->user();
    $nama = $user->name ?? $user->username ?? 'Member';
    $inisial = collect(preg_split('/\s+/', trim($nama)))
        ->filter()
        ->take(2)
        ->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))
        ->implode('') ?: 'RC';
    $userNav = [
        ['about', 'Dashboard', 'layout-grid'],
        ['reservasi', 'Reservasi', 'calendar-plus'],
        ['riwayat', 'Riwayat', 'history'],
        ['katalog', 'Produk', 'shopping-bag'],
    ];
    $hrefNav = fn ($k) => $tamu
        ? ($k === 'about' ? route('home') : route('login.required'))
        : route('dashboard') . '#' . $k;
@endphp

@section('content')
<div class="min-h-screen overflow-x-clip md:flex">
    <aside class="sticky top-0 hidden h-screen w-64 shrink-0 flex-col bg-ink p-5 text-snow md:flex">
        <div>
            <x-logo dark />
            <p class="eyebrow mt-1 text-flame">{{ $tamu ? 'Barbershop' : 'Area member' }}</p>
        </div>
        <nav class="no-scrollbar mt-8 flex flex-1 flex-col gap-1 overflow-y-auto" aria-label="Menu pelanggan">
            @foreach ($userNav as [$k, $l, $ic])
                <a href="{{ $hrefNav($k) }}" data-tab="{{ $k }}" data-desktop="1"
                   class="flex shrink-0 items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-bold uppercase tracking-wide text-snow/70 transition-colors hover:bg-snow/10 hover:text-snow">
                    <i data-lucide="{{ $ic }}" class="h-4 w-4"></i>{{ $l }}
                </a>
            @endforeach
        </nav>

        @if ($tamu)
            <div class="mt-auto border-t border-snow/10 pt-5">
                <a href="{{ route('login') }}" class="group flex items-center justify-between gap-3 rounded-xl bg-flame px-4 py-3 text-sm font-bold uppercase tracking-wide text-snow transition-colors hover:bg-snow hover:text-ink">
                    <span>Masuk</span>
                    <i data-lucide="arrow-up-right" class="h-4 w-4 transition-transform group-hover:rotate-45"></i>
                </a>
                <p class="mt-3 text-center text-xs text-snow/50">Belum punya akun? <a href="{{ route('register') }}" class="font-bold text-snow hover:text-flame">Daftar</a></p>
            </div>
        @else
            <div class="mt-auto flex items-center gap-3 border-t border-snow/10 pt-5">
                <span class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-flame text-sm font-black">{{ $inisial }}</span>
                <span class="min-w-0 flex-1 leading-tight">
                    <span class="block truncate text-sm font-bold">{{ $nama }}</span>
                    <span class="block truncate text-xs text-snow/50">Member</span>
                </span>
                <form method="POST" action="{{ route('logout') }}">@csrf
                    <button type="submit" class="grid h-8 w-8 place-items-center rounded-full hover:bg-snow/10" aria-label="Keluar">
                        <i data-lucide="log-out" class="h-4 w-4"></i>
                    </button>
                </form>
            </div>
        @endif
    </aside>

    <div class="sticky top-0 z-30 bg-ink text-snow md:hidden">
        <div class="flex h-14 items-center justify-between px-4">
            <x-logo dark />
            @if ($tamu)
                <a href="{{ route('login') }}" class="rounded-full bg-flame px-4 py-1.5 text-xs font-bold uppercase tracking-wide text-snow">Masuk</a>
            @else
                <div class="flex items-center gap-3">
                    <span class="grid h-8 w-8 place-items-center rounded-full bg-flame text-xs font-black">{{ $inisial }}</span>
                    <form method="POST" action="{{ route('logout') }}">@csrf
                        <button type="submit" class="grid h-8 w-8 place-items-center rounded-full hover:bg-snow/10" aria-label="Keluar">
                            <i data-lucide="log-out" class="h-5 w-5"></i>
                        </button>
                    </form>
                </div>
            @endif
        </div>
        <nav class="no-scrollbar flex gap-1 overflow-x-auto px-4 pb-3" aria-label="Menu pelanggan">
            @foreach ($userNav as [$k, $l, $ic])
                <a href="{{ $hrefNav($k) }}" data-tab="{{ $k }}" data-mobile="1"
                   class="inline-flex shrink-0 items-center gap-2 rounded-full bg-snow/10 px-3 py-1.5 text-xs font-bold uppercase">
                    <i data-lucide="{{ $ic }}" class="h-3.5 w-3.5"></i>{{ $l }}
                </a>
            @endforeach
        </nav>
    </div>

    <main class="min-w-0 flex-1 p-4 md:p-8 lg:p-10">
        <div class="mx-auto w-full max-w-6xl">
            @if (session('error_pelanggan'))
                <div class="mb-6 rounded-2xl bg-red-100 px-4 py-3 text-sm font-semibold text-red-700">{{ session('error_pelanggan') }}</div>
            @endif
            @yield('page')
        </div>
    </main>
</div>

@push('scripts')
<script>
(() => {
    const panels = document.querySelectorAll('.panel'), tabs = document.querySelectorAll('[data-tab]');
    function show(n) {
        if (!panels.length) return;
        if (n === 'dashboard' || !document.getElementById('tab-' + n)) n = 'about';
        panels.forEach(p => p.classList.toggle('hidden', p.id !== 'tab-' + n));
        tabs.forEach(t => {
            const on = t.dataset.tab === n;
            if (t.dataset.desktop) {
                t.className = 'flex shrink-0 items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-bold uppercase tracking-wide transition-colors ' + (on ? 'bg-flame text-snow' : 'text-snow/70 hover:bg-snow/10 hover:text-snow');
            } else {
                t.className = 'inline-flex shrink-0 items-center gap-2 rounded-full px-3 py-1.5 text-xs font-bold uppercase ' + (on ? 'bg-flame text-snow' : 'bg-snow/10 text-snow/80');
            }
            if (on) t.setAttribute('aria-current', 'page');
            else t.removeAttribute('aria-current');
        });
    }
    addEventListener('hashchange', () => { show(location.hash.slice(1)); scrollTo({ top: 0 }); });
    show(location.hash.slice(1));
})();
</script>
@endpush
@endsection
