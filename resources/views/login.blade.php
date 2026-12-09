@extends('layouts.app')
@section('title', 'Masuk - Rusdi Cut')

@php
    $roleAwal = old('login_role', request('role') === 'admin' ? 'admin' : 'user');
@endphp

@section('content')
<main class="grid min-h-screen lg:grid-cols-2">
    <section class="relative min-h-72 overflow-hidden bg-flame text-snow lg:min-h-screen">
        <img src="{{ asset('img/shop.png') }}" alt="" class="duo absolute inset-0 h-full w-full object-cover">
        <div class="relative flex h-full flex-col justify-between p-6 md:p-10">
            <div class="flex items-center justify-between">
                <x-logo dark />
                <a href="{{ url('/') }}" class="eyebrow inline-flex items-center gap-2 hover:underline"><i data-lucide="arrow-left" class="h-4 w-4"></i>Beranda</a>
            </div>
            <h1 class="wordmark text-[22vw] lg:text-[10rem] xl:text-[12rem]">Masuk<span class="text-ink">.</span></h1>
        </div>
    </section>

    <section class="flex items-center justify-center p-6 md:p-12">
        <form id="login-form" method="POST" action="{{ $roleAwal === 'admin' ? route('admin.login.submit') : route('login') }}" class="rise w-full max-w-md">
            @csrf
            <input type="hidden" name="login_role" id="login-role" value="{{ $roleAwal }}">
            <p class="eyebrow text-flame">Selamat datang kembali</p>
            <h2 class="display mt-2 text-4xl md:text-5xl">Login ke<br><span class="text-flame">&rarr;</span> akunmu.</h2>

            <div role="tablist" aria-label="Pilih peran" class="mt-8 grid grid-cols-2 rounded-full bg-snow p-1">
                <button type="button" role="tab" data-role="user" aria-selected="{{ $roleAwal === 'user' ? 'true' : 'false' }}" class="login-role-tab rounded-full py-2.5 text-sm font-bold uppercase tracking-wide transition-colors {{ $roleAwal === 'user' ? 'bg-ink text-snow' : 'text-mute hover:text-ink' }}">Pelanggan</button>
                <button type="button" role="tab" data-role="admin" aria-selected="{{ $roleAwal === 'admin' ? 'true' : 'false' }}" class="login-role-tab rounded-full py-2.5 text-sm font-bold uppercase tracking-wide transition-colors {{ $roleAwal === 'admin' ? 'bg-ink text-snow' : 'text-mute hover:text-ink' }}">Admin</button>
            </div>

            <div class="mt-6 flex flex-col gap-4">
                <label class="flex flex-col gap-2"><span class="eyebrow" id="login-username-label">{{ $roleAwal === 'admin' ? 'Username / ID Admin' : 'Username' }}</span>
                    <input class="field" type="text" name="username" value="{{ old('username') }}" required autofocus autocomplete="username">
                </label>
                <label class="flex flex-col gap-2"><span class="eyebrow">Password</span>
                    <span class="relative">
                        <input id="password" class="field pr-12" type="password" name="password" required autocomplete="current-password">
                        <button type="button" data-toggle-password="password" class="absolute inset-y-0 right-0 grid w-12 place-items-center text-mute hover:text-ink" aria-label="Tampilkan password"><i data-lucide="eye" class="h-4 w-4"></i></button>
                    </span>
                </label>
            </div>

            <button type="submit" class="group mt-8 inline-flex w-full items-center justify-between rounded-full bg-ink py-1.5 pl-6 pr-1.5 font-bold uppercase tracking-wide text-snow transition-colors hover:bg-flame">
                <span id="login-submit-text">{{ $roleAwal === 'admin' ? 'Masuk sebagai Admin' : 'Masuk sebagai Pelanggan' }}</span>
                <span class="grid h-10 w-10 place-items-center rounded-full bg-flame transition-colors group-hover:bg-ink"><i data-lucide="arrow-right" class="h-4 w-4"></i></span>
            </button>

            <p id="login-footer-user" class="mt-6 text-center text-sm text-mute {{ $roleAwal === 'admin' ? 'hidden' : '' }}">Belum punya akun? <a href="{{ route('register') }}" class="font-bold text-ink hover:text-flame">Daftar sekarang</a></p>
            <p id="login-footer-admin" class="mt-6 text-center text-sm text-mute {{ $roleAwal === 'admin' ? '' : 'hidden' }}">Akses admin hanya untuk staf Rusdi Cut.</p>
        </form>
    </section>
</main>

@push('scripts')
<script>
(() => {
    const form = document.getElementById('login-form');
    const roleInput = document.getElementById('login-role');
    const submitText = document.getElementById('login-submit-text');
    const userLabel = document.getElementById('login-username-label');
    const footerUser = document.getElementById('login-footer-user');
    const footerAdmin = document.getElementById('login-footer-admin');
    const urls = { user: @json(route('login')), admin: @json(route('admin.login.submit')) };

    document.querySelectorAll('.login-role-tab').forEach(btn => btn.addEventListener('click', () => {
        const role = btn.dataset.role;
        roleInput.value = role;
        form.action = urls[role];
        submitText.textContent = role === 'admin' ? 'Masuk sebagai Admin' : 'Masuk sebagai Pelanggan';
        userLabel.textContent = role === 'admin' ? 'Username / ID Admin' : 'Username';
        footerUser.classList.toggle('hidden', role === 'admin');
        footerAdmin.classList.toggle('hidden', role !== 'admin');
        document.querySelectorAll('.login-role-tab').forEach(t => {
            const active = t === btn;
            t.setAttribute('aria-selected', active ? 'true' : 'false');
            t.className = 'login-role-tab rounded-full py-2.5 text-sm font-bold uppercase tracking-wide transition-colors ' + (active ? 'bg-ink text-snow' : 'text-mute hover:text-ink');
        });
    }));
})();
</script>
@endpush
@endsection
