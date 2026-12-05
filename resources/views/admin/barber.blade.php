@php
    $editId = old('edit_id');
    $input = 'mt-1 w-full bg-gray-100 rounded-sm px-3 py-2 outline-none focus:ring-1 focus:ring-black';
    $fields = [
        'name' => ['Nama Barber', 'text', 'Abdullah Hammam'],
        'specialization' => ['Spesialisasi', 'text', 'Beard Grooming & Cut'],
        'phone' => ['No. Telepon', 'tel', '081277778888'],
        'email' => ['Email', 'email', 'barber@gmail.com'],
    ];
@endphp

<section id="tab-barber" class="panel space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4 bg-gray-100 rounded p-4">
        <div>
            <h1 class="text-2xl font-bold">Manajemen Data Barber (Admin)</h1>
            <p class="text-sm text-gray-600 mt-1">Kelola daftar data kapster / barber yang bekerja.</p>
        </div>
        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button type="submit" class="border border-black rounded-sm px-4 py-2 text-sm font-medium hover:bg-black hover:text-white">&#x21AA; Logout</button>
        </form>
    </div>

    @if (session('pesan_sukses'))
        <div class="rounded border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">{{ session('pesan_sukses') }}</div>
    @endif
    @if ($errors->any() && ! $editId)
        <div class="rounded border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="flex justify-end">
        <input type="search" id="cari" placeholder="Cari nama barber..." class="w-64 bg-white rounded-sm shadow-sm px-3 py-2 text-sm outline-none focus:ring-1 focus:ring-black">
    </div>

    <div class="bg-white rounded shadow-sm overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-100 text-xs uppercase tracking-wide">
                <tr class="h-14 text-left">
                    <th class="px-5 w-16">No</th>
                    <th class="px-5">Foto</th>
                    <th class="px-5">Nama Barber</th>
                    <th class="px-5">Spesialisasi</th>
                    <th class="px-5">No. Telepon</th>
                    <th class="px-5 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($barbers as $barber)
                    @php
                        $inisial = collect(preg_split('/\s+/', trim($barber->name)))
                            ->take(2)
                            ->map(fn ($kata) => mb_strtoupper(mb_substr($kata, 0, 1)))
                            ->implode('');
                    @endphp
                    <tr class="baris h-14 text-gray-600" data-nama="{{ mb_strtolower($barber->name) }}">
                        <td class="px-5">{{ $loop->iteration }}</td>
                        <td class="px-5"><span class="flex h-8 w-8 items-center justify-center rounded-xl bg-gray-200 text-xs">{{ $inisial }}</span></td>
                        <td class="px-5 font-medium text-gray-900">{{ $barber->name }}</td>
                        <td class="px-5">{{ $barber->specialization }}</td>
                        <td class="px-5 whitespace-nowrap">{{ $barber->phone }}</td>
                        <td class="px-5 whitespace-nowrap text-center">
                            <button type="button" class="btn-edit bg-gray-100 rounded-sm px-3 py-1 text-xs font-medium text-gray-900 hover:bg-gray-200"
                                data-id="{{ $barber->id }}"
                                data-url="{{ route('admin.barbers.update', $barber) }}"
                                data-name="{{ $barber->name }}"
                                data-specialization="{{ $barber->specialization }}"
                                data-phone="{{ $barber->phone }}"
                                data-email="{{ $barber->email }}">Edit</button>
                            <form method="POST" action="{{ route('admin.barbers.destroy', $barber) }}" class="inline" onsubmit="return confirm('Yakin hapus barber ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-gray-100 rounded-sm px-3 py-1 text-xs font-medium text-gray-900 hover:bg-red-100">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-5 py-10 text-center text-gray-500">Belum ada barber.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Form tambah --}}
    <div class="bg-white rounded shadow-sm p-6">
        <h2 class="font-semibold">Tambah Barber</h2>
        <p class="text-xs text-gray-600">Lengkapi data informasi kapster di bawah ini dengan benar.</p>

        <form method="POST" action="{{ route('admin.barbers.store') }}" class="mt-4">
            @csrf
            <div class="grid gap-4 md:grid-cols-2 text-sm">
                @foreach ($fields as $name => [$label, $type, $contoh])
                    <label class="block">{{ $label }}
                        <input type="{{ $type }}" name="{{ $name }}" value="{{ $editId ? '' : old($name) }}" required placeholder="Contoh: {{ $contoh }}" class="{{ $input }}">
                    </label>
                @endforeach
            </div>
            <div class="mt-5 flex gap-2 text-sm font-medium">
                <button type="submit" class="bg-black text-white rounded-sm px-4 py-2">Simpan Data</button>
                <button type="reset" class="bg-gray-100 rounded-sm px-4 py-2">Batal</button>
            </div>
        </form>
    </div>

    {{-- Popup edit --}}
    <dialog id="modal-edit" class="m-auto w-full max-w-lg rounded p-6 shadow-xl backdrop:bg-black/50">
        <h2 class="font-semibold">Edit Barber</h2>

        @if ($errors->any() && $editId)
            <div class="mt-3 rounded border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form id="form-edit" method="POST" action="{{ $editId ? route('admin.barbers.update', $editId) : '' }}" class="mt-4">
            @csrf
            @method('PUT')
            <input type="hidden" name="edit_id" value="{{ $editId }}">
            <div class="space-y-3 text-sm">
                @foreach ($fields as $name => [$label, $type, $contoh])
                    <label class="block">{{ $label }}
                        <input type="{{ $type }}" name="{{ $name }}" value="{{ $editId ? old($name) : '' }}" required class="{{ $input }}">
                    </label>
                @endforeach
            </div>
            <div class="mt-5 flex justify-end gap-2 text-sm font-medium">
                <button type="button" id="edit-batal" class="bg-gray-100 rounded-sm px-4 py-2">Batal</button>
                <button type="submit" class="bg-black text-white rounded-sm px-4 py-2">Simpan Perubahan</button>
            </div>
        </form>
    </dialog>
</section>

<script>
(() => {
    const modal = document.getElementById('modal-edit');
    const form = document.getElementById('form-edit');

    document.querySelectorAll('.btn-edit').forEach(b => b.addEventListener('click', () => {
        form.setAttribute('action', b.dataset.url);
        form.elements.edit_id.value = b.dataset.id;
        ['name', 'specialization', 'phone', 'email'].forEach(k => form.elements[k].value = b.dataset[k]);
        modal.showModal();
    }));
    document.getElementById('edit-batal').addEventListener('click', () => modal.close());

    document.getElementById('cari').addEventListener('input', e => {
        const kata = e.target.value.trim().toLowerCase();
        document.querySelectorAll('.baris').forEach(b => b.classList.toggle('hidden', !b.dataset.nama.includes(kata)));
    });

    // Kalau validasi edit gagal, popup dibuka lagi
    @if ($errors->any() && $editId)
        modal.showModal();
    @endif
})();
</script>
