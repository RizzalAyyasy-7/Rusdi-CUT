@extends('layouts.app')

@php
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
@endphp

@section('content')
<div class="flex min-h-screen flex-col">
<header class="sticky top-0 z-30 border-b border-ink/10 bg-paper/90 backdrop-blur">
    <div class="mx-auto flex h-16 max-w-6xl items-center justify-between gap-4 px-4 md:px-8">
        <x-logo />
        <nav class="hidden items-center gap-1 md:flex" aria-label="Menu pelanggan">
            @foreach ($userNav as [$k, $l, $ic])
                <a href="{{ route('dashboard') }}#{{ $k }}" data-tab="{{ $k }}" data-desktop="1"
                   class="rounded-full px-4 py-2 text-sm font-bold uppercase tracking-wide transition-colors hover:bg-snow">{{ $l }}</a>
            @endforeach
        </nav>
        <div class="flex items-center gap-3">
            <span class="hidden text-right leading-tight sm:block">
                <span class="block text-sm font-bold">{{ $nama }}</span>
                <span class="block text-xs text-mute">Member</span>
            </span>
            <span class="grid h-9 w-9 place-items-center rounded-full bg-flame text-sm font-black text-snow">{{ $inisial }}</span>
            <form method="POST" action="{{ route('logout') }}">@csrf
                <button type="submit" class="grid h-9 w-9 place-items-center rounded-full transition-colors hover:bg-snow" aria-label="Keluar">
                    <i data-lucide="log-out" class="h-4 w-4"></i>
                </button>
            </form>
        </div>
    </div>
    <nav class="no-scrollbar flex gap-1 overflow-x-auto px-4 pb-3 md:hidden" aria-label="Menu pelanggan">
        @foreach ($userNav as [$k, $l, $ic])
            <a href="{{ route('dashboard') }}#{{ $k }}" data-tab="{{ $k }}" data-mobile="1"
               class="inline-flex shrink-0 items-center gap-2 rounded-full bg-snow px-4 py-2 text-sm font-bold uppercase">
                <i data-lucide="{{ $ic }}" class="h-4 w-4"></i>{{ $l }}
            </a>
        @endforeach
    </nav>
</header>

<main class="mx-auto w-full max-w-6xl flex-1 px-4 py-8 md:px-8 md:py-12">
    @if (session('error_pelanggan'))
        <div class="mb-6 rounded-2xl bg-red-100 px-4 py-3 text-sm font-semibold text-red-700">{{ session('error_pelanggan') }}</div>
    @endif
    @yield('page')
</main>

<footer class="border-t border-ink/10 py-6 text-center text-xs font-semibold uppercase tracking-widest text-mute">Rusdi Cut Barbershop</footer>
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
                t.className = 'rounded-full px-4 py-2 text-sm font-bold uppercase tracking-wide transition-colors ' + (on ? 'bg-ink text-snow' : 'hover:bg-snow');
            } else {
                t.className = 'inline-flex shrink-0 items-center gap-2 rounded-full px-4 py-2 text-sm font-bold uppercase ' + (on ? 'bg-ink text-snow' : 'bg-snow');
            }
            if (on) t.setAttribute('aria-current', 'page');
            else t.removeAttribute('aria-current');
        });
    }
    addEventListener('hashchange', () => show(location.hash.slice(1)));
    show(location.hash.slice(1));
})();
</script>
@endpush
@endsection
