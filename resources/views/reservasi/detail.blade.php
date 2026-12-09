@extends('layouts.user')
@section('title', 'Detail Reservasi - Rusdi Cut')

@php
    $label = \App\Http\Controllers\ReservasiPelangganController::STATUS;
    $baris = array_filter([
        'Kode booking' => $kode,
        'Barber' => $barber->name . ($barber->specialization ? ' — ' . $barber->specialization : ''),
        'Tanggal' => $tanggal->locale('id')->translatedFormat('l, d F Y'),
        'Jam' => $jam . ' WIB',
        'Pembayaran' => 'Bayar di kasir',
        'Biaya' => $biaya ? 'Rp ' . number_format($biaya, 0, ',', '.') : null,
    ]);
@endphp

@section('page')
<div class="mx-auto max-w-xl rise">
    <a href="{{ route('dashboard') }}#{{ $mode === 'detail' ? 'riwayat' : 'reservasi' }}" class="eyebrow inline-flex items-center gap-2 hover:text-flame"><i data-lucide="arrow-left" class="h-4 w-4"></i>Kembali</a>
    <h1 class="display mt-4 text-5xl">{{ $mode === 'detail' ? 'Detail' : 'Konfirmasi' }}<br><span class="text-flame">reservasi.</span></h1>

    <dl class="mt-8 rounded-3xl bg-snow p-6 text-sm">
        @if ($status)
            <div class="flex justify-between border-b border-ink/10 py-3"><dt class="text-mute">Status</dt><dd class="font-bold">{{ $label[$status][0] ?? $status }}</dd></div>
        @endif
        @foreach ($baris as $k => $v)
            <div class="flex justify-between gap-4 border-b border-ink/10 py-3 last:border-0"><dt class="text-mute">{{ $k }}</dt><dd class="text-right font-bold">{{ $v }}</dd></div>
        @endforeach
    </dl>

    @if (($produk ?? collect())->isNotEmpty())
        @php $totalProduk = $produk->sum('subtotal'); @endphp
        <div class="mt-4 rounded-3xl bg-snow p-6 text-sm">
            <p class="eyebrow text-mute">Produk tambahan</p>
            @foreach ($produk as $item)
                <div class="flex justify-between gap-4 border-b border-ink/10 py-3">
                    <span>{{ $item['nama'] }} <span class="text-mute">&times;{{ $item['qty'] }}</span></span>
                    <span class="font-bold">Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</span>
                </div>
            @endforeach
            <div class="flex justify-between pt-3 font-black"><span>Total produk</span><span>Rp {{ number_format($totalProduk, 0, ',', '.') }}</span></div>
        </div>
    @endif

    @if ($mode === 'konfirmasi' && $pilihan)
        <form method="POST" action="{{ route('reservasi.store') }}" class="mt-6 flex justify-end">@csrf
            @foreach (['barber_id', 'reservation_date', 'time_slot'] as $f)<input type="hidden" name="{{ $f }}" value="{{ $pilihan[$f] }}">@endforeach
            <x-pill type="submit" variant="flame" icon="arrow-right">Konfirmasi reservasi</x-pill>
        </form>
    @endif
</div>
@endsection
