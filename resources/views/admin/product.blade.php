@php
    $produkErr = $errors->getBag('produk');
    $kategoriErr = $errors->getBag('kategori');
    $categories = \App\Models\Categorie::orderBy('name')->get();
    $produk = \App\Models\Product::with('categorie')
        ->when(request('cari_produk'), fn ($q, $v) => $q->whereRaw('LOWER(name) LIKE ?', ['%' . mb_strtolower($v) . '%']))
        ->orderBy('name')->paginate(10, ['*'], 'produk_page')->withQueryString()->fragment('produk');
    $editP = old('product_id');
@endphp

<div class="flex flex-col justify-between gap-4 md:flex-row md:items-end">
    <div>
        <p class="eyebrow text-mute">Inventori hair product</p>
        <h1 class="display mt-2 text-4xl md:text-5xl">Kelola <span class="text-flame">produk.</span></h1>
    </div>
    <div class="flex flex-wrap items-center gap-2">
        <button type="button" id="btn-tambah-kategori"
                class="inline-flex items-center gap-2 rounded-full border border-ink/20 bg-snow px-5 py-2.5 text-sm font-bold uppercase tracking-wide transition-colors hover:border-ink">
            <i data-lucide="plus" class="h-4 w-4"></i>Tambah kategori
        </button>
        <x-pill type="button" variant="flame" icon="plus" id="btn-tambah-produk">Tambah produk</x-pill>
    </div>
</div>
@if (session('pesan_produk'))<div class="{{ $ok }}">{{ session('pesan_produk') }}</div>@endif
@if (session('error_produk'))<div class="mt-6 rounded-2xl bg-red-100 px-4 py-3 text-sm font-semibold text-red-700">{{ session('error_produk') }}</div>@endif

<form method="GET" action="{{ route('admin.dashboard') }}#produk" class="mt-6 flex flex-wrap items-center gap-2">
    <input type="search" name="cari_produk" value="{{ request('cari_produk') }}" placeholder="Cari nama produk..." class="field !w-64 !rounded-full">
    <button type="submit" class="rounded-full bg-ink px-5 py-3 text-xs font-bold uppercase text-snow hover:bg-flame">Cari</button>
    @if (request()->filled('cari_produk'))<a href="{{ route('admin.dashboard') }}#produk" class="text-xs font-bold text-mute hover:text-ink">Reset</a>@endif
</form>

<div class="mt-4 {{ $wrap }}">
    <table class="w-full whitespace-nowrap text-left text-sm">
        <thead class="border-b border-ink/10 text-xs uppercase tracking-wider text-mute">
            <tr>@foreach (['Produk', 'Kategori', 'Harga', 'Stok', 'Status', ''] as $h)<th class="{{ $th }}">{{ $h }}</th>@endforeach</tr>
        </thead>
        <tbody class="divide-y divide-ink/10">
            @forelse ($produk as $p)
                @php $tipis = $p->stock < 5; @endphp
                <tr>
                    <td class="px-5 py-4">
                        <span class="flex items-center gap-4">
                            <img src="{{ $p->imageUrl() }}" alt="{{ $p->name }}" class="h-14 w-14 shrink-0 rounded-xl bg-paper object-cover">
                            <span>
                                <span class="block font-black uppercase">{{ $p->name }}</span>
                                @if ($p->description)
                                    <span class="block max-w-56 truncate text-xs text-mute">{{ $p->description }}</span>
                                @endif
                            </span>
                        </span>
                    </td>
                    <td class="px-5 py-4">
                        @if ($p->categorie)
                            <span class="rounded-full bg-paper px-3 py-1 text-xs font-bold uppercase text-ink">{{ $p->categorie->name }}</span>
                        @else
                            <span class="text-xs text-mute">-</span>
                        @endif
                    </td>
                    <td class="px-5 py-4 font-bold">Rp {{ number_format($p->price, 0, ',', '.') }}</td>
                    <td class="px-5 py-4">
                        <span class="flex items-center gap-3">
                            <span class="font-bold {{ $tipis ? 'text-flame' : '' }}">{{ $p->stock }}</span>
                            <span class="h-1.5 w-20 overflow-hidden rounded-full bg-paper">
                                <span class="block h-full {{ $tipis ? 'bg-flame' : 'bg-ink' }}" style="width: {{ min(100, $p->stock / 30 * 100) }}%"></span>
                            </span>
                            @if ($p->stock <= 0)
                                <span class="text-xs font-bold uppercase text-red-600">Habis</span>
                            @elseif ($tipis)
                                <span class="text-xs font-bold uppercase text-flame">Menipis</span>
                            @endif
                        </span>
                    </td>
                    <td class="px-5 py-4">
                        <span class="rounded-full px-3 py-1 text-xs font-bold uppercase {{ $p->is_active ? 'bg-green-100 text-green-800' : 'bg-ink/10 text-mute' }}">{{ $p->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                    </td>
                    <td class="px-5 py-4">
                        <div class="flex justify-end gap-2">
                            <button type="button"
                                    class="btn-edit-produk grid h-9 w-9 place-items-center rounded-full bg-ink text-snow transition-colors hover:bg-flame"
                                    aria-label="Edit {{ $p->name }}"
                                    data-id="{{ $p->id }}" data-url="{{ route('admin.products.update', $p) }}" data-name="{{ $p->name }}"
                                    data-categorie="{{ $p->categorie_id }}" data-image="{{ $p->imageUrl() }}"
                                    data-description="{{ $p->description }}" data-price="{{ (int) $p->price }}" data-stock="{{ $p->stock }}" data-active="{{ $p->is_active ? 1 : 0 }}">
                                <i data-lucide="pencil" class="h-4 w-4"></i>
                            </button>
                            <form method="POST" action="{{ route('admin.products.destroy', $p) }}" onsubmit="return confirm('Yakin hapus produk ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="grid h-9 w-9 place-items-center rounded-full border border-ink/20 transition-colors hover:border-flame hover:text-flame" aria-label="Hapus {{ $p->name }}">
                                    <i data-lucide="trash-2" class="h-4 w-4"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="px-5 py-14 text-center text-mute">{{ request()->filled('cari_produk') ? 'Produk tidak ditemukan.' : 'Belum ada produk.' }}</td></tr>
            @endforelse
        </tbody>
    </table>
    @if ($produk->hasPages())<div class="border-t border-ink/10 px-5 py-4">{{ $produk->links() }}</div>@endif
</div>

<dialog id="modal-produk" class="m-auto w-full max-w-lg rounded-3xl bg-paper p-6 shadow-2xl backdrop:bg-ink/60">
    <h2 id="p-judul" class="display text-3xl">Tambah <span class="text-flame">produk.</span></h2>
    @if ($produkErr->any())<div class="mt-4 rounded-2xl bg-red-100 px-4 py-3 text-sm text-red-700">@foreach ($produkErr->all() as $e)<p>{{ $e }}</p>@endforeach</div>@endif
    <form id="form-produk" method="POST" action="{{ $editP ? route('admin.products.update', $editP) : route('admin.products.store') }}" enctype="multipart/form-data" class="mt-5 flex flex-col gap-4">
        @csrf
        <input type="hidden" name="_method" value="PUT" id="p-method" @disabled(! $editP)><input type="hidden" name="product_id" value="{{ $editP }}">

        <div class="flex flex-col gap-2">
            <span class="eyebrow">Gambar produk (opsional)</span>
            <div class="flex items-center gap-4 rounded-2xl bg-snow p-3">
                <img id="p-preview" src="{{ asset('img/prod-1.png') }}" alt="Preview gambar produk" class="h-16 w-16 shrink-0 rounded-xl bg-paper object-cover">
                <div class="min-w-0 flex-1">
                    <input id="p-image" type="file" name="image" accept="image/png,image/jpeg,image/webp"
                           class="block w-full text-xs text-mute file:mr-3 file:cursor-pointer file:rounded-full file:border-0 file:bg-ink file:px-4 file:py-2 file:text-xs file:font-bold file:uppercase file:text-snow hover:file:bg-flame">
                    <p class="mt-1 text-[11px] text-mute">Format JPG, PNG, atau WEBP. Maks 2 MB.</p>
                </div>
            </div>
        </div>

        <label class="flex flex-col gap-2"><span class="eyebrow">Nama produk</span><input class="field" name="name" value="{{ old('name') }}" required></label>

        <div class="flex flex-col gap-2">
            <div class="flex items-center justify-between gap-2">
                <label for="p-categorie" class="eyebrow">Kategori produk</label>
                <button type="button" id="btn-kat-inline" class="text-xs font-bold uppercase text-flame hover:underline">+ Tambah kategori</button>
            </div>
            <select class="field" name="categorie_id" id="p-categorie" required>
                <option value="">Pilih kategori...</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat->id }}" @selected(old('categorie_id') == $cat->id)>{{ $cat->name }}</option>
                @endforeach
            </select>
            <div id="kat-inline-box" class="hidden flex-col gap-2 rounded-2xl bg-snow p-3">
                <div class="flex items-center gap-2">
                    <input type="text" id="kat-inline-name" placeholder="Nama kategori baru..." class="field !py-2 !text-sm">
                    <button type="button" id="btn-kat-inline-save" class="shrink-0 rounded-full bg-flame px-4 py-2 text-xs font-bold uppercase text-snow hover:bg-ink">Simpan</button>
                    <button type="button" id="btn-kat-inline-cancel" class="shrink-0 rounded-full border border-ink/20 px-3 py-2 text-xs font-bold uppercase hover:border-ink">Batal</button>
                </div>
                <p id="kat-inline-err" class="hidden text-xs font-semibold text-red-600"></p>
            </div>
        </div>

        <label class="flex flex-col gap-2"><span class="eyebrow">Deskripsi (opsional)</span><textarea class="field" name="description" rows="2">{{ old('description') }}</textarea></label>
        <div class="grid grid-cols-2 gap-4">
            <label class="flex flex-col gap-2"><span class="eyebrow">Harga (Rp)</span><input class="field" type="number" name="price" min="0" step="1" value="{{ old('price') }}" required></label>
            <label class="flex flex-col gap-2"><span class="eyebrow">Stok</span><input class="field" type="number" name="stock" min="0" step="1" value="{{ old('stock', 0) }}" required></label>
        </div>
        <label class="flex items-center gap-3 text-sm font-bold"><input type="hidden" name="is_active" value="0"><input type="checkbox" name="is_active" value="1" class="h-4 w-4 accent-flame" @checked(old('is_active', true))> Produk aktif</label>
        <div class="mt-2 flex justify-end gap-2">
            <button type="button" id="p-batal" class="rounded-full border border-ink/20 px-5 py-2.5 text-sm font-bold uppercase hover:border-ink">Batal</button>
            <button type="submit" class="rounded-full bg-ink px-6 py-2.5 text-sm font-bold uppercase text-snow hover:bg-flame">Simpan</button>
        </div>
    </form>
</dialog>

<dialog id="modal-kategori" class="m-auto w-full max-w-md rounded-3xl bg-paper p-6 shadow-2xl backdrop:bg-ink/60">
    <h2 class="display text-3xl">Tambah <span class="text-flame">kategori.</span></h2>
    @if ($kategoriErr->any())<div class="mt-4 rounded-2xl bg-red-100 px-4 py-3 text-sm text-red-700">@foreach ($kategoriErr->all() as $e)<p>{{ $e }}</p>@endforeach</div>@endif
    <form method="POST" action="{{ route('admin.categories.store') }}" class="mt-5 flex flex-col gap-4">
        @csrf
        <label class="flex flex-col gap-2">
            <span class="eyebrow">Nama kategori</span>
            <input class="field" name="name" value="{{ $kategoriErr->any() ? old('name') : '' }}" placeholder="Contoh: Styling, Beard Care" required>
        </label>
        <div class="mt-2 flex justify-end gap-2">
            <button type="button" id="k-batal" class="rounded-full border border-ink/20 px-5 py-2.5 text-sm font-bold uppercase hover:border-ink">Batal</button>
            <button type="submit" class="rounded-full bg-ink px-6 py-2.5 text-sm font-bold uppercase text-snow hover:bg-flame">Simpan</button>
        </div>
    </form>
</dialog>

@push('scripts')
<script>
(() => {
    const m = document.getElementById('modal-produk'), f = document.getElementById('form-produk'), el = f.elements;
    const mk = document.getElementById('modal-kategori');
    const imgInput = document.getElementById('p-image'), preview = document.getElementById('p-preview');
    const defaultPreview = @json(asset('img/prod-1.png'));
    const katSelect = document.getElementById('p-categorie');
    const katBox = document.getElementById('kat-inline-box'), katInput = document.getElementById('kat-inline-name'), katErr = document.getElementById('kat-inline-err');
    const katUrl = @json(route('admin.categories.store'));
    const csrf = @json(csrf_token());

    imgInput.addEventListener('change', () => {
        const file = imgInput.files?.[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = ev => { preview.src = ev.target.result; };
        reader.readAsDataURL(file);
    });

    function tutupInlineKat() {
        katBox.classList.add('hidden');
        katBox.classList.remove('flex');
        katInput.value = '';
        katErr.classList.add('hidden');
        katErr.textContent = '';
    }

    document.getElementById('btn-kat-inline').addEventListener('click', () => {
        const isHidden = katBox.classList.contains('hidden');
        if (isHidden) {
            katBox.classList.remove('hidden');
            katBox.classList.add('flex');
            katInput.focus();
        } else {
            tutupInlineKat();
        }
    });
    document.getElementById('btn-kat-inline-cancel').addEventListener('click', tutupInlineKat);

    async function simpanInlineKat() {
        const name = katInput.value.trim();
        if (!name) {
            katErr.textContent = 'Nama kategori wajib diisi!';
            katErr.classList.remove('hidden');
            return;
        }
        const btn = document.getElementById('btn-kat-inline-save');
        btn.disabled = true;
        katErr.classList.add('hidden');
        try {
            const res = await fetch(katUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrf,
                },
                credentials: 'same-origin',
                body: JSON.stringify({ name }),
            });
            const data = await res.json();
            if (!res.ok) {
                katErr.textContent = data.message || 'Gagal menambah kategori.';
                katErr.classList.remove('hidden');
                return;
            }
            const opt = document.createElement('option');
            opt.value = data.category.id;
            opt.textContent = data.category.name;
            katSelect.appendChild(opt);
            katSelect.value = String(data.category.id);
            tutupInlineKat();
        } catch (e) {
            katErr.textContent = 'Terjadi kesalahan jaringan, coba lagi.';
            katErr.classList.remove('hidden');
        } finally {
            btn.disabled = false;
        }
    }

    document.getElementById('btn-kat-inline-save').addEventListener('click', simpanInlineKat);
    katInput.addEventListener('keydown', e => {
        if (e.key === 'Enter') {
            e.preventDefault();
            simpanInlineKat();
        }
    });

    function buka(d) {
        const e = !!d; f.action = e ? d.url : @json(route('admin.products.store'));
        document.getElementById('p-method').disabled = !e; el.product_id.value = e ? d.id : '';
        document.getElementById('p-judul').innerHTML = (e ? 'Edit' : 'Tambah') + ' <span class="text-flame">produk.</span>';
        el.name.value = e ? d.name : ''; el.description.value = e ? d.description : ''; el.price.value = e ? d.price : ''; el.stock.value = e ? d.stock : 0;
        katSelect.value = e && d.categorie ? d.categorie : '';
        imgInput.value = '';
        preview.src = e && d.image ? d.image : defaultPreview;
        tutupInlineKat();
        f.querySelector('input[type=checkbox][name=is_active]').checked = e ? d.active === '1' : true;
        m.showModal();
    }
    document.getElementById('btn-tambah-produk').addEventListener('click', () => buka(null));
    document.querySelectorAll('.btn-edit-produk').forEach(b => b.addEventListener('click', () => buka(b.dataset)));
    document.getElementById('p-batal').addEventListener('click', () => m.close());
    document.getElementById('btn-tambah-kategori').addEventListener('click', () => mk.showModal());
    document.getElementById('k-batal').addEventListener('click', () => mk.close());
    @if ($produkErr->any()) m.showModal(); @endif
    @if ($kategoriErr->any()) mk.showModal(); @endif
})();
</script>
@endpush
