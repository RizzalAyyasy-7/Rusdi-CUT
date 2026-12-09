@extends('layouts.app')

@php
    $menu = [
        ['dashboard', 'Dashboard', 'layout-grid'], ['layanan', 'Kelola Layanan', 'sparkles'], ['barber', 'Data Barber', 'scissors'],
        ['jadwal', 'Jadwal Barber', 'calendar-days'], ['reservasi', 'Log Reservasi', 'clipboard-list'], ['produk', 'Kelola Produk', 'package'],
    ];
    $nama = auth()->user()->name ?? 'Admin';
    $awal = session('pesan_sukses') ? 'barber'
        : ($errors->getBag('jadwal')->any() ? 'jadwal' : ($errors->getBag('produk')->any() ? 'produk' : ($errors->getBag('layanan')->any() ? 'layanan' : ($errors->any() ? 'barber' : null))));
@endphp

@section('content')
<div class="min-h-screen md:flex">
    <aside class="flex shrink-0 flex-col gap-4 bg-ink p-4 text-snow md:sticky md:top-0 md:h-screen md:w-64 md:p-5">
        <div><x-logo dark /><p class="eyebrow mt-1 text-flame">Admin panel</p></div>
        <nav class="no-scrollbar flex gap-1 overflow-x-auto md:mt-6 md:flex-col" aria-label="Menu admin">
            @foreach ($menu as [$k, $l, $i])
                <a href="#{{ $k }}" data-tab="{{ $k }}" data-base="flex shrink-0 items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-bold uppercase tracking-wide transition-colors" data-off="text-snow/70 hover:bg-snow/10 hover:text-snow"><i data-lucide="{{ $i }}" class="h-4 w-4"></i>{{ $l }}</a>
            @endforeach
        </nav>
        <div class="flex items-center gap-3 border-t border-snow/10 pt-4 md:mt-auto md:pt-5">
            <span class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-flame text-sm font-black">{{ mb_strtoupper(mb_substr($nama, 0, 2)) }}</span>
            <span class="min-w-0 flex-1 leading-tight"><span class="block truncate text-sm font-bold">{{ $nama }}</span><span class="block truncate text-xs text-snow/50">{{ auth()->user()->email ?? '' }}</span></span>
            <form method="POST" action="{{ route('admin.logout') }}">@csrf<button type="submit" class="grid h-8 w-8 place-items-center rounded-full hover:bg-snow/10" aria-label="Keluar"><i data-lucide="log-out" class="h-4 w-4"></i></button></form>
        </div>
    </aside>

    <main class="min-w-0 flex-1 p-4 md:p-8 lg:p-10">@yield('page')</main>
</div>

@push('scripts')
<script>
(() => {
    const panels = document.querySelectorAll('.panel'), tabs = document.querySelectorAll('[data-tab]');
    function show(n) {
        if (!document.getElementById('tab-' + n)) n = 'dashboard';
        panels.forEach(p => p.classList.toggle('hidden', p.id !== 'tab-' + n));
        tabs.forEach(t => t.className = t.dataset.base + ' ' + (t.dataset.tab === n ? 'bg-flame text-snow' : t.dataset.off));
    }
    addEventListener('hashchange', () => show(location.hash.slice(1)));
    show(location.hash.slice(1) || @json($awal ?? 'dashboard'));
})();
</script>
@endpush
@endsection
