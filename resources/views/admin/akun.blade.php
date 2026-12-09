@php
    $akunErr = $errors->getBag('akun');

    $admins = \App\Models\User::query()
        ->where('role_id', 1)
        ->orderBy('name')
        ->paginate(10, ['*'], 'akun_page')
        ->withQueryString()
        ->fragment('akun');

    $editingAkun = request('edit_akun')
        ? \App\Models\User::where('role_id', 1)->find(request('edit_akun'))
        : null;
@endphp

<div class="flex flex-col justify-between gap-4 md:flex-row md:items-end">
    <div>
        <p class="eyebrow text-mute">Manajemen staf</p>
        <h1 class="display mt-2 text-4xl md:text-5xl">Kelola <span class="text-flame">admin.</span></h1>
    </div>
</div>

@if (session('pesan_akun'))<div class="{{ $ok }}">{{ session('pesan_akun') }}</div>@endif
@if (session('error_akun'))<div class="mt-6 rounded-2xl bg-red-100 px-4 py-3 text-sm font-semibold text-red-700">{{ session('error_akun') }}</div>@endif

<div class="mt-6 {{ $wrap }}">
    <table class="w-full whitespace-nowrap text-left text-sm">
        <thead class="border-b border-ink/10 text-xs uppercase tracking-wider text-mute">
            <tr>@foreach (['No', 'Nama', 'Username', 'Email', 'Aksi'] as $h)<th class="{{ $th }}">{{ $h }}</th>@endforeach</tr>
        </thead>
        <tbody class="divide-y divide-ink/10">
            @foreach ($admins as $a)
                <tr class="hover:bg-paper/40">
                    <td class="px-5 py-4 text-mute">{{ $admins->firstItem() + $loop->index }}</td>
                    <td class="px-5 py-4 font-bold">{{ $a->name }}</td>
                    <td class="px-5 py-4">{{ $a->username }}</td>
                    <td class="px-5 py-4 text-mute">{{ $a->email }}</td>
                    <td class="px-5 py-4">
                        <div class="flex items-center gap-2">
                            <a href="{{ route('admin.dashboard', array_merge(request()->only('akun_page'), ['edit_akun' => $a->id])) }}#akun" class="{{ $btn }}">Edit</a>
                            @if ($a->id === auth()->id())
                                <span class="rounded-full bg-paper px-3 py-1.5 text-xs font-bold text-mute">Akun Anda</span>
                            @else
                                <form method="POST" action="{{ route('admin.admins.destroy', $a) }}" onsubmit="return confirm('Yakin ingin menghapus akun admin ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="{{ $btnRed }}">Hapus</button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    @if ($admins->hasPages())<div class="border-t border-ink/10 px-5 py-4">{{ $admins->links() }}</div>@endif
</div>

<div class="mt-6 rounded-3xl bg-snow p-6 md:p-8">
    <h2 class="display text-2xl">{{ $editingAkun ? 'Edit' : 'Tambah' }} <span class="text-flame">admin.</span></h2>
    <p class="mt-1 text-sm text-mute">
        {{ $editingAkun ? 'Perbarui data akun. Kosongkan password jika tidak ingin menggantinya.' : 'Akun baru langsung bisa login lewat halaman masuk.' }}
    </p>

    @if ($akunErr->any())
        <div class="mt-4 rounded-2xl bg-red-100 px-4 py-3 text-sm text-red-700">
            @foreach ($akunErr->all() as $e)<p>{{ $e }}</p>@endforeach
        </div>
    @endif

    <form method="POST" action="{{ $editingAkun ? route('admin.admins.update', $editingAkun) : route('admin.admins.store') }}" autocomplete="off" class="mt-6">
        @csrf
        @if ($editingAkun) @method('PUT') @endif

        <div class="grid gap-4 sm:grid-cols-2">
            <label class="flex flex-col gap-2 sm:col-span-2"><span class="eyebrow">Nama lengkap</span>
                <input type="text" name="name" required value="{{ old('name', $editingAkun->name ?? '') }}" class="field">
            </label>
            <label class="flex flex-col gap-2"><span class="eyebrow">Username</span>
                <input type="text" name="username" required minlength="4" value="{{ old('username', $editingAkun->username ?? '') }}" class="field">
            </label>
            <label class="flex flex-col gap-2"><span class="eyebrow">Email</span>
                <input type="email" name="email" required value="{{ old('email', $editingAkun->email ?? '') }}" class="field">
            </label>
            <label class="flex flex-col gap-2"><span class="eyebrow">{{ $editingAkun ? 'Password baru (opsional)' : 'Password' }}</span>
                <input type="password" name="password" @required(! $editingAkun) minlength="8" autocomplete="new-password" class="field">
            </label>
            <label class="flex flex-col gap-2"><span class="eyebrow">Konfirmasi password</span>
                <input type="password" name="password_confirmation" @required(! $editingAkun) minlength="8" autocomplete="new-password" class="field">
            </label>
        </div>

        <div class="mt-6 flex flex-wrap items-center gap-3">
            <button type="submit" class="rounded-full bg-ink px-6 py-2.5 text-sm font-bold uppercase text-snow transition-colors hover:bg-flame">
                {{ $editingAkun ? 'Simpan perubahan' : 'Tambah admin' }}
            </button>
            @if ($editingAkun)
                <a href="{{ route('admin.dashboard', request()->only('akun_page')) }}#akun" class="rounded-full border border-ink/20 px-5 py-2.5 text-sm font-bold uppercase hover:border-ink">Batal edit</a>
            @else
                <button type="reset" class="rounded-full border border-ink/20 px-5 py-2.5 text-sm font-bold uppercase hover:border-ink">Bersihkan</button>
            @endif
        </div>
    </form>
</div>
