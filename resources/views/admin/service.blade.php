@php
    $layananErr = $errors->getBag('layanan');
    $services = \App\Models\Service::orderBy('id')->get();
    $editId = old('service_id');
    $aktif = $services->where('is_active', true)->count();
@endphp

<div class="flex flex-col justify-between gap-4 md:flex-row md:items-end">
    <div>
        <p class="eyebrow text-mute">Menu &amp; harga</p>
        <h1 class="display mt-2 text-4xl md:text-5xl">Kelola <span class="text-flame">layanan.</span></h1>
    </div>
    <x-pill type="button" variant="flame" icon="plus" id="btn-tambah-layanan">Tambah layanan</x-pill>
</div>

@if (session('pesan_layanan'))
    <div class="{{ $ok }}">{{ session('pesan_layanan') }}</div>
@endif

<p class="mt-6 text-sm text-mute"><strong class="text-ink">{{ $aktif }}</strong> dari {{ $services->count() }} layanan aktif</p>

<ul class="mt-6 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
    @forelse ($services as $s)
        <li class="flex flex-col gap-5 rounded-2xl p-6 {{ $s->is_active ? 'bg-snow' : 'bg-snow/50' }}">
            <div class="flex items-start justify-between gap-3">
                <span class="rounded-full bg-paper px-3 py-1 text-xs font-bold uppercase">ID S{{ $s->id }}</span>
                <span class="rounded-full px-3 py-1 text-xs font-bold uppercase {{ $s->is_active ? 'bg-flame text-snow' : 'bg-ink/10 text-mute' }}">
                    {{ $s->is_active ? 'Aktif' : 'Nonaktif' }}
                </span>
            </div>

            <div class="{{ $s->is_active ? '' : 'opacity-50' }}">
                <h3 class="display text-balance text-3xl">{{ $s->name }}</h3>
                @if ($s->description)
                    <p class="mt-2 text-sm leading-relaxed text-mute">{{ $s->description }}</p>
                @endif
            </div>

            <dl class="grid grid-cols-2 gap-3 border-t border-ink/10 pt-4 {{ $s->is_active ? '' : 'opacity-50' }}">
                <div>
                    <dt class="eyebrow text-mute">Harga</dt>
                    <dd class="display mt-1 text-2xl">Rp {{ number_format($s->price, 0, ',', '.') }}</dd>
                </div>
                <div>
                    <dt class="eyebrow text-mute">Durasi</dt>
                    <dd class="display mt-1 text-2xl">{{ $s->duration_minutes }} mnt</dd>
                </div>
            </dl>

            <div class="mt-auto flex gap-2">
                <button type="button" class="btn-edit-layanan inline-flex flex-1 items-center justify-center gap-2 rounded-full bg-ink px-4 py-2.5 text-xs font-bold uppercase text-snow transition-colors hover:bg-flame"
                        data-url="{{ route('admin.services.update', $s) }}" data-id="{{ $s->id }}" data-name="{{ $s->name }}"
                        data-description="{{ $s->description }}" data-price="{{ (int) $s->price }}"
                        data-duration="{{ $s->duration_minutes }}" data-active="{{ $s->is_active ? 1 : 0 }}">
                    <i data-lucide="pencil" class="h-3.5 w-3.5"></i>Edit
                </button>
                <form method="POST" action="{{ route('admin.services.destroy', $s) }}" onsubmit="return confirm('Yakin hapus layanan ini?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="grid h-10 w-10 place-items-center rounded-full border border-ink/20 transition-colors hover:border-flame hover:text-flame" aria-label="Hapus {{ $s->name }}">
                        <i data-lucide="trash-2" class="h-4 w-4"></i>
                    </button>
                </form>
            </div>
        </li>
    @empty
        <li class="rounded-2xl bg-snow p-10 text-center text-mute md:col-span-2 xl:col-span-3">Belum ada layanan.</li>
    @endforelse
</ul>

<dialog id="modal-layanan" class="m-auto w-full max-w-lg rounded-3xl bg-paper p-6 shadow-2xl backdrop:bg-ink/60">
    <h2 id="s-judul" class="display text-3xl">Tambah <span class="text-flame">layanan.</span></h2>
    @if ($layananErr->any())
        <div class="mt-4 rounded-2xl bg-red-100 px-4 py-3 text-sm text-red-700">@foreach ($layananErr->all() as $e)<p>{{ $e }}</p>@endforeach</div>
    @endif
    <form id="form-layanan" method="POST" action="{{ $editId ? route('admin.services.update', $editId) : route('admin.services.store') }}" class="mt-5 flex flex-col gap-4">
        @csrf
        <input type="hidden" name="_method" value="PUT" id="s-method" @disabled(! $editId)>
        <input type="hidden" name="service_id" id="s-id" value="{{ $editId }}">
        <label class="flex flex-col gap-2"><span class="eyebrow">Nama layanan</span><input class="field" name="name" value="{{ old('name') }}" required></label>
        <label class="flex flex-col gap-2"><span class="eyebrow">Deskripsi (opsional)</span><textarea class="field" name="description" rows="2">{{ old('description') }}</textarea></label>
        <div class="grid grid-cols-2 gap-4">
            <label class="flex flex-col gap-2"><span class="eyebrow">Harga (Rp)</span><input class="field" type="number" name="price" min="0" step="1" value="{{ old('price') }}" required></label>
            <label class="flex flex-col gap-2"><span class="eyebrow">Durasi (menit)</span><input class="field" type="number" name="duration_minutes" min="5" step="5" value="{{ old('duration_minutes', 30) }}" required></label>
        </div>
        <label class="flex items-center gap-3 text-sm font-bold"><input type="hidden" name="is_active" value="0"><input type="checkbox" name="is_active" value="1" class="h-4 w-4 accent-flame" @checked(old('is_active', true))> Layanan aktif</label>
        <div class="mt-2 flex justify-end gap-2">
            <button type="button" id="s-batal" class="rounded-full border border-ink/20 px-5 py-2.5 text-sm font-bold uppercase hover:border-ink">Batal</button>
            <button type="submit" class="rounded-full bg-ink px-6 py-2.5 text-sm font-bold uppercase text-snow hover:bg-flame">Simpan</button>
        </div>
    </form>
</dialog>

@push('scripts')
<script>
(() => {
    const modal = document.getElementById('modal-layanan'), form = document.getElementById('form-layanan'), el = form.elements;
    function buka(edit, d = {}) {
        form.action = edit ? d.url : @json(route('admin.services.store'));
        document.getElementById('s-method').disabled = !edit;
        el.service_id.value = edit ? d.id : '';
        document.getElementById('s-judul').innerHTML = (edit ? 'Edit' : 'Tambah') + ' <span class="text-flame">layanan.</span>';
        el.name.value = d.name || ''; el.description.value = d.description || ''; el.price.value = d.price || ''; el.duration_minutes.value = d.duration || 30;
        form.querySelector('input[type=checkbox][name=is_active]').checked = edit ? d.active === '1' : true;
        modal.showModal();
    }
    document.getElementById('btn-tambah-layanan').addEventListener('click', () => buka(false));
    document.querySelectorAll('.btn-edit-layanan').forEach(b => b.addEventListener('click', () => buka(true, b.dataset)));
    document.getElementById('s-batal').addEventListener('click', () => modal.close());
    @if ($layananErr->any()) modal.showModal(); @endif
})();
</script>
@endpush
