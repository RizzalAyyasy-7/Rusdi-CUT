<div id="modal-konfirmasi" class="fixed inset-0 z-50 hidden items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="modal-konfirmasi-judul">
    <div data-tutup class="absolute inset-0 bg-ink/60"></div>
    <div class="relative max-h-full w-full max-w-lg overflow-y-auto rounded-3xl bg-paper p-6 shadow-2xl">
        <h2 id="modal-konfirmasi-judul" class="display text-3xl">Konfirmasi<br><span class="text-flame">reservasi.</span></h2>
        <p class="mt-2 text-sm text-mute">Periksa kembali detail pesanan sebelum mengonfirmasi.</p>

        <div class="mt-5 rounded-2xl bg-snow p-5">
            <div class="flex items-center justify-between border-b border-ink/10 pb-3"><span class="eyebrow text-mute">Detail booking</span><span class="rounded-full bg-ink/10 px-2.5 py-0.5 text-xs font-bold">DRAFT</span></div>
            <dl class="text-sm">
                @foreach (['pelanggan' => 'Nama pelanggan', 'barber' => 'Barber', 'tanggal' => 'Tanggal', 'jam' => 'Jam', 'produk' => 'Produk dipilih'] as $k => $l)
                    <div data-baris="{{ $k }}" class="flex justify-between gap-4 border-b border-ink/10 py-3">
                        <dt class="text-mute">{{ $l }}</dt>
                        <dd class="text-right font-bold"><span data-isi="{{ $k }}"></span>@if ($k === 'barber')<span data-baris="spesialisasi" data-isi="spesialisasi" class="block text-xs font-normal text-mute"></span>@endif</dd>
                    </div>
                @endforeach
                <div class="flex justify-between gap-4 py-3"><dt class="text-mute">Pembayaran</dt><dd class="font-bold">Bayar di kasir</dd></div>
            </dl>
            <div data-baris="biaya" class="hidden items-center justify-between rounded-xl bg-paper px-3 py-3"><span class="font-bold">Biaya</span><span class="text-lg font-black" data-isi="biaya"></span></div>
            <div data-baris="totalProduk" class="mt-2 hidden items-center justify-between rounded-xl bg-paper px-3 py-3"><span class="font-bold">Total produk</span><span class="text-lg font-black" data-isi="totalProduk"></span></div>
            <p class="mt-4 rounded-xl bg-paper p-3 text-xs leading-relaxed text-mute">Harap hadir 10 menit sebelum jadwal. Keterlambatan lebih dari 15 menit dapat membatalkan nomor antrean.</p>
        </div>

        <div class="mt-5 flex items-center justify-between gap-3">
            <button type="button" data-tutup class="rounded-full border border-ink/20 px-5 py-2.5 text-sm font-bold uppercase tracking-wide hover:border-ink">Ubah</button>
            <button type="button" id="modal-konfirmasi-ok" class="rounded-full bg-ink px-6 py-2.5 text-sm font-bold uppercase tracking-wide text-snow hover:bg-flame disabled:opacity-60">Konfirmasi reservasi</button>
        </div>
    </div>
</div>

@push('scripts')
<script>
(() => {
    const form = document.getElementById(@json($formId)), modal = document.getElementById('modal-konfirmasi'), ok = document.getElementById('modal-konfirmasi-ok');
    if (!form || !modal) return;
    const isi = (n, v) => modal.querySelectorAll('[data-isi="' + n + '"]').forEach(e => { e.textContent = v || ''; });
    const baris = (n, t) => modal.querySelectorAll('[data-baris="' + n + '"]').forEach(e => { e.classList.toggle('hidden', !t); if (n === 'biaya' || n === 'totalProduk') e.classList.toggle('flex', t); });
    const tgl = v => { if (!v) return ''; const d = new Date(v + 'T00:00:00'); return isNaN(d) ? v : d.toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' }); };
    const rp = v => { const a = Number(v); return !v || isNaN(a) ? '' : 'Rp ' + new Intl.NumberFormat('id-ID').format(a); };

    function isiModal() {
        const d = form.dataset, j = form.elements['time_slot'].value;
        const data = { pelanggan: d.pelanggan, barber: d.barberNama, spesialisasi: d.barberSpesialisasi, tanggal: tgl(form.elements['reservation_date'].value), jam: j ? j.slice(0, 5) + ' WIB' : '', biaya: rp(d.biaya), produk: d.produk, totalProduk: rp(d.totalProduk) };
        Object.entries(data).forEach(([k, v]) => { isi(k, v); baris(k, !!v); });
    }
    const buka = () => { modal.classList.remove('hidden'); modal.classList.add('flex'); document.body.classList.add('overflow-hidden'); ok.focus(); };
    const tutup = () => { modal.classList.add('hidden'); modal.classList.remove('flex'); document.body.classList.remove('overflow-hidden'); };
    let sudah = false;
    form.addEventListener('submit', e => { if (sudah) return; e.preventDefault(); if (!form.reportValidity()) return; isiModal(); buka(); });
    modal.querySelectorAll('[data-tutup]').forEach(n => n.addEventListener('click', tutup));
    document.addEventListener('keydown', e => { if (e.key === 'Escape' && !modal.classList.contains('hidden')) tutup(); });
    ok.addEventListener('click', () => { sudah = true; ok.disabled = true; ok.textContent = 'Memproses...'; form.submit(); });
    addEventListener('pageshow', () => { sudah = false; ok.disabled = false; ok.textContent = 'Konfirmasi reservasi'; tutup(); });
})();
</script>
@endpush
<div id="modal-konfirmasi" class="fixed inset-0 z-50 hidden items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="modal-konfirmasi-judul">
    <div data-tutup class="absolute inset-0 bg-ink/60"></div>
    <div class="relative max-h-full w-full max-w-lg overflow-y-auto rounded-3xl bg-paper p-6 shadow-2xl">
        <h2 id="modal-konfirmasi-judul" class="display text-3xl">Konfirmasi<br><span class="text-flame">reservasi.</span></h2>
        <p class="mt-2 text-sm text-mute">Periksa kembali detail pesanan sebelum mengonfirmasi.</p>

        <div class="mt-5 rounded-2xl bg-snow p-5">
            <div class="flex items-center justify-between border-b border-ink/10 pb-3"><span class="eyebrow text-mute">Detail booking</span><span class="rounded-full bg-ink/10 px-2.5 py-0.5 text-xs font-bold">DRAFT</span></div>
            <dl class="text-sm">
                @foreach (['pelanggan' => 'Nama pelanggan', 'barber' => 'Barber', 'tanggal' => 'Tanggal', 'jam' => 'Jam'] as $k => $l)
                    <div data-baris="{{ $k }}" class="flex justify-between gap-4 border-b border-ink/10 py-3">
                        <dt class="text-mute">{{ $l }}</dt>
                        <dd class="text-right font-bold"><span data-isi="{{ $k }}"></span>@if ($k === 'barber')<span data-baris="spesialisasi" data-isi="spesialisasi" class="block text-xs font-normal text-mute"></span>@endif</dd>
                    </div>
                @endforeach
                <div class="flex justify-between gap-4 py-3"><dt class="text-mute">Pembayaran</dt><dd class="font-bold">Bayar di kasir</dd></div>
            </dl>
            <div data-baris="produk" class="mb-3 hidden border-t border-ink/10 py-3 text-sm">
                <p class="text-mute">Produk dipesan</p>
                <ul data-isi="produk-list" class="mt-2 space-y-1"></ul>
                <div class="mt-2 flex justify-between border-t border-ink/10 pt-2 font-bold"><span>Total produk</span><span data-isi="produk-total"></span></div>
            </div>
            <div data-baris="biaya" class="hidden items-center justify-between rounded-xl bg-paper px-3 py-3"><span class="font-bold">Biaya</span><span class="text-lg font-black" data-isi="biaya"></span></div>
            <p class="mt-4 rounded-xl bg-paper p-3 text-xs leading-relaxed text-mute">Harap hadir 10 menit sebelum jadwal. Keterlambatan lebih dari 15 menit dapat membatalkan nomor antrean.</p>
        </div>

        <div class="mt-5 flex items-center justify-between gap-3">
            <button type="button" data-tutup class="rounded-full border border-ink/20 px-5 py-2.5 text-sm font-bold uppercase tracking-wide hover:border-ink">Ubah</button>
            <button type="button" id="modal-konfirmasi-ok" class="rounded-full bg-ink px-6 py-2.5 text-sm font-bold uppercase tracking-wide text-snow hover:bg-flame disabled:opacity-60">Konfirmasi reservasi</button>
        </div>
    </div>
</div>

@push('scripts')
<script>
(() => {
    const form = document.getElementById(@json($formId)), modal = document.getElementById('modal-konfirmasi'), ok = document.getElementById('modal-konfirmasi-ok');
    if (!form || !modal) return;
    const isi = (n, v) => modal.querySelectorAll('[data-isi="' + n + '"]').forEach(e => { e.textContent = v || ''; });
    const baris = (n, t) => modal.querySelectorAll('[data-baris="' + n + '"]').forEach(e => { e.classList.toggle('hidden', !t); if (n === 'biaya') e.classList.toggle('flex', t); });
    const tgl = v => { if (!v) return ''; const d = new Date(v + 'T00:00:00'); return isNaN(d) ? v : d.toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' }); };
    const rp = v => { const a = Number(v); return !v || isNaN(a) ? '' : 'Rp ' + new Intl.NumberFormat('id-ID').format(a); };

    function isiModal() {
        const d = form.dataset, j = form.elements['time_slot'].value;
        const data = { pelanggan: d.pelanggan, barber: d.barberNama, spesialisasi: d.barberSpesialisasi, tanggal: tgl(form.elements['reservation_date'].value), jam: j ? j.slice(0, 5) + ' WIB' : '', biaya: rp(d.biaya) };
        Object.entries(data).forEach(([k, v]) => { isi(k, v); baris(k, !!v); });

        const ids = form.querySelectorAll('input[name="product_ids[]"]'), qs = form.querySelectorAll('input[name="quantities[]"]');
        const item = [...ids].map((el, i) => ({ nama: el.dataset.nama, harga: Number(el.dataset.harga), qty: Number(qs[i].value) }));
        modal.querySelector('[data-isi="produk-list"]').replaceChildren(...item.map(it => {
            const li = document.createElement('li'), a = document.createElement('span'), b = document.createElement('span');
            li.className = 'flex justify-between gap-3'; b.className = 'font-bold';
            a.textContent = it.nama + ' ×' + it.qty; b.textContent = rp(it.harga * it.qty);
            li.append(a, b); return li;
        }));
        isi('produk-total', rp(item.reduce((t, it) => t + it.harga * it.qty, 0)));
        baris('produk', item.length > 0);
    }
    const buka = () => { modal.classList.remove('hidden'); modal.classList.add('flex'); document.body.classList.add('overflow-hidden'); ok.focus(); };
    const tutup = () => { modal.classList.add('hidden'); modal.classList.remove('flex'); document.body.classList.remove('overflow-hidden'); };
    let sudah = false;
    form.addEventListener('submit', e => { if (sudah) return; e.preventDefault(); if (!form.reportValidity()) return; isiModal(); buka(); });
    modal.querySelectorAll('[data-tutup]').forEach(n => n.addEventListener('click', tutup));
    document.addEventListener('keydown', e => { if (e.key === 'Escape' && !modal.classList.contains('hidden')) tutup(); });
    ok.addEventListener('click', () => { sudah = true; ok.disabled = true; ok.textContent = 'Memproses...'; form.submit(); });
    addEventListener('pageshow', () => { sudah = false; ok.disabled = false; ok.textContent = 'Konfirmasi reservasi'; tutup(); });
})();
</script>
@endpush
