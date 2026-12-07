@php
    $infoOrder = [
        'pending'   => ['Menunggu',   'bg-yellow-50 text-yellow-700', 'bg-yellow-500'],
        'done'      => ['Selesai',    'bg-blue-50 text-blue-700',     'bg-blue-500'],
        'cancelled' => ['Dibatalkan', 'bg-red-50 text-red-700',       'bg-red-500'],
    ];

    $logOrder = \App\Models\Order::with(['user', 'items'])
        ->when(request('ord_status'), fn ($q, $v) => $q->where('status', $v))
        ->when(request('ord_tanggal'), fn ($q, $v) => $q->whereDate('created_at', $v))
        ->orderByRaw("case when status = 'pending' then 0 else 1 end")
        ->orderByDesc('created_at')
        ->paginate(10, ['*'], 'order_page')
        ->withQueryString()
        ->fragment('katalog');

    $orderMenunggu = \App\Models\Order::where('status', 'pending')->count();
@endphp

<div id="katalog" class="space-y-6">

    {{-- HEADER --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900">Log Katalog</h1>
            <p class="text-sm text-gray-500 mt-1">Pantau pembelian produk dari halaman Katalog dan selesaikan setelah pelanggan membayar di kasir.</p>
        </div>

        <span class="inline-flex items-center gap-2 bg-yellow-50 border border-yellow-100 text-yellow-700 rounded-xl px-4 py-2 text-xs font-semibold">
            <span class="w-1.5 h-1.5 rounded-full bg-yellow-500"></span>
            {{ $orderMenunggu }} menunggu pembayaran
        </span>
    </div>

    {{-- NOTIFIKASI --}}
    @if (session('pesan_order'))
        <div class="flex items-center gap-3 bg-green-50 border border-green-100 text-green-700 rounded-xl px-4 py-3 text-sm">
            <span class="text-lg">✓</span>
            {{ session('pesan_order') }}
        </div>
    @endif

    @if (session('error_order'))
        <div class="flex items-center gap-3 bg-red-50 border border-red-100 text-red-700 rounded-xl px-4 py-3 text-sm">
            {{ session('error_order') }}
        </div>
    @endif

    {{-- FILTER --}}
    <div class="bg-white border border-gray-200 rounded-2xl p-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="text-sm font-semibold text-gray-900">Daftar Pesanan Produk</h2>
                <p class="text-xs text-gray-500 mt-1">Pesanan yang menunggu ditampilkan paling atas.</p>
            </div>

            <form method="GET" action="{{ route('admin.dashboard') }}#katalog" class="flex flex-wrap items-center gap-2">
                <select name="ord_status" onchange="this.form.submit()"
                        class="text-sm border border-gray-200 bg-gray-50 rounded-lg px-3 py-2 focus:ring-2 focus:ring-gray-300 outline-none">
                    <option value="">Semua Status</option>
                    @foreach ($infoOrder as $kode => $info)
                        <option value="{{ $kode }}" @selected(request('ord_status') === $kode)>{{ $info[0] }}</option>
                    @endforeach
                </select>

                <input type="date" name="ord_tanggal" value="{{ request('ord_tanggal') }}" onchange="this.form.submit()"
                       class="text-sm border border-gray-200 bg-gray-50 rounded-lg px-3 py-2 focus:ring-2 focus:ring-gray-300 outline-none">

                @if (request()->filled('ord_status') || request()->filled('ord_tanggal'))
                    <a href="{{ route('admin.dashboard') }}#katalog" class="text-xs font-medium text-gray-500 hover:text-black px-2 py-2">Reset</a>
                @endif
            </form>
        </div>
    </div>

    {{-- TABEL PESANAN --}}
    <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm whitespace-nowrap">
                <thead>
                    <tr class="bg-gray-50/80 text-left text-xs uppercase tracking-wide text-gray-500">
                        <th class="px-5 py-4 font-semibold">No.</th>
                        <th class="px-5 py-4 font-semibold">ID Pesanan</th>
                        <th class="px-5 py-4 font-semibold">Pelanggan</th>
                        <th class="px-5 py-4 font-semibold">Produk</th>
                        <th class="px-5 py-4 font-semibold">Total</th>
                        <th class="px-5 py-4 font-semibold">Tanggal</th>
                        <th class="px-5 py-4 font-semibold">Status</th>
                        <th class="px-5 py-4 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @forelse ($logOrder as $o)
                        @php
                            [$label, $badge, $dot] = $infoOrder[$o->status] ?? [$o->status, 'bg-gray-100 text-gray-500', 'bg-gray-400'];
                        @endphp

                        <tr class="hover:bg-gray-50/70 transition-colors duration-150">
                            <td class="px-5 py-4 text-gray-400 text-xs">{{ $logOrder->firstItem() + $loop->index }}</td>

                            <td class="px-5 py-4 font-medium text-gray-900">#ORD-{{ str_pad($o->id, 3, '0', STR_PAD_LEFT) }}</td>

                            <td class="px-5 py-4">
                                <span class="font-medium text-gray-900">{{ $o->user->name ?? '-' }}</span>
                                <p class="text-xs text-gray-400 mt-0.5">{{ '@' . ($o->user->username ?? '-') }}</p>
                            </td>

                            <td class="px-5 py-4 whitespace-normal min-w-[160px] max-w-[240px]">
                                @foreach ($o->items as $item)
                                    <p class="text-xs text-gray-700 leading-5">
                                        {{ $item->product_name }}
                                        <span class="text-gray-400">&times;{{ $item->quantity }}</span>
                                    </p>
                                @endforeach
                            </td>

                            <td class="px-5 py-4 font-medium text-gray-800">Rp {{ number_format($o->total, 0, ',', '.') }}</td>

                            <td class="px-5 py-4">
                                <span class="font-medium text-gray-800">{{ $o->created_at?->translatedFormat('d M Y') }}</span>
                                <p class="text-xs text-gray-400 mt-0.5">{{ $o->created_at?->format('H:i') }} WIB</p>
                            </td>

                            <td class="px-5 py-4">
                                <span class="inline-flex items-center gap-1.5 {{ $badge }} rounded-full px-3 py-1 text-xs font-medium">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $dot }}"></span>
                                    {{ $label }}
                                </span>
                            </td>

                            <td class="px-5 py-4">
                                <div class="flex justify-end items-center gap-2">
                                    @if ($o->status === 'pending')
                                        <form method="POST" action="{{ route('admin.orders.update', $o) }}"
                                              onsubmit="return confirm('Tandai pesanan ini sudah dibayar dan selesai?')">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="done">
                                            <button type="submit"
                                                    class="px-3 py-1.5 rounded-lg bg-gray-900 text-xs font-medium text-white hover:bg-gray-700 transition">
                                                Selesai
                                            </button>
                                        </form>

                                        <form method="POST" action="{{ route('admin.orders.update', $o) }}"
                                              onsubmit="return confirm('Yakin ingin membatalkan pesanan ini? Stok akan dikembalikan.')">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="cancelled">
                                            <button type="submit"
                                                    class="px-3 py-1.5 rounded-lg border border-red-100 text-xs font-medium text-red-600 hover:bg-red-50 transition">
                                                Batalkan
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-xs text-gray-400">-</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-5 py-16 text-center">
                                <p class="text-sm font-medium text-gray-700">Belum ada pesanan produk</p>
                                <p class="text-xs text-gray-400 mt-1">Pesanan dari halaman Katalog pelanggan akan muncul di sini.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($logOrder->hasPages())
            <div class="border-t border-gray-100 px-5 py-4">
                {{ $logOrder->links() }}
            </div>
        @endif
    </div>
</div>
