@php
    $statusMap = \App\Http\Controllers\ReservasiPelangganController::STATUS;
@endphp

<section id="tab-riwayat" class="hidden">
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-textPrimary tracking-tight">Riwayat Reservasi Saya</h1>
        <p class="text-sm text-textMuted mt-1">Daftar riwayat pemesanan jadwal cukur Anda.</p>
    </div>

    <hr class="border-gray-200 mb-8" />

    @if (session('error_pelanggan'))
        <div class="mb-6 px-4 py-3 rounded-md bg-red-50 border border-red-200 text-sm text-red-700">{{ session('error_pelanggan') }}</div>
    @endif

    <div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-gray-50 border-b border-gray-200 text-xs uppercase tracking-wider text-textSecondary">
                <tr>
                    <th class="px-5 py-3 font-semibold">No</th>
                    <th class="px-5 py-3 font-semibold">Barber</th>
                    <th class="px-5 py-3 font-semibold">Tanggal</th>
                    <th class="px-5 py-3 font-semibold">Jam</th>
                    <th class="px-5 py-3 font-semibold">Status</th>
                    <th class="px-5 py-3 font-semibold">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($riwayat as $r)
                    @php [$label, $badge] = $statusMap[$r->status] ?? [$r->status, 'bg-gray-200 text-gray-800']; @endphp
                    <tr>
                        <td class="px-5 py-4">{{ $loop->iteration }}</td>
                        <td class="px-5 py-4 font-medium">{{ $r->barber->name ?? '-' }}</td>
                        <td class="px-5 py-4 whitespace-nowrap">{{ \Illuminate\Support\Carbon::parse($r->reservation_date)->locale('id')->translatedFormat('d F Y') }}</td>
                        <td class="px-5 py-4 whitespace-nowrap">{{ substr($r->time_slot, 0, 5) }} WIB</td>
                        <td class="px-5 py-4">
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $badge }}">{{ $label }}</span>
                        </td>
                        <td class="px-5 py-4">
                            @if ($r->status === 'pending')
                                <form method="POST" action="{{ route('reservasi.batal', $r) }}" onsubmit="return confirm('Yakin batalkan reservasi ini?')">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="underline text-textPrimary">Batal</button>
                                </form>
                            @else
                                <a href="{{ route('reservasi.show', $r) }}" class="underline text-textPrimary">Detail</a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-5 py-10 text-center text-textMuted">Belum ada riwayat reservasi.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
