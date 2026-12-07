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

    $inputClass = 'mt-2 w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm bg-gray-50 focus:bg-white focus:border-gray-400 focus:ring-2 focus:ring-gray-100 outline-none transition';
@endphp

<div id="akun" class="space-y-6">

    <div>
        <h1 class="text-2xl font-bold tracking-tight text-gray-900">Kelola Admin</h1>
        <p class="text-sm text-gray-500 mt-1">Tambahkan atau hapus akun yang dapat masuk ke dashboard admin.</p>
    </div>

    @if (session('pesan_akun'))
        <div class="flex items-center gap-3 bg-green-50 border border-green-100 text-green-700 rounded-xl px-4 py-3 text-sm">
            <span class="text-lg">✓</span>
            {{ session('pesan_akun') }}
        </div>
    @endif

    @if (session('error_akun'))
        <div class="bg-red-50 border border-red-100 text-red-700 rounded-xl px-4 py-3 text-sm">
            {{ session('error_akun') }}
        </div>
    @endif

    {{-- TABEL ADMIN --}}
    <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm whitespace-nowrap">
                <thead>
                    <tr class="bg-gray-50/80 text-left text-xs uppercase tracking-wide text-gray-500">
                        <th class="px-5 py-4 font-semibold">No.</th>
                        <th class="px-5 py-4 font-semibold">Nama</th>
                        <th class="px-5 py-4 font-semibold">Username</th>
                        <th class="px-5 py-4 font-semibold">Email</th>
                        <th class="px-5 py-4 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @foreach ($admins as $a)
                        <tr class="hover:bg-gray-50/70 transition-colors duration-150">
                            <td class="px-5 py-4 text-gray-400 text-xs">{{ $admins->firstItem() + $loop->index }}</td>
                            <td class="px-5 py-4 font-medium text-gray-900">{{ $a->name }}</td>
                            <td class="px-5 py-4 text-gray-700">{{ $a->username }}</td>
                            <td class="px-5 py-4 text-gray-700">{{ $a->email }}</td>
                            <td class="px-5 py-4">
                                <div class="flex justify-end items-center gap-2">
                                    <a href="{{ route('admin.dashboard', array_merge(request()->only('akun_page'), ['edit_akun' => $a->id])) }}#akun"
                                       class="px-3 py-1.5 rounded-lg border border-gray-200 text-xs font-medium text-gray-600 hover:bg-gray-100 hover:text-gray-900 transition">
                                        Edit
                                    </a>

                                    @if ($a->id === auth()->id())
                                        <span class="inline-flex items-center bg-gray-100 rounded-lg px-2.5 py-1 text-xs font-semibold text-gray-600">Akun Anda</span>
                                    @else
                                        <form method="POST" action="{{ route('admin.admins.destroy', $a) }}"
                                              onsubmit="return confirm('Yakin ingin menghapus akun admin ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="px-3 py-1.5 rounded-lg border border-red-100 text-xs font-medium text-red-600 hover:bg-red-50 transition">
                                                Hapus
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if ($admins->hasPages())
            <div class="border-t border-gray-100 px-5 py-4">
                {{ $admins->links() }}
            </div>
        @endif
    </div>

    {{-- FORM TAMBAH ADMIN --}}
    <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
            <div>
                <h2 class="text-base font-bold text-gray-900">{{ $editingAkun ? 'Edit Admin' : 'Tambah Admin Baru' }}</h2>
                <p class="text-xs text-gray-500 mt-1">
                    {{ $editingAkun ? 'Perbarui data akun. Kosongkan password jika tidak ingin menggantinya.' : 'Akun baru langsung bisa login lewat halaman login admin.' }}
                </p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-gray-100 flex items-center justify-center text-lg">{{ $editingAkun ? '✏️' : '＋' }}</div>
        </div>

        <div class="p-5">
            @if ($akunErr->any())
                <div class="mb-5 bg-red-50 border border-red-100 rounded-xl p-4 text-sm text-red-700">
                    <p class="font-semibold mb-1">Ada informasi yang perlu diperbaiki:</p>
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach ($akunErr->all() as $e)
                            <li>{{ $e }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST"
                  action="{{ $editingAkun ? route('admin.admins.update', $editingAkun) : route('admin.admins.store') }}"
                  autocomplete="off">
                @csrf
                @if ($editingAkun)
                    @method('PUT')
                @endif

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-5 gap-y-4">
                    <label class="block sm:col-span-2">
                        <span class="text-xs font-semibold text-gray-700">Nama Lengkap</span>
                        <input type="text" name="name" required value="{{ old('name', $editingAkun->name ?? '') }}" class="{{ $inputClass }}">
                    </label>

                    <label class="block">
                        <span class="text-xs font-semibold text-gray-700">Username</span>
                        <input type="text" name="username" required minlength="4" value="{{ old('username', $editingAkun->username ?? '') }}" class="{{ $inputClass }}">
                    </label>

                    <label class="block">
                        <span class="text-xs font-semibold text-gray-700">Email</span>
                        <input type="email" name="email" required value="{{ old('email', $editingAkun->email ?? '') }}" class="{{ $inputClass }}">
                    </label>

                    <label class="block">
                        <span class="text-xs font-semibold text-gray-700">{{ $editingAkun ? 'Password Baru (opsional)' : 'Password' }}</span>
                        <input type="password" name="password" @required(! $editingAkun) minlength="8" autocomplete="new-password" class="{{ $inputClass }}">
                    </label>

                    <label class="block">
                        <span class="text-xs font-semibold text-gray-700">Konfirmasi Password Baru</span>
                        <input type="password" name="password_confirmation" @required(! $editingAkun) minlength="8" autocomplete="new-password" class="{{ $inputClass }}">
                    </label>
                </div>

                <div class="flex flex-wrap items-center gap-2 mt-6 pt-5 border-t border-gray-100">
                    <button type="submit"
                            class="bg-gray-900 text-white text-xs font-semibold px-5 py-2.5 rounded-xl hover:bg-gray-700 transition">
                        {{ $editingAkun ? 'Simpan Perubahan' : 'Tambah Admin' }}
                    </button>

                    @if ($editingAkun)
                        <a href="{{ route('admin.dashboard', request()->only('akun_page')) }}#akun"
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
</div>
