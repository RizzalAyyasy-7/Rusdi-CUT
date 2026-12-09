@php
    $label = \App\Http\Controllers\ReservasiPelangganController::STATUS;
    $badge = ['pending' => 'bg-ink/10 text-ink', 'confirmed' => 'bg-green-100 text-green-800', 'done' => 'bg-ink text-snow', 'rejected' => 'bg-red-100 text-red-700', 'cancelled' => 'bg-red-100 text-red-700'];

    $pesananSaya = \App\Models\Order::with('items')
        ->where('user_id', auth()->id())
        ->latest()
        ->get();
    $labelPesanan = \App\Http\Controllers\OrderController::STATUS;
    $badgePesanan = ['pending' => 'bg-ink/10 text-ink', 'done' => 'bg-ink text-snow', 'cancelled' => 'bg-red-100 text-red-700'];
@endphp
<section id="tab-riwayat" class="panel hidden">
    <p class="eyebrow text-flame">Riwayat</p>
    <h1 class="display mt-2 text-balance text-5xl md:text-7xl">Pesanan<br><span class="text-flame">&rarr;</span> Saya.</h1>

    <h2 class="display mt-10 text-2xl">Reservasi</h2>
    <div class="mt-4 overflow-x-auto rounded-3xl bg-snow">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-ink/10 text-xs uppercase tracking-wider text-mute">
                <tr>@foreach (['No', 'Barber', 'Tanggal', 'Jam', 'Produk', 'Status', 'Aksi'] as $h)<th class="px-5 py-4 font-semibold">{{ $h }}</th>@endforeach</tr>
            </thead>
            <tbody class="divide-y divide-ink/10">
                @forelse ($riwayat as $r)
                    <tr>
                        <td class="px-5 py-4 text-mute">{{ $loop->iteration }}</td>
                        <td class="px-5 py-4 font-bold">{{ $r->barber->name ?? '-' }}</td>
                        <td class="whitespace-nowrap px-5 py-4">{{ \Illuminate\Support\Carbon::parse($r->reservation_date)->locale('id')->translatedFormat('d F Y') }}</td>
                        <td class="whitespace-nowrap px-5 py-4">{{ substr($r->time_slot, 0, 5) }} WIB</td>
                        <td class="min-w-[140px] px-5 py-4 text-xs">
                            @forelse ($r->products as $p)
                                <p class="leading-5">{{ $p->name }} <span class="text-mute">&times;{{ $p->pivot->quantity }}</span></p>
                            @empty
                                <span class="text-mute">-</span>
                            @endforelse
                        </td>
                        <td class="px-5 py-4"><span class="rounded-full px-3 py-1 text-xs font-bold {{ $badge[$r->status] ?? $badge['pending'] }}">{{ $label[$r->status][0] ?? $r->status }}</span></td>
                        <td class="whitespace-nowrap px-5 py-4">
                            <a href="{{ route('reservasi.show', $r) }}" class="font-bold underline hover:text-flame">Detail</a>
                            @if ($r->status === 'pending')
                                <form method="POST" action="{{ route('reservasi.batal', $r) }}" class="ml-3 inline" onsubmit="return confirm('Yakin batalkan reservasi ini?')">@csrf @method('PATCH')
                                    <button type="submit" class="font-bold text-red-600 underline">Batal</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-5 py-12 text-center text-mute">Belum ada riwayat reservasi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <br>
    <h2 class="display mt-14 text-2xl">Pesanan produk</h2>
    <div class="mt-4 overflow-x-auto rounded-3xl bg-snow">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-ink/10 text-xs uppercase tracking-wider text-mute">
                <tr>@foreach (['No', 'ID Pesanan', 'Produk', 'Total', 'Tanggal', 'Status', 'Aksi'] as $h)<th class="px-5 py-4 font-semibold">{{ $h }}</th>@endforeach</tr>
            </thead>
            <tbody class="divide-y divide-ink/10">
                @forelse ($pesananSaya as $o)
                    <tr>
                        <td class="px-5 py-4 text-mute">{{ $loop->iteration }}</td>
                        <td class="whitespace-nowrap px-5 py-4 font-bold">#ORD-{{ str_pad($o->id, 3, '0', STR_PAD_LEFT) }}</td>
                        <td class="min-w-[160px] px-5 py-4 text-xs">
                            @foreach ($o->items as $item)
                                <p class="leading-5">{{ $item->product_name }} <span class="text-mute">&times;{{ $item->quantity }}</span></p>
                            @endforeach
                        </td>
                        <td class="whitespace-nowrap px-5 py-4 font-bold">Rp {{ number_format($o->total, 0, ',', '.') }}</td>
                        <td class="whitespace-nowrap px-5 py-4">{{ $o->created_at?->locale('id')->translatedFormat('d F Y, H:i') }}</td>
                        <td class="px-5 py-4">
                            <span class="whitespace-nowrap rounded-full px-3 py-1 text-xs font-bold {{ $badgePesanan[$o->status] ?? $badgePesanan['pending'] }}">{{ $labelPesanan[$o->status][0] ?? $o->status }}</span>
                        </td>
                        <td class="whitespace-nowrap px-5 py-4">
                            @if ($o->status === 'pending')
                                <form method="POST" action="{{ route('katalog.batal', $o) }}" onsubmit="return confirm('Yakin batalkan pesanan ini?')">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="font-bold text-red-600 underline">Batal</button>
                                </form>
                            @else
                                <span class="text-mute">-</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-5 py-12 text-center text-mute">Belum ada pesanan produk.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
