@extends('layouts.app')
@section('title', 'Daftar - Rusdi Cut')

@php
    $fields = [
        ['name', 'Nama lengkap', 'text', 'name'],
        ['username', 'Username', 'text', 'username'],
        ['email', 'Email', 'email', 'email'],
    ];
@endphp

@section('content')
<main class="grid min-h-screen lg:grid-cols-2">
    <section class="relative min-h-60 overflow-hidden bg-flame text-snow lg:min-h-screen">
        <img src="{{ asset('img/shop.png') }}" alt="" class="duo absolute inset-0 h-full w-full object-cover">
        <div class="relative flex h-full flex-col justify-between p-6 md:p-10">
            <div class="flex items-center justify-between">
                <x-logo dark />
                <a href="{{ url('/') }}" class="eyebrow inline-flex items-center gap-2 hover:underline"><i data-lucide="arrow-left" class="h-4 w-4"></i>Beranda</a>
            </div>
            <h1 class="wordmark text-[22vw] lg:text-[9rem] xl:text-[11rem]">Daftar<span class="text-ink">.</span></h1>
        </div>
    </section>

    <section class="flex items-center justify-center p-6 md:p-12">
        <form method="POST" action="{{ route('register') }}" class="rise w-full max-w-md">
            @csrf
            <p class="eyebrow text-flame">Akun pelanggan</p>
            <h2 class="display mt-2 text-4xl md:text-5xl">Buat akun<br><span class="text-flame">&rarr;</span> mulai booking.</h2>

            <div class="mt-8 flex flex-col gap-4">
                @foreach ($fields as [$name, $label, $type, $auto])
                    <label class="flex flex-col gap-2"><span class="eyebrow">{{ $label }}</span>
                        <input class="field" type="{{ $type }}" name="{{ $name }}" value="{{ old($name) }}" required autocomplete="{{ $auto }}">
                    </label>
                @endforeach
                @foreach ([['password', 'Password'], ['password_confirmation', 'Konfirmasi password']] as [$name, $label])
                    <label class="flex flex-col gap-2"><span class="eyebrow">{{ $label }}</span>
                        <span class="relative">
                            <input id="{{ $name }}" class="field pr-12" type="password" name="{{ $name }}" required autocomplete="new-password">
                            <button type="button" data-toggle-password="{{ $name }}" class="absolute inset-y-0 right-0 grid w-12 place-items-center text-mute hover:text-ink" aria-label="Tampilkan password"><i data-lucide="eye" class="h-4 w-4"></i></button>
                        </span>
                    </label>
                @endforeach
            </div>

            <button type="submit" class="group mt-8 inline-flex w-full items-center justify-between rounded-full bg-ink py-1.5 pl-6 pr-1.5 font-bold uppercase tracking-wide text-snow transition-colors hover:bg-flame">
                Daftar<span class="grid h-10 w-10 place-items-center rounded-full bg-flame transition-colors group-hover:bg-ink"><i data-lucide="arrow-right" class="h-4 w-4"></i></span>
            </button>

            <p class="mt-6 text-center text-sm text-mute">Sudah punya akun? <a href="{{ route('login') }}" class="font-bold text-ink hover:text-flame">Login di sini</a></p>
        </form>
    </section>
</main>
@endsection
