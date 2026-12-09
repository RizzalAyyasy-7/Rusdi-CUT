@extends('layouts.app')

@section('content')
<div class="flex min-h-screen flex-col">
<header class="sticky top-0 z-30 border-b border-ink/10 bg-paper/90 backdrop-blur">
    <div class="mx-auto flex max-w-7xl items-center justify-between gap-3 px-4 py-4 md:px-8">
        <x-logo />
        <nav class="flex items-center gap-1 rounded-full bg-snow p-1 text-xs font-bold uppercase tracking-wide md:text-sm" aria-label="Utama">
            @foreach (['about' => 'About', 'reservasi' => 'Reservasi', 'katalog' => 'Katalog', 'riwayat' => 'Riwayat'] as $k => $l)
                <a href="{{ route('dashboard') }}#{{ $k }}" data-tab="{{ $k }}" class="rounded-full px-3 py-2 text-mute hover:text-ink md:px-5">{{ $l }}</a>
            @endforeach
            <form method="POST" action="{{ route('logout') }}">@csrf
                <button type="submit" class="rounded-full px-3 py-2 text-mute hover:text-flame md:px-5">Logout</button>
            </form>
        </nav>
    </div>
</header>

<main class="mx-auto w-full max-w-7xl flex-1 px-4 py-10 md:px-8">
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
        if (!document.getElementById('tab-' + n)) n = 'about';
        panels.forEach(p => p.classList.toggle('hidden', p.id !== 'tab-' + n));
        tabs.forEach(t => t.className = 'rounded-full px-3 py-2 md:px-5 ' + (t.dataset.tab === n ? 'bg-ink text-snow' : 'text-mute hover:text-ink'));
    }
    addEventListener('hashchange', () => show(location.hash.slice(1)));
    show(location.hash.slice(1));
})();
</script>
@endpush
@endsection
