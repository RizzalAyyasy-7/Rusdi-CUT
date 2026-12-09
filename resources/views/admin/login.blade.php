@extends('layouts.app')
@section('title', 'Login Admin - Rusdi Cut')

@section('content')
<main class="flex min-h-screen flex-col bg-ink text-snow">
    <header class="flex items-center justify-between px-6 py-5 md:px-10">
        <x-logo dark />
        <a href="{{ url('/') }}" class="eyebrow inline-flex items-center gap-2 text-snow/60 hover:text-snow"><i data-lucide="arrow-left" class="h-4 w-4"></i>Beranda</a>
    </header>

    <section class="flex flex-1 items-center justify-center p-6">
        <form method="POST" action="{{ route('admin.login.submit') }}" class="rise w-full max-w-md">
            @csrf
            <span class="inline-block rounded-full bg-flame px-3 py-1 text-xs font-bold uppercase tracking-wider">Area admin</span>
            <h1 class="display mt-4 text-5xl">Login<br><span class="text-flame">admin.</span></h1>

            <div class="mt-8 flex flex-col gap-4">
                <label class="flex flex-col gap-2"><span class="eyebrow text-snow/70">Username / ID admin</span>
                    <input class="field text-ink" type="text" name="username" value="{{ old('username') }}" required autofocus autocomplete="username">
                </label>
                <label class="flex flex-col gap-2"><span class="eyebrow text-snow/70">Password</span>
                    <span class="relative">
                        <input id="password" class="field pr-12 text-ink" type="password" name="password" required autocomplete="current-password">
                        <button type="button" data-toggle-password="password" class="absolute inset-y-0 right-0 grid w-12 place-items-center text-mute hover:text-ink" aria-label="Tampilkan password"><i data-lucide="eye" class="h-4 w-4"></i></button>
                    </span>
                </label>
            </div>

            <button type="submit" class="group mt-8 inline-flex w-full items-center justify-between rounded-full bg-flame py-1.5 pl-6 pr-1.5 font-bold uppercase tracking-wide text-snow transition-colors hover:bg-snow hover:text-ink">
                Masuk sebagai admin<span class="grid h-10 w-10 place-items-center rounded-full bg-ink transition-colors"><i data-lucide="arrow-right" class="h-4 w-4 text-snow"></i></span>
            </button>
        </form>
    </section>

    <footer class="py-5 text-center text-xs font-semibold uppercase tracking-widest text-snow/40">Rusdi Cut Barbershop</footer>
</main>
@endsection
