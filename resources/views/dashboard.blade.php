<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Barbershop</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'sans-serif'] },
                    colors: {
                        pageBg: '#f8f9fa',
                        textPrimary: '#0f172a',
                        textSecondary: '#475569',
                        textMuted: '#64748b',
                    }
                }
            }
        }
    </script>
    <style>body { font-family: 'Inter', sans-serif; background-color: #f8f9fa; }</style>
</head>
<body class="min-h-screen bg-pageBg text-textPrimary antialiased flex flex-col">

    {{-- HEADER --}}
    <header class="w-full bg-white border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <span class="text-3xl leading-none">💈</span>
                <span class="font-extrabold tracking-widest text-lg text-textPrimary uppercase">BARBERSHOP</span>
            </div>

            <nav class="bg-gray-100 p-1 rounded-md flex items-center space-x-1 border border-gray-200">
                <a href="#about"     data-tab="about"     class="bg-white text-textPrimary font-semibold px-4 py-1.5 rounded text-sm shadow-sm transition-all">About</a>
                <a href="#reservasi" data-tab="reservasi" class="text-textSecondary hover:text-textPrimary font-medium px-4 py-1.5 rounded text-sm transition-all">Reservasi</a>
                <a href="#riwayat"   data-tab="riwayat"   class="text-textSecondary hover:text-textPrimary font-medium px-4 py-1.5 rounded text-sm transition-all">Riwayat</a>

                {{-- Logout harus POST di Laravel --}}
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-textSecondary hover:text-textPrimary font-medium px-4 py-1.5 rounded text-sm transition-all">Logout</button>
                </form>
            </nav>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-6 py-10 flex-grow w-full">

        @if (session('status'))
            <div class="mb-6 px-4 py-3 rounded-md bg-green-50 border border-green-200 text-sm text-green-800">
                {{ session('status') }}
            </div>
        @endif

        {{-- TAB: ABOUT --}}
        <section id="tab-about">
            <div class="mb-6">
                <h1 class="text-3xl font-bold text-textPrimary tracking-tight">Tentang Barbershop</h1>
                <p class="text-sm text-textMuted mt-1">
                    Halo, <span class="font-semibold text-textPrimary">{{ auth()->user()->username }}</span>. Selamat datang di sistem reservasi barbershop.
                </p>
            </div>

            <hr class="border-gray-200 mb-8" />

            <div class="space-y-4 mb-10">
                <h2 class="text-base font-bold text-textPrimary uppercase tracking-wide">PROFIL BARBERSHOP</h2>
                <p class="text-sm text-gray-700 leading-relaxed">
                    Barbershop kami merupakan usaha jasa pangkas rambut pria independen yang berdedikasi menghadirkan layanan potong rambut berkualitas, presisi, dan terjangkau. Berdiri di tengah kawasan aktivitas mahasiswa dan warga sekitar, kami mengedepankan standar kerapian tinggi serta kebersihan peralatan demi kenyamanan setiap pelanggan yang datang.
                </p>
                <p class="text-sm text-gray-700 leading-relaxed">
                    Didukung oleh tenaga kapster berpengalaman, kami menyediakan berbagai opsi potongan rambut klasik maupun modern, pencucian rambut, hingga perawatan jenggot dan kumis. Kami percaya bahwa penampilan yang rapi dapat meningkatkan kepercayaan diri dalam menjalani aktivitas harian.
                </p>
            </div>

            <div class="bg-[#b3b3b3] border border-gray-400 rounded-lg p-6 text-textPrimary shadow-sm">
                <h3 class="text-xs font-bold uppercase tracking-wider mb-6 text-gray-800">INFORMASI OPERASIONAL & LOKASI</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="flex items-start space-x-3">
                        <div class="bg-textPrimary text-white p-2.5 rounded-full flex-shrink-0 mt-0.5"><i data-lucide="map-pin" class="w-5 h-5"></i></div>
                        <div>
                            <h4 class="text-xs font-semibold text-gray-700 uppercase tracking-wider">ALAMAT</h4>
                            <p class="text-xs font-bold text-textPrimary mt-1">Jl. Dharmahusada No. 127</p>
                        </div>
                    </div>
                    <div class="flex items-start space-x-3">
                        <div class="border-2 border-textPrimary text-textPrimary p-2 rounded-full flex-shrink-0 mt-0.5"><i data-lucide="clock" class="w-5 h-5"></i></div>
                        <div>
                            <h4 class="text-xs font-semibold text-gray-700 uppercase tracking-wider">JAM OPERASIONAL</h4>
                            <p class="text-xs font-bold text-textPrimary mt-1">Setiap Hari 09.00 - 21.00 WIB</p>
                        </div>
                    </div>
                    <div class="flex items-start space-x-3">
                        <div class="border-2 border-textPrimary text-textPrimary p-2 rounded-full flex-shrink-0 mt-0.5"><i data-lucide="phone" class="w-5 h-5"></i></div>
                        <div>
                            <h4 class="text-xs font-semibold text-gray-700 uppercase tracking-wider">KONTAK</h4>
                            <p class="text-xs font-bold text-textPrimary mt-1">0812-3456-7890</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- TAB: RESERVASI (placeholder, belum ada tabel barbers/reservations) --}}
        <section id="tab-reservasi" class="hidden">
            <div class="mb-6">
                <h1 class="text-3xl font-bold text-textPrimary tracking-tight">Reservasi</h1>
                <p class="text-sm text-textMuted mt-1">Pilih barber, tanggal, dan jam kunjungan Anda.</p>
            </div>

            <hr class="border-gray-200 mb-8" />

            <div class="bg-white border border-gray-200 rounded-lg shadow-sm px-5 py-10 text-center text-textMuted text-sm">
                Fitur reservasi belum tersedia.
            </div>
        </section>

        {{-- TAB: RIWAYAT --}}
        <section id="tab-riwayat" class="hidden">
            <div class="mb-6">
                <h1 class="text-3xl font-bold text-textPrimary tracking-tight">Riwayat Reservasi Saya</h1>
                <p class="text-sm text-textMuted mt-1">Daftar riwayat pemesanan jadwal cukur Anda.</p>
            </div>

            <hr class="border-gray-200 mb-8" />

            @php
                $riwayat = $riwayat ?? [];

                $statusInfo = fn ($s) => match ($s) {
                    'confirmed' => ['Selesai',    'bg-green-100 text-green-800'],
                    'cancelled' => ['Dibatalkan', 'bg-red-100 text-red-700'],
                    default     => ['Menunggu',   'bg-yellow-100 text-yellow-800'],
                };
            @endphp

            <div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-50 border-b border-gray-200 text-xs uppercase tracking-wider text-textSecondary">
                        <tr>
                            <th class="px-5 py-3 font-semibold">No</th>
                            <th class="px-5 py-3 font-semibold">Barber</th>
                            <th class="px-5 py-3 font-semibold">Tanggal</th>
                            <th class="px-5 py-3 font-semibold">Jam</th>
                            <th class="px-5 py-3 font-semibold">Status</th>
                            <th class="px-5 py-3 font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($riwayat as $i => $row)
                            @php [$label, $badge] = $statusInfo($row['status']); @endphp
                            <tr>
                                <td class="px-5 py-4">{{ $i + 1 }}</td>
                                <td class="px-5 py-4 font-medium">{{ $row['barber_name'] }}</td>
                                <td class="px-5 py-4">{{ $row['tanggal'] }}</td>
                                <td class="px-5 py-4">{{ $row['jam'] }} WIB</td>
                                <td class="px-5 py-4">
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $badge }}">{{ $label }}</span>
                                </td>
                                <td class="px-5 py-4"><span class="text-gray-400">-</span></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-10 text-center text-textMuted">Belum ada riwayat reservasi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

    </main>

    <footer class="border-t border-gray-200 py-4 text-center text-xs font-semibold tracking-widest text-textMuted uppercase">
        BARBERSHOP
    </footer>

    <script>
        lucide.createIcons();

        const TABS = ['about', 'reservasi', 'riwayat'];
        const ACTIVE = 'bg-white text-textPrimary font-semibold px-4 py-1.5 rounded text-sm shadow-sm transition-all';
        const IDLE   = 'text-textSecondary hover:text-textPrimary font-medium px-4 py-1.5 rounded text-sm transition-all';

        function showTab(name) {
            if (!TABS.includes(name)) name = 'about';
            TABS.forEach(t => {
                document.getElementById('tab-' + t).classList.toggle('hidden', t !== name);
                document.querySelector('[data-tab="' + t + '"]').className = (t === name) ? ACTIVE : IDLE;
            });
        }

        window.addEventListener('hashchange', () => showTab(location.hash.slice(1)));
        showTab(location.hash.slice(1));
    </script>
</body>
</html>
