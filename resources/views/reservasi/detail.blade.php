@extends('layouts.user')
@section('title', 'Detail Reservasi - Rusdi Cut')

@php
    $label = \App\Http\Controllers\ReservasiPelangganController::STATUS;
    $badge = [
        'pending'   => 'border border-flame text-flame',
        'confirmed' => 'bg-ink text-snow',
        'done'      => 'bg-flame text-snow',
        'rejected'  => 'bg-ink/10 text-mute line-through',
        'cancelled' => 'bg-ink/10 text-mute line-through',
    ];
    $produkList = $produk ?? collect();
    $totalProduk = $produkList->sum('subtotal');
    $totalSemua = ($biaya ?? 0) + $totalProduk;
@endphp

@section('page')
<div class="mx-auto flex max-w-3xl flex-col gap-8 rise">
    <div class="flex items-center gap-3">
        <span class="grid h-12 w-12 place-items-center rounded-full bg-flame text-snow">
            <i data-lucide="check" class="h-6 w-6"></i>
        </span>
        <p class="eyebrow">{{ $mode === 'detail' ? 'Detail reservasi' : 'Konfirmasi reservasi' }}</p>
    </div>

    <h1 class="display text-5xl md:text-7xl">
        {{ $mode === 'detail' ? 'Tiket' : 'Konfirmasi' }}<br><span class="text-flame">&rarr; reservasi.</span>
    </h1>

    <article class="overflow-hidden rounded-3xl bg-snow">
        <div class="flex flex-col justify-between gap-6 bg-ink p-6 text-snow sm:flex-row sm:items-end md:p-8">
            <div>
                <p class="eyebrow text-flame">Kode reservasi</p>
                <p class="display mt-2 text-4xl md:text-5xl">{{ $kode ?? 'DRAFT' }}</p>
            </div>
            <div class="sm:text-right">
                <p class="display text-3xl">{{ $tanggal->locale('id')->translatedFormat('d M') }} · {{ $jam }}</p>
                <p class="mt-1 text-sm text-snow/60">{{ $tanggal->locale('id')->translatedFormat('l, d F Y') }}</p>
            </div>
        </div>

        <div class="relative h-0 border-t-2 border-dashed border-paper">
            <span class="absolute -left-3 -top-3 h-6 w-6 rounded-full bg-paper"></span>
            <span class="absolute -right-3 -top-3 h-6 w-6 rounded-full bg-paper"></span>
        </div>

        <dl class="grid gap-6 p-6 sm:grid-cols-2 md:p-8">
            @if (! empty($service))
                <div>
                    <dt class="eyebrow text-mute">Layanan</dt>
                    <dd class="mt-1 text-lg font-bold">{{ $service->name }} ({{ $service->duration_minutes }} menit)</dd>
                </div>
            @endif

            <div class="flex items-center gap-3">
                <img src="{{ asset('img/barber-' . ((($barber->id - 1) % 3) + 1) . '.png') }}" alt="{{ $barber->name }}" class="h-12 w-12 rounded-full bg-ink/10 object-cover object-top">
                <div>
                    <dt class="eyebrow text-mute">Barber</dt>
                    <dd class="text-lg font-bold">{{ $barber->name }}</dd>
                    @if ($barber->specialization)<p class="text-xs text-mute">{{ $barber->specialization }}</p>@endif
                </div>
            </div>

            <div>
                <dt class="eyebrow text-mute">Status</dt>
                <dd class="mt-1">
                    @if ($status)
                        <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-bold uppercase tracking-wide {{ $badge[$status] ?? 'bg-ink/10 text-ink' }}">
                            {{ $label[$status][0] ?? $status }}
                        </span>
                    @else
                        <span class="inline-flex items-center rounded-full bg-ink/10 px-3 py-1 text-xs font-bold uppercase tracking-wide">Draft</span>
                    @endif
                </dd>
            </div>

            <div>
                <dt class="eyebrow text-mute">Produk tambahan</dt>
                <dd class="mt-1 font-bold">
                    @if ($produkList->isNotEmpty())
                        {{ $produkList->map(fn ($it) => $it['nama'] . ' ×' . $it['qty'])->implode(', ') }}
                    @else
                        —
                    @endif
                </dd>
            </div>

            <div>
                <dt class="eyebrow text-mute">Pembayaran</dt>
                <dd class="mt-1 font-bold">Bayar di kasir</dd>
            </div>

            <div class="flex items-end justify-between border-t border-ink/10 pt-6 sm:col-span-2">
                <dt class="eyebrow text-mute">Total dibayar di tempat</dt>
                <dd class="display text-3xl">Rp {{ number_format($totalSemua, 0, ',', '.') }}</dd>
            </div>
        </dl>
    </article>

    <p class="leading-relaxed text-mute">Admin akan mengonfirmasi reservasimu. Datang 10 menit lebih awal ya — keterlambatan lebih dari 15 menit bisa membuat slot dialihkan.</p>

    <div class="flex flex-wrap gap-3">
        <x-pill :href="route('dashboard') . '#riwayat'">Lihat riwayat</x-pill>
        <a href="{{ route('dashboard') }}#about" class="inline-flex items-center gap-2 rounded-full border border-ink/20 px-5 py-2.5 text-sm font-bold uppercase tracking-wide transition-colors hover:border-ink">Ke dashboard</a>
    </div>
</div>
@endsection
