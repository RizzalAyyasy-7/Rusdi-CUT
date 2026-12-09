<?php

namespace Database\Seeders;

use App\Models\Barber;
use App\Models\BarberSchedule;
use App\Models\Categorie;
use App\Models\Order;
use App\Models\Product;
use App\Models\Reservasi;
use App\Models\Role;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        foreach (['admin', 'user'] as $name) {
            Role::firstOrCreate(['name' => $name]);
        }

        foreach (['Pomade', 'Hair Tonic', 'Hair Color'] as $name) {
            Categorie::firstOrCreate(['name' => $name]);
        }

        $admin = User::firstOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Admin Rusdi Cut',
                'email' => 'admin@gmail.com',
                'password' => '12345678',
                'role_id' => Role::where('name', 'admin')->value('id'),
            ]
        );

        $pelanggan = User::firstOrCreate(
            ['username' => 'user'],
            [
                'name' => 'Rizky Maulana',
                'email' => 'user@gmail.com',
                'password' => '12345678',
                'role_id' => Role::where('name', 'user')->value('id'),
            ]
        );

        $layananList = [
            ['name' => 'Signature Cut', 'description' => 'Konsultasi, potong, cuci & styling', 'duration_minutes' => 45, 'price' => 85000, 'is_active' => true],
            ['name' => 'Fade & Taper', 'description' => 'Skin fade presisi dengan detail', 'duration_minutes' => 40, 'price' => 75000, 'is_active' => true],
            ['name' => 'Beard Sculpt', 'description' => 'Bentuk & rapikan jenggot + hot towel', 'duration_minutes' => 30, 'price' => 50000, 'is_active' => true],
            ['name' => 'Cut + Beard', 'description' => 'Paket potong rambut & jenggot', 'duration_minutes' => 70, 'price' => 120000, 'is_active' => true],
            ['name' => 'Hair Color', 'description' => 'Pewarnaan semi-permanen', 'duration_minutes' => 90, 'price' => 180000, 'is_active' => true],
            ['name' => 'Kids Cut', 'description' => 'Untuk usia di bawah 12 tahun', 'duration_minutes' => 30, 'price' => 55000, 'is_active' => true],
        ];

        $services = collect($layananList)->map(
            fn ($item) => Service::firstOrCreate(['name' => $item['name']], $item)
        );

        $barberList = [
            ['name' => 'Dimas Arya', 'specialization' => 'Fade Specialist', 'phone' => '081211002201', 'email' => 'dimas@rusdicut.id', 'status' => 'active'],
            ['name' => 'Raka Pratama', 'specialization' => 'Classic & Pompadour', 'phone' => '081322003302', 'email' => 'raka@rusdicut.id', 'status' => 'active'],
            ['name' => 'Bima Santoso', 'specialization' => 'Beard & Razor Shave', 'phone' => '085733004403', 'email' => 'bima@rusdicut.id', 'status' => 'active'],
        ];

        $barbers = collect($barberList)->map(
            fn ($item) => Barber::firstOrCreate(['email' => $item['email']], $item)
        );

        $hariIni = Carbon::now('Asia/Jakarta')->startOfDay();
        foreach ($barbers as $idx => $barber) {
            for ($offset = 0; $offset < 7; $offset++) {
                $tanggal = $hariIni->copy()->addDays($offset);
                $libur = ($idx === 0 && $offset === 2) || ($idx === 1 && $offset === 4);

                $ada = BarberSchedule::where('barber_id', $barber->id)
                    ->whereDate('schedule_date', $tanggal->toDateString())
                    ->exists();

                if (! $ada) {
                    BarberSchedule::create([
                        'barber_id' => $barber->id,
                        'schedule_date' => $tanggal->toDateString(),
                        'start_time' => '09:00',
                        'end_time' => '21:00',
                        'slot_quota' => 12,
                        'is_active' => ! $libur,
                    ]);
                }
            }
        }

        $produkList = [
            ['name' => 'Matte Clay', 'description' => 'Hold kuat dengan hasil matte natural sepanjang hari.', 'price' => 95000, 'stock' => 24, 'is_active' => true],
            ['name' => 'Sea Salt Spray', 'description' => 'Memberi tekstur & volume ringan tanpa rasa lengket.', 'price' => 75000, 'stock' => 12, 'is_active' => true],
            ['name' => 'Cedar Beard Oil', 'description' => 'Melembutkan jenggot & kulit dengan aroma cedarwood.', 'price' => 85000, 'stock' => 3, 'is_active' => true],
            ['name' => 'Daily Shampoo', 'description' => 'Membersihkan kulit kepala tanpa membuat rambut kering.', 'price' => 65000, 'stock' => 30, 'is_active' => true],
        ];

        $products = collect($produkList)->map(
            fn ($item) => Product::firstOrCreate(['name' => $item['name']], $item)
        );

        if (Reservasi::count() === 0 && $barbers->isNotEmpty()) {
            $selesai = Reservasi::create([
                'user_id' => $pelanggan->id,
                'barber_id' => $barbers[0]->id,
                'service_id' => $services[3]->id ?? $services->first()?->id,
                'reservation_date' => $hariIni->copy()->subDays(2)->toDateString(),
                'time_slot' => '14:00',
                'status' => 'done',
            ]);
            if ($products->isNotEmpty()) {
                $selesai->products()->attach($products[0]->id, [
                    'quantity' => 1,
                    'unit_price' => $products[0]->price,
                ]);
            }

            Reservasi::create([
                'user_id' => $pelanggan->id,
                'barber_id' => $barbers[1]->id,
                'service_id' => $services[1]->id ?? $services->first()?->id,
                'reservation_date' => $hariIni->copy()->addDay()->toDateString(),
                'time_slot' => '16:00',
                'status' => 'confirmed',
            ]);

            Reservasi::create([
                'user_id' => $pelanggan->id,
                'barber_id' => $barbers[2]->id,
                'service_id' => $services[0]->id ?? $services->first()?->id,
                'reservation_date' => $hariIni->toDateString(),
                'time_slot' => '19:00',
                'status' => 'pending',
            ]);
        }

        if (Order::count() === 0 && $products->count() >= 2) {
            $order = Order::create([
                'user_id' => $pelanggan->id,
                'total' => (float) $products[1]->price,
                'status' => 'pending',
            ]);
            $order->items()->create([
                'product_id' => $products[1]->id,
                'product_name' => $products[1]->name,
                'quantity' => 1,
                'unit_price' => $products[1]->price,
            ]);
        }
    }
}
