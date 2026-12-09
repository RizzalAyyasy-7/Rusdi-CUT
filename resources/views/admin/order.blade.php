@php
    $infoOrder = [
        'pending'   => ['Menunggu',   'border border-flame text-flame'],
        'done'      => ['Selesai',    'bg-flame text-snow'],
        'cancelled' => ['Dibatalkan', 'bg-ink/10 text-mute line-through'],
    ];

    $logOrder = \App\Models\Order::with(['user', 'items'])
        ->when(request('ord_status'), fn ($q, $v) => $q->where('status', $v))
        ->when(request('ord_tanggal'), fn ($q, $v) => $q->whereDate('created_at', $v))
        ->orderByRaw("case when status = 'pending' then 0 else 1 end")
        ->orderByDesc('created_at')
        ->paginate(10, ['*'], 'order_page')
        ->withQueryString()
        ->fragment('katalog');

    $orderCounts = \App\Models\Order::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');
    $orderTotalSemua = $orderCounts->sum();
    $orderMenunggu = $orderCounts['pending'] ?? 0;
@endphp

<div class="flex flex-col justify-between gap-4 md:flex-row md:items-end">
    <div>
        <p class="eyebrow text-mute">Pembelian tanpa reservasi</p>
        <h1 class="display mt-2 text-4xl md:text-5xl">Log <span class="text-flame">katalog.</span></h1>
    </div>
    <span class="inline-flex items-center gap-2 self-start rounded-full bg-flame px-4 py-2 text-xs font-bold uppercase text-snow md:self-auto">
        {{ $orderMenunggu }} menunggu pembayaran
    </span>
</div>

@if (session('pesan_order'))<div class="{{ $ok }}">{{ session('pesan_order') }}</div>@endif
@if (session('error_order'))<div class="mt-6 rounded-2xl bg-red-100 px-4 py-3 text-sm font-semibold text-red-700">{{ session('error_order') }}</div>@endif

<div class="mt-6 flex flex-wrap items-center gap-3">
    <form method="GET" action="{{ route('admin.dashboard') }}#katalog" class="flex items-center gap-2">
        @if (request('ord_status'))<input type="hidden" name="ord_status" value="{{ request('ord_status') }}">@endif
        <x-date-picker name="ord_tanggal" :value="request('ord_tanggal', '')" :auto-submit="true" :rounded-full="true" />
        @if (request()->filled('ord_status') || request()->filled('ord_tanggal'))
            <a href="{{ route('admin.dashboard') }}#katalog" class="text-xs font-bold text-mute hover:text-ink">Reset</a>
        @endif
    </form>

    <div class="flex flex-wrap items-center gap-2">
        <a href="{{ route('admin.dashboard', array_filter(['ord_tanggal' => request('ord_tanggal')])) }}#katalog"
           class="shrink-0 rounded-full px-4 py-2 text-xs font-bold uppercase transition-colors {{ request('ord_status', '') === '' ? 'bg-ink text-snow' : 'bg-snow hover:bg-ink/5' }}">
            Semua <span class="opacity-60">{{ $orderTotalSemua }}</span>
        </a>
        @foreach ($infoOrder as $kode => $info)
            <a href="{{ route('admin.dashboard', array_filter(['ord_status' => $kode, 'ord_tanggal' => request('ord_tanggal')])) }}#katalog"
               class="shrink-0 rounded-full px-4 py-2 text-xs font-bold uppercase transition-colors {{ request('ord_status') === $kode ? 'bg-ink text-snow' : 'bg-snow hover:bg-ink/5' }}">
                {{ $info[0] }} <span class="opacity-60">{{ $orderCounts[$kode] ?? 0 }}</span>
            </a>
        @endforeach
    </div>
</div>

<div class="mt-4 {{ $wrap }}">
    <table class="w-full whitespace-nowrap text-left text-sm">
        <thead class="border-b border-ink/10 text-xs uppercase tracking-wider text-mute">
            <tr>
                @foreach (['ID Pesanan', 'Pelanggan', 'Produk', 'Total', 'Tanggal', 'Status', 'Aksi'] as $h)
                    <th class="{{ $th }}">{{ $h }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody class="divide-y divide-ink/10">
            @forelse ($logOrder as $o)
                @php
                    [$label, $badge] = $infoOrder[$o->status] ?? [$o->status, 'bg-ink/10 text-mute'];
                @endphp
                <tr class="hover:bg-paper/40">
                    <td class="px-5 py-4 font-black">#ORD-{{ str_pad($o->id, 3, '0', STR_PAD_LEFT) }}</td>
                    <td class="px-5 py-4">
                        <span class="font-bold">{{ $o->user->name ?? '-' }}</span>
                        <p class="text-xs text-mute">{{ '@' . ($o->user->username ?? '-') }}</p>
                    </td>
                    <td class="min-w-[160px] max-w-[240px] whitespace-normal px-5 py-4 text-xs">
                        @foreach ($o->items as $item)
                            <p class="leading-5">{{ $item->product_name }} <span class="text-mute">&times;{{ $item->quantity }}</span></p>
                        @endforeach
                    </td>
                    <td class="px-5 py-4 font-bold">Rp {{ number_format($o->total, 0, ',', '.') }}</td>
                    <td class="px-5 py-4">
                        <span class="font-bold">{{ $o->created_at?->locale('id')->translatedFormat('d M Y') }}</span>
                        <p class="text-xs text-mute">{{ $o->created_at?->format('H:i') }} WIB</p>
                    </td>
                    <td class="px-5 py-4">
                        <span class="rounded-full px-3 py-1 text-xs font-bold uppercase tracking-wide {{ $badge }}">{{ $label }}</span>
                    </td>
                    <td class="px-5 py-4">
                        <div class="flex items-center gap-2">
                            @if ($o->status === 'pending')
                                <form method="POST" action="{{ route('admin.orders.update', $o) }}" onsubmit="return confirm('Tandai pesanan ini sudah dibayar dan selesai?')">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="status" value="done">
                                    <button type="submit" class="rounded-full bg-ink px-3 py-1.5 text-xs font-bold text-snow hover:bg-flame">Selesai</button>
                                </form>
                                <form method="POST" action="{{ route('admin.orders.update', $o) }}" onsubmit="return confirm('Yakin ingin membatalkan pesanan ini? Stok akan dikembalikan.')">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="status" value="cancelled">
                                    <button type="submit" class="{{ $btnRed }}">Batalkan</button>
                                </form>
                            @else
                                <span class="text-xs text-mute">-</span>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="px-5 py-14 text-center text-mute">Belum ada pesanan produk.</td></tr>
            @endforelse
        </tbody>
    </table>
    @if ($logOrder->hasPages())<div class="border-t border-ink/10 px-5 py-4">{{ $logOrder->links() }}</div>@endif
</div>
