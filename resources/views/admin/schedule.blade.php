     @php
    $jadwalErr = $errors->getBag('jadwal');
    $hariJ = collect(range(0, 6))->map(fn ($i) => $now->copy()->addDays($i));
    $semua = \App\Models\BarberSchedule::whereBetween('schedule_date', [$hariJ->first()->toDateString(), $hariJ->last()->toDateString()])->get()
        ->keyBy(fn ($s) => $s->barber_id . '|' . $s->schedule_date->toDateString());
    $ada = $jadwalErr->any();
    $editJ = old('jadwal_id');
@endphp

<div class="flex flex-col justify-between gap-4 md:flex-row md:items-end">
    <div>
        <p class="eyebrow text-mute">7 hari ke depan</p>
        <h1 class="display mt-2 text-4xl md:text-5xl">Jadwal <span class="text-flame">barber.</span></h1>
    </div>
    <x-pill type="button" variant="flame" icon="plus" id="btn-tambah-jadwal">Tambah jadwal</x-pill>
</div>
@if (session('pesan_jadwal'))<div class="{{ $ok }}">{{ session('pesan_jadwal') }}</div>@endif

<p class="mt-6 flex items-center gap-2 text-sm text-mute">
    <i data-lucide="mouse-pointer-click" class="h-4 w-4"></i> Klik sel untuk mengubah atau menambah jadwal.
</p>

<div class="mt-3 {{ $wrap }} p-2">
    <table class="w-full min-w-[56rem] text-sm">
        <thead>
            <tr>
                <th class="eyebrow p-3 text-left">Barber</th>
                @foreach ($hariJ as $d)
                    <th class="eyebrow p-3 text-center">{{ $d->locale('id')->translatedFormat('D d/m') }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @forelse ($barbers as $b)
                @php $onShift = $b->isOnShiftOn($now->toDateString()); @endphp
                <tr class="border-t border-ink/10">
                    <td class="p-3 font-bold">
                        <div class="flex items-center justify-between gap-3">
                            <span>{{ $b->name }}</span>
                            <form method="POST" action="{{ route('admin.barbers.toggle-shift', $b) }}" class="inline-flex items-center gap-1.5">
                                @csrf @method('PATCH')
                                <input type="hidden" name="from" value="jadwal">
                                <button type="submit"
                                        role="switch"
                                        aria-checked="{{ $onShift ? 'true' : 'false' }}"
                                        title="Toggle shift hari ini untuk {{ $b->name }}"
                                        class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-[10px] font-bold uppercase tracking-wide transition-colors {{ $onShift ? 'bg-flame text-snow' : 'bg-ink/10 text-mute hover:bg-ink/20' }}">
                                    <span class="h-2 w-2 rounded-full {{ $onShift ? 'bg-snow' : 'bg-mute' }}"></span>
                                    {{ $onShift ? 'ON' : 'OFF' }}
                                </button>
                            </form>
                        </div>
                    </td>
                    @foreach ($hariJ as $d)
                        @php $s = $semua[$b->id . '|' . $d->toDateString()] ?? null; @endphp
                        <td class="p-1.5">
                            @if ($s)
                                <button type="button" class="btn-jadwal w-full rounded-xl px-2 py-3 text-center transition-colors {{ $s->is_active ? 'bg-ink text-snow hover:bg-flame' : 'bg-flame/10 text-flame hover:bg-flame hover:text-snow' }}"
                                    data-id="{{ $s->id }}" data-url="{{ route('admin.schedules.update', $s) }}" data-hapus="{{ route('admin.schedules.destroy', $s) }}" data-barber="{{ $b->id }}" data-date="{{ $d->toDateString() }}"
                                    data-start="{{ \Carbon\Carbon::parse($s->start_time)->format('H:i') }}" data-end="{{ \Carbon\Carbon::parse($s->end_time)->format('H:i') }}" data-active="{{ $s->is_active ? 1 : 0 }}">
                                    <span class="block text-xs font-black uppercase">{{ $s->is_active ? $s->slot_quota . ' slot' : 'Nonaktif' }}</span>
                                    <span class="mt-0.5 block text-xs opacity-80">{{ \Carbon\Carbon::parse($s->start_time)->format('H:i') }}–{{ \Carbon\Carbon::parse($s->end_time)->format('H:i') }}</span>
                                </button>
                            @else
                                <button type="button" class="btn-jadwal w-full rounded-xl border-2 border-dashed border-ink/15 py-3 text-mute hover:border-flame hover:text-flame" data-barber="{{ $b->id }}" data-date="{{ $d->toDateString() }}" aria-label="Tambah jadwal {{ $b->name }}">
                                    <i data-lucide="plus" class="mx-auto h-4 w-4"></i>
                                </button>
                            @endif
                        </td>
                    @endforeach
                </tr>
            @empty
                <tr><td colspan="8" class="p-8 text-center text-mute">Belum ada barber.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4 flex flex-wrap gap-4 text-sm">
    <span class="inline-flex items-center gap-2"><span class="h-3 w-3 rounded bg-ink"></span>Aktif</span>
    <span class="inline-flex items-center gap-2"><span class="h-3 w-3 rounded bg-flame/20"></span>Nonaktif</span>
    <span class="inline-flex items-center gap-2"><span class="h-3 w-3 rounded border-2 border-dashed border-ink/20"></span>Belum diatur</span>
</div>

<dialog id="modal-jadwal" class="m-auto w-full max-w-lg rounded-3xl bg-paper p-6 shadow-2xl backdrop:bg-ink/60">
    <h2 id="j-judul" class="display text-3xl">Tambah <span class="text-flame">jadwal.</span></h2>
    @if ($ada)<div class="mt-4 rounded-2xl bg-red-100 px-4 py-3 text-sm text-red-700">@foreach ($jadwalErr->all() as $e)<p>{{ $e }}</p>@endforeach</div>@endif
    <form id="form-jadwal" method="POST" action="{{ $editJ ? route('admin.schedules.update', $editJ) : route('admin.schedules.store') }}" class="mt-5 flex flex-col gap-4">
        @csrf
        <input type="hidden" name="_method" value="PUT" id="j-method" @disabled(! $editJ)><input type="hidden" name="jadwal_id" id="j-id" value="{{ $editJ }}">
        <label class="flex flex-col gap-2"><span class="eyebrow">Barber</span><select class="field" name="barber_id" required>@foreach ($barbers as $b)<option value="{{ $b->id }}" @selected(old('barber_id') == $b->id)>{{ $b->name }}</option>@endforeach</select></label>
        <div class="flex flex-col gap-2"><span class="eyebrow">Tanggal kerja</span><x-date-picker name="schedule_date" :value="old('schedule_date', '')" :required="true" /></div>
        <div class="grid grid-cols-2 gap-4">
            <label class="flex flex-col gap-2"><span class="eyebrow">Jam mulai</span><input class="field" type="time" name="start_time" value="{{ old('start_time', '09:00') }}" required></label>
            <label class="flex flex-col gap-2"><span class="eyebrow">Jam selesai</span><input class="field" type="time" name="end_time" value="{{ old('end_time', '17:00') }}" required></label>
        </div>
        <p id="j-slot" class="text-xs text-mute">Kuota dihitung otomatis: 1 slot = 1 jam.</p>
        <label class="flex items-center gap-3 text-sm font-bold"><input type="checkbox" name="is_active" value="1" class="h-4 w-4 accent-flame" @checked(old('is_active', true))> Jadwal aktif</label>
        <div class="mt-2 flex items-center justify-between gap-2">
            <button type="submit" form="form-hapus-jadwal" id="j-hapus" class="hidden {{ $btnRed }}" onclick="return confirm('Yakin hapus jadwal ini?')">Hapus</button>
            <span class="ml-auto flex gap-2">
                <button type="button" id="j-batal" class="rounded-full border border-ink/20 px-5 py-2.5 text-sm font-bold uppercase hover:border-ink">Batal</button>
                <button type="submit" class="rounded-full bg-ink px-6 py-2.5 text-sm font-bold uppercase text-snow hover:bg-flame">Simpan</button>
            </span>
        </div>
    </form>
    <form id="form-hapus-jadwal" method="POST">@csrf @method('DELETE')</form>
</dialog>

@push('scripts')
<script>
(() => {
    const m = document.getElementById('modal-jadwal'), f = document.getElementById('form-jadwal'), h = document.getElementById('form-hapus-jadwal'), el = f.elements, $ = id => document.getElementById(id);
    const slot = () => { if (!el.start_time.value || !el.end_time.value) return; const t = v => v.split(':').reduce((a, c) => a * 60 + +c); const n = Math.floor((t(el.end_time.value) - t(el.start_time.value)) / 60); $('j-slot').textContent = n >= 1 ? 'Kuota: ' + n + ' slot (1 slot = 1 jam)' : 'Durasi minimal 1 jam.'; };
    function buka(d) {
        const e = !!(d && d.url);
        f.action = e ? d.url : @json(route('admin.schedules.store')); $('j-method').disabled = !e; $('j-id').value = e ? d.id : ''; h.action = e ? d.hapus : ''; $('j-hapus').classList.toggle('hidden', !e);
        $('j-judul').innerHTML = (e ? 'Edit' : 'Tambah') + ' <span class="text-flame">jadwal.</span>';
        if (d) { el.barber_id.value = d.barber; el.schedule_date.value = d.date; el.schedule_date.dispatchEvent(new Event('sync-date', { bubbles: true })); el.start_time.value = d.start || '09:00'; el.end_time.value = d.end || '17:00'; el.is_active.checked = e ? d.active === '1' : true; }
        else { el.schedule_date.value = ''; el.schedule_date.dispatchEvent(new Event('sync-date', { bubbles: true })); }
        slot(); m.showModal();
    }
    $('btn-tambah-jadwal').addEventListener('click', () => buka(null));
    document.querySelectorAll('.btn-jadwal').forEach(b => b.addEventListener('click', () => buka(b.dataset)));
    $('j-batal').addEventListener('click', () => m.close());
    el.start_time.addEventListener('input', slot); el.end_time.addEventListener('input', slot);
    @if ($ada) m.showModal(); @endif
})();
</script>    
@endpush
