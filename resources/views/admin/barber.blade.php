@php
    $fields = ['name' => ['Nama barber', 'text'], 'specialization' => ['Spesialisasi', 'text'], 'phone' => ['No. telepon', 'tel'], 'email' => ['Email', 'email']];
    $editB = old('_form') === 'barber' ? old('edit_id') : null;
    $errB = old('_form') === 'barber' && $errors->any();
@endphp

<div class="flex flex-col justify-between gap-4 md:flex-row md:items-end">
    <div>
        <p class="eyebrow text-mute">Manajemen capster</p>
        <h1 class="display mt-2 text-4xl md:text-5xl">Data <span class="text-flame">barber.</span></h1>
    </div>
    <x-pill type="button" variant="flame" icon="plus" id="btn-tambah-barber">Tambah barber</x-pill>
</div>
@if (session('pesan_sukses'))<div class="{{ $ok }}">{{ session('pesan_sukses') }}</div>@endif

<div class="mt-8 grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
    @forelse ($barbers as $b)
        <article class="flex flex-col overflow-hidden rounded-2xl bg-snow">
            <div class="relative aspect-[16/10] bg-ink">
                <img src="{{ asset('img/barber-' . ((($b->id - 1) % 3) + 1) . '.png') }}" alt="{{ $b->name }}" class="h-full w-full object-cover object-top">
                <span class="absolute left-3 top-3 rounded-full px-3 py-1 text-xs font-bold uppercase {{ $b->status === 'active' ? 'bg-flame text-snow' : 'bg-snow text-ink' }}">
                    {{ $b->status === 'active' ? 'Aktif' : 'Nonaktif' }}
                </span>
            </div>
            <div class="flex flex-1 flex-col gap-4 p-5">
                <div>
                    <h3 class="display text-2xl">{{ $b->name }}</h3>
                    <p class="mt-1 text-sm font-bold text-flame">{{ $b->specialization }}</p>
                </div>
                <dl class="grid grid-cols-1 gap-2 text-sm">
                    <div><dt class="eyebrow text-mute">No. HP</dt><dd class="font-bold">{{ $b->phone }}</dd></div>
                    <div><dt class="eyebrow text-mute">Email</dt><dd class="truncate font-bold">{{ $b->email }}</dd></div>
                </dl>
                <div class="mt-auto flex gap-2">
                    <button type="button"
                            class="btn-edit-barber inline-flex flex-1 items-center justify-center gap-2 rounded-full bg-ink py-2.5 text-xs font-bold uppercase text-snow transition-colors hover:bg-flame"
                            data-id="{{ $b->id }}" data-url="{{ route('admin.barbers.update', $b) }}"
                            data-name="{{ $b->name }}" data-specialization="{{ $b->specialization }}"
                            data-phone="{{ $b->phone }}" data-email="{{ $b->email }}">
                        <i data-lucide="pencil" class="h-3.5 w-3.5"></i>Edit
                    </button>
                    <form method="POST" action="{{ route('admin.barbers.destroy', $b) }}" onsubmit="return confirm('Yakin hapus barber ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="grid h-10 w-10 place-items-center rounded-full border border-ink/20 transition-colors hover:border-flame hover:text-flame" aria-label="Hapus {{ $b->name }}">
                            <i data-lucide="trash-2" class="h-4 w-4"></i>
                        </button>
                    </form>
                </div>
            </div>
        </article>
    @empty
        <p class="text-mute">Belum ada barber.</p>
    @endforelse
</div>

<dialog id="modal-barber" class="m-auto w-full max-w-lg rounded-3xl bg-paper p-6 shadow-2xl backdrop:bg-ink/60">
    <h2 id="b-judul" class="display text-3xl">Tambah <span class="text-flame">barber.</span></h2>
    @if ($errB)<div class="mt-4 rounded-2xl bg-red-100 px-4 py-3 text-sm text-red-700">@foreach ($errors->all() as $e)<p>{{ $e }}</p>@endforeach</div>@endif
    <form id="form-barber" method="POST" action="{{ $editB ? route('admin.barbers.update', $editB) : route('admin.barbers.store') }}" class="mt-5 flex flex-col gap-4">
        @csrf
        <input type="hidden" name="_method" value="PUT" id="b-method" @disabled(! $editB)>
        <input type="hidden" name="_form" value="barber"><input type="hidden" name="edit_id" value="{{ $editB }}">
        @foreach ($fields as $n => [$l, $t])
            <label class="flex flex-col gap-2"><span class="eyebrow">{{ $l }}</span><input class="field" type="{{ $t }}" name="{{ $n }}" value="{{ old('_form') === 'barber' ? old($n) : '' }}" required></label>
        @endforeach
        <div class="mt-2 flex justify-end gap-2">
            <button type="button" id="b-batal" class="rounded-full border border-ink/20 px-5 py-2.5 text-sm font-bold uppercase hover:border-ink">Batal</button>
            <button type="submit" class="rounded-full bg-ink px-6 py-2.5 text-sm font-bold uppercase text-snow hover:bg-flame">Simpan</button>
        </div>
    </form>
</dialog>

@push('scripts')
<script>
(() => {
    const m = document.getElementById('modal-barber'), f = document.getElementById('form-barber');
    function buka(d) {
        const e = !!d; f.action = e ? d.url : @json(route('admin.barbers.store'));
        document.getElementById('b-method').disabled = !e; f.elements.edit_id.value = e ? d.id : '';
        document.getElementById('b-judul').innerHTML = (e ? 'Edit' : 'Tambah') + ' <span class="text-flame">barber.</span>';
        ['name', 'specialization', 'phone', 'email'].forEach(k => f.elements[k].value = e ? d[k] : '');
        m.showModal();
    }
    document.getElementById('btn-tambah-barber').addEventListener('click', () => buka(null));
    document.querySelectorAll('.btn-edit-barber').forEach(b => b.addEventListener('click', () => buka(b.dataset)));
    document.getElementById('b-batal').addEventListener('click', () => m.close());
    @if ($errB) m.showModal(); @endif
})();
</script>
@endpush
