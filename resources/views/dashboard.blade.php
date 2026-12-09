@extends('layouts.user')
@section('title', 'Dashboard - Rusdi Cut')

@section('page')
<section id="tab-about" class="panel rise">
    <p class="eyebrow text-flame">Halo, {{ auth()->user()->username }}</p>
    <h1 class="display mt-2 text-balance text-5xl md:text-7xl">Tentang<br><span class="text-flame">&rarr;</span> Rusdi Cut.</h1>

    <hr style="margin-top: 3rem; border: 0; border-top: 1px solid #c4c3bf">

    <div style="font-size: 1.25rem; margin-top: 3rem; column-gap: 4rem" class="grid gap-4 leading-relaxed text-ink/80 md:grid-cols-2">
        <p>Rusdi Cut adalah usaha jasa pangkas rambut pria independen yang berdedikasi menghadirkan layanan potong rambut berkualitas, presisi, dan terjangkau. Kami mengedepankan standar kerapian tinggi serta kebersihan peralatan demi kenyamanan setiap pelanggan.</p>
        <p>Didukung kapster berpengalaman, kami menyediakan potongan klasik maupun modern, pencucian rambut, hingga perawatan jenggot dan kumis. Penampilan yang rapi meningkatkan kepercayaan diri dalam aktivitas harian.</p>
    </div>

    <hr style="margin-top: 4rem; border: 0; border-top: 1px solid #c4c3bf">

    <div style="margin-top: 4rem" class="grid gap-px overflow-hidden rounded-3xl bg-ink/15 md:grid-cols-3">
        @foreach ([['map-pin', 'Alamat', 'Jl. Ngawi Selatan Timur No. 6969'], ['clock', 'Jam operasional', 'Setiap hari 09.00 – 21.00 WIB'], ['phone', 'Kontak', '0812-3456-7890']] as [$ic, $t, $v])
            <div class="bg-snow p-6"><p class="eyebrow flex items-center gap-2 text-flame"><i data-lucide="{{ $ic }}" class="h-4 w-4"></i>{{ $t }}</p><p class="mt-3 font-bold">{{ $v }}</p></div>
        @endforeach
    </div>
</section>

<section id="tab-reservasi" class="panel hidden">@include('reservasi')</section>
@include('katalog')
@include('riwayat')
@include('konfirmasi_reservasi', ['formId' => 'form-reservasi'])
@endsection
