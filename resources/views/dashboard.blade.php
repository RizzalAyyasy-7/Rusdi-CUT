@extends('layouts.user')
@section('title', 'Dashboard - Rusdi Cut')

@section('page')
<section id="tab-about" class="panel rise">
    <p class="eyebrow text-flame">Halo, {{ auth()->user()->username }}</p>
    <h1 class="display mt-2 text-balance text-5xl md:text-7xl">Tentang<br><span class="text-flame">&rarr;</span> Rusdi Cut.</h1>
    <div class="mt-8 grid max-w-4xl gap-4 leading-relaxed text-ink/80 md:grid-cols-2 md:gap-10">
        <p>Rusdi Cut adalah usaha jasa pangkas rambut pria independen yang berdedikasi menghadirkan layanan potong rambut berkualitas, presisi, dan terjangkau. Kami mengedepankan standar kerapian tinggi serta kebersihan peralatan demi kenyamanan setiap pelanggan.</p>
        <p>Didukung kapster berpengalaman, kami menyediakan potongan klasik maupun modern, pencucian rambut, hingga perawatan jenggot dan kumis. Penampilan yang rapi meningkatkan kepercayaan diri dalam aktivitas harian.</p>
    </div>
    <div class="mt-10 grid gap-px overflow-hidden rounded-3xl bg-ink/15 md:grid-cols-3">
        @foreach ([['map-pin', 'Alamat', 'Jl. Dharmahusada No. 127'], ['clock', 'Jam operasional', 'Setiap hari 09.00 – 21.00 WIB'], ['phone', 'Kontak', '0812-3456-7890']] as [$ic, $t, $v])
            <div class="bg-snow p-6"><p class="eyebrow flex items-center gap-2 text-flame"><i data-lucide="{{ $ic }}" class="h-4 w-4"></i>{{ $t }}</p><p class="mt-3 font-bold">{{ $v }}</p></div>
        @endforeach
    </div>
</section>

<section id="tab-reservasi" class="panel hidden">@include('reservasi')</section>
@include('katalog')
@include('riwayat')
@include('konfirmasi_reservasi', ['formId' => 'form-reservasi'])
@endsection
