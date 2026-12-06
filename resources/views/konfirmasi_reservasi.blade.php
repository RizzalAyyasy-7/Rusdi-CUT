<div id="modal-konfirmasi" class="fixed inset-0 z-50 hidden items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="modal-konfirmasi-judul">
    <div data-tutup class="absolute inset-0 bg-black/40"></div>

    <div class="relative max-h-full w-full max-w-[576px] overflow-y-auto rounded bg-[#f9f9f9] p-6 shadow-xl">
        <h2 id="modal-konfirmasi-judul" class="text-2xl font-bold text-black">Konfirmasi Data Reservasi</h2>
        <p class="mt-1 text-sm text-gray-600">Harap periksa kembali detail pesanan jadwal Anda sebelum mengonfirmasi.</p>

        <div class="mt-6 rounded border border-gray-300 bg-white p-6">
            <div class="flex items-center justify-between border-b border-gray-200 pb-3">
                <span class="text-xs uppercase tracking-wider text-gray-500">Detail Booking</span>
                <span class="rounded bg-gray-100 px-2 py-0.5 text-xs font-medium text-gray-900">DRAFT</span>
            </div>

            <dl>
                <div data-baris="pelanggan" class="flex items-start justify-between gap-4 border-b border-gray-200 py-3 text-sm">
                    <dt class="text-gray-600">Nama Pelanggan</dt>
                    <dd class="text-right font-medium text-gray-900" data-isi="pelanggan"></dd>
                </div>
                <div data-baris="barber" class="flex items-start justify-between gap-4 border-b border-gray-200 py-3 text-sm">
                    <dt class="text-gray-600">Barber / Kapster</dt>
                    <dd class="text-right font-medium text-gray-900">
                        <span data-isi="barber"></span>
                        <span data-baris="spesialisasi" class="block text-xs font-normal text-gray-500" data-isi="spesialisasi"></span>
                    </dd>
                </div>
                <div data-baris="tanggal" class="flex items-start justify-between gap-4 border-b border-gray-200 py-3 text-sm">
                    <dt class="text-gray-600">Tanggal Kunjungan</dt>
                    <dd class="text-right font-medium text-gray-900" data-isi="tanggal"></dd>
                </div>
                <div data-baris="jam" class="flex items-start justify-between gap-4 border-b border-gray-200 py-3 text-sm">
                    <dt class="text-gray-600">Jam / Slot Waktu</dt>
                    <dd class="text-right font-medium text-gray-900" data-isi="jam"></dd>
                </div>
                <div data-baris="produk" class="flex items-start justify-between gap-4 border-b border-gray-200 py-3 text-sm">
                    <dt class="text-gray-600">Produk Dipilih</dt>
                    <dd class="text-right font-medium text-gray-900" data-isi="produk"></dd>
                </div>
                <div class="flex items-start justify-between gap-4 border-b border-gray-200 py-3 text-sm">
                    <dt class="text-gray-600">Status Pembayaran</dt>
                    <dd class="text-right font-medium text-gray-900">Bayar di Kasir (Offline)</dd>
                </div>
            </dl>

            <div data-baris="totalProduk" class="mt-3 hidden items-center justify-between rounded bg-gray-100 px-3 py-3">
                <span class="text-sm font-semibold text-gray-900">Total Produk</span>
                <span class="text-lg font-semibold text-gray-900" data-isi="totalProduk"></span>
            </div>

            <div data-baris="biaya" class="mt-3 hidden items-center justify-between rounded bg-gray-100 px-3 py-3">
                <span class="text-sm font-semibold text-gray-900">Biaya</span>
                <span class="text-lg font-semibold text-gray-900" data-isi="biaya"></span>
            </div>

            <div class="mt-4 flex gap-3 rounded border border-gray-300 bg-gray-100 p-3 text-xs text-gray-600">
                <svg class="mt-0.5 h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
                <p>Harap hadir 10 menit sebelum jadwal Anda dimulai. Keterlambatan lebih dari 15 menit dapat membatalkan nomor antrean.</p>
            </div>
        </div>

        <div class="mt-6 flex items-center justify-between gap-3">
            <button type="button" data-tutup class="h-10 rounded border border-gray-300 bg-white px-4 text-sm font-medium text-gray-900 hover:bg-gray-50">Kembali / Ubah</button>
            <button type="button" id="modal-konfirmasi-ok" class="h-10 rounded bg-black px-6 text-sm font-medium text-white hover:bg-gray-800 disabled:opacity-60">Konfirmasi Reservasi</button>
        </div>
    </div>
</div>

<script>
    (function () {
        const form = document.getElementById(@json($formId));
        const modal = document.getElementById('modal-konfirmasi');
        const tombolOk = document.getElementById('modal-konfirmasi-ok');
        if (!form || !modal) return;

        const isi = (nama, nilai) => modal.querySelectorAll('[data-isi="' + nama + '"]').forEach(n => { n.textContent = nilai || ''; });
        const baris = (nama, tampil) => modal.querySelectorAll('[data-baris="' + nama + '"]').forEach(n => {
            n.classList.toggle('hidden', !tampil);
            if (nama === 'biaya' || nama === 'totalProduk') n.classList.toggle('flex', tampil);
        });

        function formatTanggal(nilai) {
            if (!nilai) return '';
            const d = new Date(nilai + 'T00:00:00');
            return isNaN(d) ? nilai : d.toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' });
        }

        function formatRupiah(nilai) {
            const angka = Number(nilai);
            return !nilai || isNaN(angka) ? '' : 'Rp ' + new Intl.NumberFormat('id-ID').format(angka);
        }

        function isiModal() {
            const pelanggan = form.dataset.pelanggan || '';
            const barber = form.dataset.barberNama || '';
            const spesialisasi = form.dataset.barberSpesialisasi || '';
            const tanggal = formatTanggal(form.elements['reservation_date'].value);
            const jamNilai = form.elements['time_slot'].value;
            const jam = jamNilai ? jamNilai.slice(0, 5) + ' WIB' : '';
            const biaya = formatRupiah(form.dataset.biaya);
            const produk = form.dataset.produk || '';
            const totalProduk = formatRupiah(form.dataset.totalProduk);

            isi('pelanggan', pelanggan);
            isi('barber', barber);
            isi('spesialisasi', spesialisasi);
            isi('tanggal', tanggal);
            isi('jam', jam);
            isi('biaya', biaya);
            isi('produk', produk);
            isi('totalProduk', totalProduk);

            baris('pelanggan', !!pelanggan);
            baris('barber', !!barber);
            baris('spesialisasi', !!spesialisasi);
            baris('tanggal', !!tanggal);
            baris('jam', !!jam);
            baris('biaya', !!biaya);
            baris('produk', !!produk);
            baris('totalProduk', !!totalProduk);
        }

        function buka() {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.classList.add('overflow-hidden');
            tombolOk.focus();
        }

        function tutup() {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.classList.remove('overflow-hidden');
        }

        let sudahKonfirmasi = false;

        form.addEventListener('submit', function (e) {
            if (sudahKonfirmasi) return;
            e.preventDefault();
            if (!form.reportValidity()) return;
            isiModal();
            buka();
        });

        modal.querySelectorAll('[data-tutup]').forEach(n => n.addEventListener('click', tutup));
        document.addEventListener('keydown', e => { if (e.key === 'Escape' && !modal.classList.contains('hidden')) tutup(); });

        tombolOk.addEventListener('click', function () {
            sudahKonfirmasi = true;
            tombolOk.disabled = true;
            tombolOk.textContent = 'Memproses...';
            form.submit();
        });

        window.addEventListener('pageshow', function () {
            sudahKonfirmasi = false;
            tombolOk.disabled = false;
            tombolOk.textContent = 'Konfirmasi Reservasi';
            tutup();
        });
    })();
</script>
