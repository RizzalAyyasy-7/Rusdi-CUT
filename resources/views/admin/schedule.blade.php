
@php
    $jadwalErr = $errors->getBag('jadwal');

    $schedules = \App\Models\BarberSchedule::with('barber')
        ->when(request('filter_barber'), fn ($q, $v) => $q->where('barber_id', $v))
        ->when(request('filter_tanggal'), fn ($q, $v) => $q->whereDate('schedule_date', $v))
        ->orderBy('schedule_date')
        ->orderBy('start_time')
        ->paginate(10, ['*'], 'jadwal_page')
        ->withQueryString()
        ->fragment('jadwal');

    $editing = request('edit_jadwal')
        ? \App\Models\BarberSchedule::find(request('edit_jadwal'))
        : null;
@endphp

<div id="jadwal" class="space-y-6">

    {{-- HEADER --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900">
                Jadwal Kerja Barber
            </h1>
            <p class="text-sm text-gray-500 mt-1">
                Kelola jam kerja, ketersediaan, dan kuota setiap barber.
            </p>
        </div>

    </div>

    {{-- NOTIFIKASI --}}
    @if (session('pesan_jadwal'))
        <div class="flex items-center gap-3 bg-green-50 border border-green-100 text-green-700 rounded-xl px-4 py-3 text-sm">
            <span class="text-lg">✓</span>
            {{ session('pesan_jadwal') }}
        </div>
    @endif

    {{-- FILTER --}}
    <div class="bg-white border border-gray-200 rounded-2xl p-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="text-sm font-semibold text-gray-900">Daftar Jadwal</h2>
                <p class="text-xs text-gray-500 mt-1">
                    Cari jadwal berdasarkan barber atau tanggal kerja.
                </p>
            </div>

            <form method="GET" action="{{ route('admin.dashboard') }}#jadwal"
                  class="flex flex-wrap items-center gap-2">

                <select name="filter_barber"
                        onchange="this.form.submit()"
                        class="text-sm border border-gray-200 bg-gray-50 rounded-lg px-3 py-2 focus:ring-2 focus:ring-gray-300 outline-none">
                    <option value="">Semua Barber</option>
                    @foreach ($barbers as $b)
                        <option value="{{ $b->id }}" @selected(request('filter_barber') == $b->id)>
                            {{ $b->name }}
                        </option>
                    @endforeach
                </select>

                <input type="date"
                       name="filter_tanggal"
                       value="{{ request('filter_tanggal') }}"
                       onchange="this.form.submit()"
                       class="text-sm border border-gray-200 bg-gray-50 rounded-lg px-3 py-2 focus:ring-2 focus:ring-gray-300 outline-none">

                @if (request()->filled('filter_barber') || request()->filled('filter_tanggal'))
                    <a href="{{ route('admin.dashboard') }}#jadwal"
                       class="text-xs font-medium text-gray-500 hover:text-black px-2 py-2">
                        Reset
                    </a>
                @endif
            </form>
        </div>
    </div>

    {{-- TABEL JADWAL --}}
    <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden">

        <div class="overflow-x-auto">
            <table class="w-full text-sm whitespace-nowrap">
                <thead>
                    <tr class="bg-gray-50/80 text-left text-xs uppercase tracking-wide text-gray-500">
                        <th class="px-5 py-4 font-semibold">No.</th>
                        <th class="px-5 py-4 font-semibold">Barber</th>
                        <th class="px-5 py-4 font-semibold">Tanggal</th>
                        <th class="px-5 py-4 font-semibold">Jam Kerja</th>
                        <th class="px-5 py-4 font-semibold text-center">Kuota</th>
                        <th class="px-5 py-4 font-semibold">Status</th>
                        <th class="px-5 py-4 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @forelse ($schedules as $s)
                        <tr class="hover:bg-gray-50/70 transition-colors duration-150">

                            <td class="px-5 py-4 text-gray-400 text-xs">
                                {{ $schedules->firstItem() + $loop->index }}
                            </td>

                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-full bg-gray-100 flex items-center justify-center text-gray-600 font-semibold text-xs">
                                        {{ strtoupper(substr($s->barber->name ?? '-', 0, 1)) }}
                                    </div>
                                    <span class="font-medium text-gray-900">
                                        {{ $s->barber->name ?? '-' }}
                                    </span>
                                </div>
                            </td>

                            <td class="px-5 py-4">
                                <span class="font-medium text-gray-800">
                                    {{ $s->schedule_date->translatedFormat('d M Y') }}
                                </span>
                                <p class="text-xs text-gray-400 mt-0.5">
                                    {{ $s->schedule_date->translatedFormat('l') }}
                                </p>
                            </td>

                            <td class="px-5 py-4">
                                <div class="flex items-center gap-2 text-gray-700">
                                    <span>{{ \Carbon\Carbon::parse($s->start_time)->format('H:i') }}</span>
                                    <span class="text-gray-300">—</span>
                                    <span>{{ \Carbon\Carbon::parse($s->end_time)->format('H:i') }}</span>
                                    <span class="text-xs text-gray-400">WIB</span>
                                </div>
                            </td>

                            <td class="px-5 py-4 text-center">
                                <span class="inline-flex items-center bg-gray-100 rounded-lg px-2.5 py-1 text-xs font-semibold text-gray-700">
                                    {{ $s->slot_quota }} Slot
                                </span>
                            </td>

                            <td class="px-5 py-4">
                                @if ($s->is_active)
                                    <span class="inline-flex items-center gap-1.5 bg-green-50 text-green-700 rounded-full px-3 py-1 text-xs font-medium">
                                        <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span>
                                        Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 bg-gray-100 text-gray-500 rounded-full px-3 py-1 text-xs font-medium">
                                        <span class="w-1.5 h-1.5 rounded-full bg-gray-400"></span>
                                        Nonaktif
                                    </span>
                                @endif
                            </td>

                            <td class="px-5 py-4">
                                <div class="flex justify-end items-center gap-2">
                                    <a href="{{ route('admin.dashboard', array_merge(request()->only('filter_barber', 'filter_tanggal'), ['edit_jadwal' => $s->id])) }}#jadwal"
                                       class="px-3 py-1.5 rounded-lg border border-gray-200 text-xs font-medium text-gray-600 hover:bg-gray-100 hover:text-gray-900 transition">
                                        Edit
                                    </a>

                                    <form method="POST"
                                          action="{{ route('admin.schedules.destroy', $s) }}"
                                          onsubmit="return confirm('Yakin ingin menghapus jadwal ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="px-3 py-1.5 rounded-lg border border-red-100 text-xs font-medium text-red-600 hover:bg-red-50 transition">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-16 text-center">
                                <p class="text-sm font-medium text-gray-700">
                                    Belum ada jadwal kerja
                                </p>
                                <p class="text-xs text-gray-400 mt-1">
                                    Tambahkan jadwal barber melalui formulir di bawah.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($schedules->hasPages())
            <div class="border-t border-gray-100 px-5 py-4">
                {{ $schedules->links() }}
            </div>
        @endif
    </div>

    {{-- FORM TAMBAH / EDIT --}}
    <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden">

        <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
            <div>
                <h2 class="text-base font-bold text-gray-900">
                    {{ $editing ? 'Edit Jadwal Kerja' : 'Tambah Jadwal Baru' }}
                </h2>
                <p class="text-xs text-gray-500 mt-1">
                    {{ $editing ? 'Perbarui informasi jadwal barber.' : 'Isi informasi untuk membuat jadwal kerja baru.' }}
                </p>
            </div>

            <div class="w-10 h-10 rounded-xl bg-gray-100 flex items-center justify-center text-lg">
                {{ $editing ? '✏️' : '＋' }}
            </div>
        </div>

        <div class="p-5">

            @if ($jadwalErr->any())
                <div class="mb-5 bg-red-50 border border-red-100 rounded-xl p-4 text-sm text-red-700">
                    <p class="font-semibold mb-1">Ada informasi yang perlu diperbaiki:</p>
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach ($jadwalErr->all() as $e)
                            <li>{{ $e }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST"
                  action="{{ $editing ? route('admin.schedules.update', $editing) : route('admin.schedules.store') }}">

                @csrf
                @if ($editing)
                    @method('PUT')
                @endif

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-5 gap-y-4">

                    <label class="block">
                        <span class="text-xs font-semibold text-gray-700">Pilih Barber</span>
                        <select name="barber_id" required
                                class="mt-2 w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm bg-gray-50 focus:bg-white focus:border-gray-400 focus:ring-2 focus:ring-gray-100 outline-none transition">
                            <option value="">Pilih barber</option>
                            @foreach ($barbers as $b)
                                <option value="{{ $b->id }}" @selected(old('barber_id', $editing->barber_id ?? '') == $b->id)>
                                    {{ $b->name }}
                                </option>
                            @endforeach
                        </select>
                    </label>

                    <label class="block">
                        <span class="text-xs font-semibold text-gray-700">Tanggal Kerja</span>
                        <input type="date" name="schedule_date" required
                               value="{{ old('schedule_date', optional($editing)->schedule_date?->format('Y-m-d')) }}"
                               class="mt-2 w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm bg-gray-50 focus:bg-white focus:border-gray-400 focus:ring-2 focus:ring-gray-100 outline-none transition">
                    </label>

                    <label class="block">
                        <span class="text-xs font-semibold text-gray-700">Jam Mulai</span>
                        <input type="time" name="start_time" required
                               value="{{ old('start_time', $editing ? \Carbon\Carbon::parse($editing->start_time)->format('H:i') : '09:00') }}"
                               class="mt-2 w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm bg-gray-50 focus:bg-white focus:border-gray-400 focus:ring-2 focus:ring-gray-100 outline-none transition">
                    </label>

                    <label class="block">
                        <span class="text-xs font-semibold text-gray-700">Jam Selesai</span>
                        <input type="time" name="end_time" required
                               value="{{ old('end_time', $editing ? \Carbon\Carbon::parse($editing->end_time)->format('H:i') : '17:00') }}"
                               class="mt-2 w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm bg-gray-50 focus:bg-white focus:border-gray-400 focus:ring-2 focus:ring-gray-100 outline-none transition">
                    </label>

                    <div class="block">
                        <span class="text-xs font-semibold text-gray-700">Kuota Slot</span>
                            <p id="slot-preview" class="mt-2 w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm bg-gray-100 text-gray-600">-</p>
                        <span class="text-[11px] text-gray-400 mt-1 block">Dihitung otomatis: 1 slot = 1 jam.</span>
                    </div>


                    <label class="flex items-center gap-3 border border-gray-200 rounded-xl px-4 h-[42px] mt-8 cursor-pointer hover:bg-gray-50 transition">
                        <input type="checkbox" name="is_active" value="1"
                            @checked(old('is_active', $editing ? $editing->is_active : true))
                            class="w-4 h-4 rounded border-gray-300 text-black focus:ring-gray-400">

                        <span class="text-xs font-semibold text-gray-800">
                            Jadwal Aktif
                        </span>
                    </label>

                </div>

                <div class="flex flex-wrap items-center gap-2 mt-6 pt-5 border-t border-gray-100">
                    <button type="submit"
                            class="bg-gray-900 text-white text-xs font-semibold px-5 py-2.5 rounded-xl hover:bg-gray-700 transition">
                        {{ $editing ? 'Simpan Perubahan' : 'Tambah Jadwal' }}
                    </button>

                    @if ($editing)
                        <a href="{{ route('admin.dashboard') }}#jadwal"
                           class="border border-gray-200 text-gray-600 text-xs font-medium px-5 py-2.5 rounded-xl hover:bg-gray-50 transition">
                            Batal Edit
                        </a>
                    @else
                        <button type="reset"
                                class="border border-gray-200 text-gray-600 text-xs font-medium px-5 py-2.5 rounded-xl hover:bg-gray-50 transition">
                            Bersihkan Form
                        </button>
                    @endif
                </div>

            </form>
        </div>
    </div>
    <script>
    (function () {
        const start = document.getElementById('jadwal-start');
        const end = document.getElementById('jadwal-end');
        const out = document.getElementById('slot-preview');
        if (!start || !end || !out) return;

        const toMin = v => { const [h, m] = v.split(':').map(Number); return h * 60 + m; };

        function render() {
            if (!start.value || !end.value) { out.textContent = '-'; return; }
            const n = Math.floor((toMin(end.value) - toMin(start.value)) / 60);
            out.textContent = n >= 1 ? n + ' slot' : 'Durasi minimal 1 jam.';
        }

        start.addEventListener('input', render);
        end.addEventListener('input', render);
        render();
     })();
    </script>
</div>
