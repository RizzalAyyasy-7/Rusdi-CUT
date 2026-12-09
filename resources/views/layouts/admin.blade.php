@extends('layouts.app')

@php
    $menu = [
        ['dashboard', 'Dashboard', 'layout-grid'],
        ['layanan', 'Kelola Layanan', 'sparkles'],
        ['barber', 'Data Barber', 'scissors'],
        ['jadwal', 'Jadwal Barber', 'calendar-days'],
        ['reservasi', 'Log Reservasi', 'clipboard-list'],
        ['katalog', 'Log Katalog', 'shopping-bag'],
        ['produk', 'Kelola Produk', 'package'],
        ['akun', 'Kelola Admin', 'shield-check'],
    ];
    $nama = auth()->user()->name ?? 'Admin';
    $inisial = collect(preg_split('/\s+/', trim($nama)))
        ->filter()
        ->take(2)
        ->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))
        ->implode('') ?: 'AD';
    $awal = session('pesan_sukses') ? 'barber'
        : (session('pesan_layanan') || $errors->getBag('layanan')->any() ? 'layanan'
        : (session('pesan_jadwal') || $errors->getBag('jadwal')->any() ? 'jadwal'
        : (session('pesan_reservasi') || session('error_reservasi') ? 'reservasi'
        : (session('pesan_order') || session('error_order') ? 'katalog'
        : (session('pesan_produk') || session('error_produk') || $errors->getBag('produk')->any() || $errors->getBag('kategori')->any() ? 'produk'
        : (session('pesan_akun') || session('error_akun') || $errors->getBag('akun')->any() ? 'akun'
        : ($errors->any() ? 'barber' : null)))))));
@endphp

@section('content')
<div class="min-h-screen overflow-x-clip md:flex">
    <aside class="sticky top-0 hidden h-screen w-64 shrink-0 flex-col bg-ink p-5 text-snow md:flex">
        <div>
            <x-logo dark />
            <p class="eyebrow mt-1 text-flame">Admin panel</p>
        </div>
        <nav class="no-scrollbar mt-8 flex flex-1 flex-col gap-1 overflow-y-auto" aria-label="Menu admin">
            @foreach ($menu as [$k, $l, $i])
                <a href="#{{ $k }}" data-tab="{{ $k }}" data-desktop="1"
                   class="flex shrink-0 items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-bold uppercase tracking-wide transition-colors text-snow/70 hover:bg-snow/10 hover:text-snow">
                    <i data-lucide="{{ $i }}" class="h-4 w-4"></i>{{ $l }}
                </a>
            @endforeach
        </nav>
        <div class="mt-auto flex items-center gap-3 border-t border-snow/10 pt-5">
            <span class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-flame text-sm font-black">{{ $inisial }}</span>
            <span class="min-w-0 flex-1 leading-tight">
                <span class="block truncate text-sm font-bold">{{ $nama }}</span>
                <span class="block truncate text-xs text-snow/50">{{ auth()->user()->email ?? '' }}</span>
            </span>
            <form method="POST" action="{{ route('admin.logout') }}">@csrf
                <button type="submit" class="grid h-8 w-8 place-items-center rounded-full hover:bg-snow/10" aria-label="Keluar">
                    <i data-lucide="log-out" class="h-4 w-4"></i>
                </button>
            </form>
        </div>
    </aside>

    <div class="sticky top-0 z-30 bg-ink text-snow md:hidden">
        <div class="flex h-14 items-center justify-between px-4">
            <x-logo dark />
            <form method="POST" action="{{ route('admin.logout') }}">@csrf
                <button type="submit" class="grid h-8 w-8 place-items-center rounded-full hover:bg-snow/10" aria-label="Keluar">
                    <i data-lucide="log-out" class="h-5 w-5"></i>
                </button>
            </form>
        </div>
        <nav class="no-scrollbar flex gap-1 overflow-x-auto px-4 pb-3" aria-label="Menu admin">
            @foreach ($menu as [$k, $l, $i])
                <a href="#{{ $k }}" data-tab="{{ $k }}" data-mobile="1"
                   class="inline-flex shrink-0 items-center gap-2 rounded-full bg-snow/10 px-3 py-1.5 text-xs font-bold uppercase">
                    <i data-lucide="{{ $i }}" class="h-3.5 w-3.5"></i>{{ $l }}
                </a>
            @endforeach
        </nav>
    </div>

    <main class="min-w-0 flex-1 p-4 md:p-8 lg:p-10">@yield('page')</main>
</div>

@push('scripts')
<script>
(() => {
    const panels = document.querySelectorAll('.panel'), tabs = document.querySelectorAll('[data-tab]');
    function show(n) {
        if (!document.getElementById('tab-' + n)) n = 'dashboard';
        panels.forEach(p => p.classList.toggle('hidden', p.id !== 'tab-' + n));
        tabs.forEach(t => {
            const on = t.dataset.tab === n;
            if (t.dataset.desktop) {
                t.className = 'flex shrink-0 items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-bold uppercase tracking-wide transition-colors ' + (on ? 'bg-flame text-snow' : 'text-snow/70 hover:bg-snow/10 hover:text-snow');
            } else {
                t.className = 'inline-flex shrink-0 items-center gap-2 rounded-full px-3 py-1.5 text-xs font-bold uppercase ' + (on ? 'bg-flame text-snow' : 'bg-snow/10 text-snow/80');
            }
        });
    }
    addEventListener('hashchange', () => show(location.hash.slice(1)));
    show(location.hash.slice(1) || @json($awal ?? 'dashboard'));
})();
</script>
@endpush
@endsection
