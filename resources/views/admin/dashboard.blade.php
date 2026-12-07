<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Barbershop</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="min-h-screen flex flex-col bg-[#f9f9f9] text-gray-900 antialiased">

    <header class="bg-white border-b border-gray-200">
        <div class="max-w-[1088px] mx-auto px-4 py-2 flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-4">
                <span class="text-3xl leading-none">💈</span>
                <span class="font-bold tracking-wide">BARBERSHOP</span>
            </div>
            <nav class="flex flex-wrap gap-1 p-1 bg-gray-100 border border-gray-200 rounded text-sm text-gray-600">
                <button type="button" data-tab="barber" class="tab px-3 py-1.5 rounded bg-white text-black shadow-sm">Data Barber</button>
                <button type="button" data-tab="jadwal" class="tab px-3 py-1.5 rounded">Kelola Jadwal</button>
                <button type="button" data-tab="reservasi" class="tab px-3 py-1.5 rounded">Log Reservasi Pelanggan</button>
                <button type="button" data-tab="katalog" class="tab px-3 py-1.5 rounded">Log Katalog</button>
                <button type="button" data-tab="produk" class="tab px-3 py-1.5 rounded">Kelola Produk</button>
                <button type="button" data-tab="akun" class="tab px-3 py-1.5 rounded">Kelola Akun Admin</button>
            </nav>
        </div>
    </header>

    <main class="flex-1 w-full max-w-[992px] mx-auto px-4 py-8">
    @include('admin.barber')

    <section id="tab-jadwal" class="panel hidden">
        @include('admin.schedule')
    </section>

    <section id="tab-reservasi" class="panel hidden">
        @include('admin.reservation')
    </section>

    <section id="tab-katalog" class="panel hidden">
        @include('admin.order')
    </section>

    <section id="tab-produk" class="panel hidden">
        @include('admin.product')
    </section>
    <section id="tab-akun" class="panel hidden">
        @include('admin.akun')
    </section>
</main>

    <footer class="bg-white border-t border-gray-200 py-4 text-center text-xs text-gray-600">BARBERSHOP</footer>

    <script>
        function openTab(name) {
            document.querySelectorAll('.tab').forEach(t => ['bg-white', 'text-black', 'shadow-sm'].forEach(c => t.classList.toggle(c, t.dataset.tab === name)));
            document.querySelectorAll('.panel').forEach(p => p.classList.toggle('hidden', p.id !== 'tab-' + name));
        }

        document.querySelectorAll('.tab').forEach(tab => tab.addEventListener('click', () => {
            openTab(tab.dataset.tab);
            history.replaceState(null, '', '#' + tab.dataset.tab);
        }));

        const awal = location.hash.slice(1) || @json($errors->getBag('jadwal')->any() ? 'jadwal' : ($errors->getBag('produk')->any() ? 'produk' : null));
        if (awal && document.getElementById('tab-' + awal)) openTab(awal);
    </script>
</body>
</html>
