<?php

namespace App\Http\Controllers;

use App\Models\Barber;
use App\Models\BarberSchedule;
use App\Models\Product;
use App\Models\Reservasi;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class ReservasiPelangganController extends Controller
{
     public const STATUS = [
        'pending'   => ['Menunggu',   'bg-gray-200 text-gray-800'],
        'confirmed' => ['Disetujui',  'bg-green-100 text-green-800'],
        'done'      => ['Selesai',    'bg-black text-white'],
        'rejected'  => ['Ditolak',    'bg-red-100 text-red-700'],
        'cancelled' => ['Dibatalkan', 'bg-red-100 text-red-700'],
    ];

    private const ZONA = 'Asia/Jakarta';

    private const MENAHAN_SLOT = ['pending', 'confirmed', 'done'];

    public function index()
    {
        $hariIni = Carbon::now(self::ZONA)->toDateString();

        $barbers = Barber::active()
            ->whereHas('schedules', fn ($q) => $q
                ->whereDate('schedule_date', '>=', $hariIni)
                ->where('is_active', true))
            ->orderBy('id')
            ->get();

        $jadwal = BarberSchedule::where('is_active', true)
            ->whereDate('schedule_date', '>=', $hariIni)
            ->whereIn('barber_id', $barbers->pluck('id'))
            ->orderBy('schedule_date')
            ->get();

        return view('dashboard', [
            'services'        => Service::where('is_active', true)->orderBy('id')->get(),
            'barbers'         => $barbers,
            'tanggalTersedia' => $jadwal->map(fn ($j) => $j->schedule_date->toDateString())->unique()->values(),
            'hariIni'         => $hariIni,
            'products'        => Product::where('is_active', true)->orderBy('name')->get(),
            'riwayat'         => Reservasi::with(['barber', 'products', 'service'])
                ->where('user_id', Auth::id())
                ->orderByDesc('reservation_date')
                ->orderByDesc('time_slot')
                ->get(),
        ]);
    }

    public function slots(Request $request)
    {
        $data = $request->validate([
            'barber_id' => ['required', 'integer', 'exists:barbers,id'],
            'date'      => ['required', 'date_format:Y-m-d'],
        ]);

        return response()->json($this->daftarSlot((int) $data['barber_id'], $data['date']));
    }

    /**
     * Daftar jam pada satu tanggal beserta barber yang masih kosong di tiap jam.
     */
    public function tersedia(Request $request)
    {
        $data = $request->validate([
            'date' => ['required', 'date_format:Y-m-d'],
        ]);

        $perJam = [];

        Barber::active()
            ->whereHas('schedules', fn ($q) => $q
                ->whereDate('schedule_date', $data['date'])
                ->where('is_active', true))
            ->orderBy('id')
            ->get()
            ->each(function (Barber $barber) use ($data, &$perJam) {
                foreach ($this->daftarSlot($barber->id, $data['date']) as $slot) {
                    $perJam[$slot['time']] ??= [];

                    if ($slot['available']) {
                        $perJam[$slot['time']][] = $barber->id;
                    }
                }
            });

        ksort($perJam);

        return response()->json(collect($perJam)->map(fn ($ids, $jam) => [
            'time'      => $jam,
            'available' => count($ids) > 0,
            'barbers'   => $ids,
        ])->values());
    }

    public function konfirmasi(Request $request)
    {
        $data = $this->pilihan($request);

        if (! $data) {
            return $this->ke('reservasi', error: 'Pilih tanggal, jam, dan barber dulu.');
        }

        if (! $this->slotTersedia((int) $data['barber_id'], $data['reservation_date'], $data['time_slot'])) {
            return $this->ke('reservasi', error: 'Jam yang dipilih sudah tidak tersedia, silakan pilih jam lain.');
        }

        return view('reservasi.detail', [
            'mode'    => 'konfirmasi',
            'barber'  => Barber::findOrFail($data['barber_id']),
            'tanggal' => Carbon::createFromFormat('Y-m-d', $data['reservation_date']),
            'jam'     => $data['time_slot'],
            'kode'    => null,
            'status'  => null,
            'biaya'   => $this->biaya(),
            'pilihan' => $data,
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->pilihan($request);

        if (! $data) {
            return $this->ke('reservasi', error: 'Pilih tanggal, jam, dan barber dulu.');
        }

        $pilihanProduk = $this->pilihanProduk($request);
        if ($pilihanProduk === null) {
            return $this->ke('reservasi', error: 'Pilihan produk atau jumlah stok tidak valid.');
        }

        $hasil = DB::transaction(function () use ($data, $request, $pilihanProduk) {
            BarberSchedule::where('barber_id', $data['barber_id'])
                ->whereDate('schedule_date', $data['reservation_date'])
                ->lockForUpdate()
                ->first();

            if (! $this->slotTersedia((int) $data['barber_id'], $data['reservation_date'], $data['time_slot'])) {
                return ['reservasi' => null, 'error' => 'Maaf, jam itu baru saja dipesan orang lain. Silakan pilih jam lain.'];
            }

            foreach ($pilihanProduk as $pilihan) {
                $produk = Product::whereKey($pilihan['id'])
                    ->where('is_active', true)
                    ->lockForUpdate()
                    ->first();

                if (! $produk || $produk->stock < $pilihan['quantity']) {
                    return [
                        'reservasi' => null,
                        'error' => 'Stok produk tidak mencukupi. Silakan pilih jumlah yang lebih kecil.',
                    ];
                }
            }

            $reservasi = Reservasi::create([
                'user_id'          => $request->user()->id,
                'barber_id'        => $data['barber_id'],
                'service_id'       => $data['service_id'] ?? null,
                'reservation_date' => $data['reservation_date'],
                'time_slot'        => $data['time_slot'],
                'status'           => 'pending',
                'notes'            => $data['notes'] ?? null,
            ]);

            foreach ($pilihanProduk as $pilihan) {
                $produk = Product::whereKey($pilihan['id'])->lockForUpdate()->firstOrFail();
                $reservasi->products()->attach($produk->id, [
                    'quantity' => $pilihan['quantity'],
                    'unit_price' => $produk->price,
                ]);
                $produk->decrement('stock', $pilihan['quantity']);
            }

            return ['reservasi' => $reservasi, 'error' => null];
        });

        if (! $hasil['reservasi']) {
            return $this->ke('reservasi', error: $hasil['error']);
        }

        return $this->ke('riwayat', pesan: 'Reservasi berhasil dibuat, menunggu persetujuan admin.');
    }

    public function show(Reservasi $reservasi)
    {
        abort_unless((int) $reservasi->user_id === (int) Auth::id(), 404);

        return view('reservasi.detail', [
            'mode'    => 'detail',
            'barber'  => $reservasi->barber,
            'service' => $reservasi->service,
            'tanggal' => Carbon::parse($reservasi->reservation_date),
            'jam'     => substr($reservasi->time_slot, 0, 5),
            'kode'    => '#RSV-' . str_pad($reservasi->id, 3, '0', STR_PAD_LEFT),
            'status'  => $reservasi->status,
            'notes'   => $reservasi->notes,
            'biaya'   => $reservasi->service ? (float) $reservasi->service->price : $this->biaya(),
            'pilihan' => null,
            'produk'  => $reservasi->products->map(fn ($p) => [
                'nama'     => $p->name,
                'qty'      => (int) $p->pivot->quantity,
                'subtotal' => (float) $p->pivot->unit_price * (int) $p->pivot->quantity,
            ]),
        ]);
    }

    public function batal(Reservasi $reservasi)
    {
        abort_unless((int) $reservasi->user_id === (int) Auth::id(), 404);

        $dibatalkan = DB::transaction(function () use ($reservasi) {
            $reservasi = Reservasi::whereKey($reservasi->id)->lockForUpdate()->first();

            if (! $reservasi || $reservasi->status !== 'pending') {
                return false;
            }

            $reservasi->load('products');
            foreach ($reservasi->products as $produk) {
                $produk->increment('stock', (int) $produk->pivot->quantity);
            }
            $reservasi->update(['status' => 'cancelled']);

            return true;
        });

        if (! $dibatalkan) {
            return $this->ke('riwayat', error: 'Hanya reservasi yang masih menunggu yang bisa dibatalkan.');
        }

        return $this->ke('riwayat', pesan: 'Reservasi berhasil dibatalkan.');
    }

    private function pilihan(Request $request): ?array
    {
        $validator = Validator::make($request->all(), [
            'service_id'       => ['nullable', 'integer', 'exists:services,id'],
            'barber_id'        => ['required', 'integer', 'exists:barbers,id'],
            'reservation_date' => ['required', 'date_format:Y-m-d'],
            'time_slot'        => ['required', 'date_format:H:i'],
            'notes'            => ['nullable', 'string', 'max:500'],
        ]);

        return $validator->fails() ? null : $validator->validated();
    }

    private function pilihanProduk(Request $request): ?array
    {
        $validator = Validator::make($request->all(), [
            'product_ids' => ['nullable', 'array'],
            'product_ids.*' => ['integer', 'distinct', 'exists:products,id'],
            'quantities' => ['nullable', 'array'],
            'quantities.*' => ['integer', 'min:1', 'max:1000000'],
        ]);

        if ($validator->fails()) {
            return null;
        }

        $ids = array_map('intval', $request->input('product_ids', []));
        $quantities = $request->input('quantities', []);

        if (count($ids) !== count($quantities)) {
            return null;
        }

        return collect($ids)->map(function ($id, $index) use ($quantities) {
            return [
                'id' => $id,
                'quantity' => (int) $quantities[$index],
            ];
        })->all();
    }

    private function slotTersedia(int $barberId, string $tanggal, string $jam): bool
    {
        $slot = collect($this->daftarSlot($barberId, $tanggal))->firstWhere('time', $jam);

        return $slot !== null && $slot['available'];
    }

    private function daftarSlot(int $barberId, string $tanggal): array
    {
        if (! Barber::active()->whereKey($barberId)->exists()) {
            return [];
        }

        $jadwal = BarberSchedule::where('barber_id', $barberId)
            ->where('is_active', true)
            ->whereDate('schedule_date', $tanggal)
            ->first();

        if (! $jadwal) {
            return [];
        }

        $dipesan = Reservasi::where('barber_id', $barberId)
            ->whereDate('reservation_date', $tanggal)
            ->whereIn('status', self::MENAHAN_SLOT)
            ->pluck('time_slot')
            ->map(fn ($jam) => substr($jam, 0, 5))
            ->all();

        $sekarang = Carbon::now(self::ZONA);

        return collect($this->slotJam($jadwal))->map(function ($jam) use ($dipesan, $tanggal, $sekarang) {
            $sudahLewat = Carbon::createFromFormat('Y-m-d H:i', "$tanggal $jam", self::ZONA)->lte($sekarang);

            return ['time' => $jam, 'available' => ! $sudahLewat && ! in_array($jam, $dipesan, true)];
        })->all();
    }

    private function slotJam(BarberSchedule $jadwal): array
    {
        $mulai   = $this->menit($jadwal->getRawOriginal('start_time'));
        $selesai = $this->menit($jadwal->getRawOriginal('end_time'));

        $slot = [];
        for ($m = $mulai; $m + 60 <= $selesai; $m += 60) {
            $slot[] = sprintf('%02d:%02d', intdiv($m, 60), $m % 60);
        }

        return $slot;
    }

    private function menit(string $jam): int
    {
        [$h, $m] = array_map('intval', explode(':', $jam));

        return $h * 60 + $m;
    }

    private function biaya(): ?float
    {
        $harga = Service::where('is_active', true)->orderBy('id')->value('price');

        return $harga === null ? null : (float) $harga;
    }

    private function ke(string $tab, ?string $pesan = null, ?string $error = null)
    {
        $redirect = redirect()->to(route('dashboard') . '#' . $tab);

        if ($pesan) {
            $redirect->with('status', $pesan);
        }

        if ($error) {
            $redirect->with('error_pelanggan', $error);
        }

        return $redirect;
    }
}
