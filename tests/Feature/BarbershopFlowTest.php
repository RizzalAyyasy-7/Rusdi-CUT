<?php

namespace Tests\Feature;

use App\Models\Barber;
use App\Models\BarberSchedule;
use App\Models\Order;
use App\Models\Product;
use App\Models\Reservasi;
use App\Models\Role;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class BarbershopFlowTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $customer;

    protected function setUp(): void
    {
        parent::setUp();

        Role::firstOrCreate(['name' => 'admin']);
        Role::firstOrCreate(['name' => 'user']);

        $this->admin = User::factory()->create([
            'username' => 'admin_test',
            'role_id' => 1,
        ]);

        $this->customer = User::factory()->create([
            'username' => 'customer_test',
            'role_id' => 2,
        ]);
    }

    public function test_guest_and_customer_cannot_access_protected_routes(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
        $this->post('/reservasi')->assertRedirect('/login');
        $this->get('/admin/reservasi')->assertRedirect('/admin/login');
        $this->patch('/admin/reservasi/1', ['status' => 'confirmed'])->assertRedirect('/admin/login');

        $this->actingAs($this->customer)
            ->get('/admin/dashboard')
            ->assertStatus(403);

        $this->actingAs($this->customer)
            ->get('/admin/reservasi')
            ->assertStatus(403);

        $this->actingAs($this->customer)
            ->patch('/admin/reservasi/1', ['status' => 'confirmed'])
            ->assertStatus(403);
    }

    public function test_login_redirects_according_to_role(): void
    {
        $this->post('/login', [
            'username' => 'customer_test',
            'password' => 'password',
        ])->assertRedirect('/dashboard');

        $this->post('/logout');

        $this->post('/login', [
            'username' => 'admin_test',
            'password' => 'password',
        ])->assertRedirect('/admin/dashboard');
    }

    public function test_admin_can_update_barber_without_changing_email(): void
    {
        $barber = Barber::create([
            'name' => 'Dimas Arya',
            'specialization' => 'Fade Specialist',
            'phone' => '081234567890',
            'email' => 'dimas@rusdi.test',
            'status' => 'active',
        ]);

        $this->actingAs($this->admin)
            ->put(route('admin.barbers.update', $barber), [
                'name' => 'Dimas Updated',
                'specialization' => 'Skin Fade',
                'phone' => '081234567890',
                'email' => 'dimas@rusdi.test',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('admin.dashboard'));

        $this->assertSame('Dimas Updated', $barber->fresh()->name);
    }

    public function test_reservation_prevents_double_booking_and_restores_stock_once_on_cancel(): void
    {
        $tanggal = Carbon::now('Asia/Jakarta')->addDay()->toDateString();

        $barber = Barber::create([
            'name' => 'Raka Pratama',
            'specialization' => 'Classic',
            'phone' => '081234567891',
            'email' => 'raka@rusdi.test',
            'status' => 'active',
        ]);

        BarberSchedule::create([
            'barber_id' => $barber->id,
            'schedule_date' => $tanggal,
            'start_time' => '09:00',
            'end_time' => '17:00',
            'slot_quota' => 8,
            'is_active' => true,
        ]);

        $service = Service::create([
            'name' => 'Signature Cut',
            'description' => 'Potong & cuci',
            'price' => 85000,
            'duration_minutes' => 45,
            'is_active' => true,
        ]);

        $product = Product::create([
            'name' => 'Matte Clay',
            'price' => 95000,
            'stock' => 5,
            'is_active' => true,
        ]);

        $this->actingAs($this->customer)->post(route('reservasi.store'), [
            'service_id' => $service->id,
            'barber_id' => $barber->id,
            'reservation_date' => $tanggal,
            'time_slot' => '11:00',
            'notes' => 'Tipis samping',
            'product_ids' => [$product->id],
            'quantities' => [2],
        ])->assertRedirect(route('dashboard') . '#riwayat');

        $this->assertSame(3, $product->fresh()->stock);
        $reservasi = Reservasi::firstOrFail();
        $this->assertSame($service->id, $reservasi->service_id);
        $this->assertSame('Tipis samping', $reservasi->notes);

        // Slot sudah terisi: booking kedua harus ditolak
        $this->actingAs($this->customer)->post(route('reservasi.store'), [
            'barber_id' => $barber->id,
            'reservation_date' => $tanggal,
            'time_slot' => '11:00',
        ])->assertSessionHas('error_pelanggan');

        $this->assertSame(1, Reservasi::where('time_slot', '11:00')->count());

        // Produk yang terhubung reservasi tidak boleh dihapus paksa
        $this->actingAs($this->admin)
            ->delete(route('admin.products.destroy', $product))
            ->assertSessionHas('error_produk');
        $this->assertDatabaseHas('products', ['id' => $product->id]);

        // Pembatalan berulang mengembalikan stok tepat satu kali
        $this->actingAs($this->customer)
            ->patch(route('reservasi.batal', $reservasi))
            ->assertSessionHas('status');

        $this->actingAs($this->customer)
            ->patch(route('reservasi.batal', $reservasi))
            ->assertSessionHas('error_pelanggan');

        $this->assertSame('cancelled', $reservasi->fresh()->status);
        $this->assertSame(5, $product->fresh()->stock);
    }

    public function test_catalog_checkout_cancel_and_admin_delete_guard_with_orders(): void
    {
        $product = Product::create([
            'name' => 'Sea Salt Spray',
            'price' => 75000,
            'stock' => 4,
            'is_active' => true,
        ]);

        $secondAdmin = User::factory()->create([
            'username' => 'admin_two',
            'role_id' => 1,
        ]);

        $this->actingAs($secondAdmin)->post(route('katalog.checkout'), [
            'items' => [$product->id => 2],
        ])->assertRedirect(route('dashboard') . '#katalog');

        $this->assertSame(2, $product->fresh()->stock);
        $order = Order::firstOrFail();

        // Admin yang punya riwayat order tidak boleh dihapus
        $this->actingAs($this->admin)
            ->delete(route('admin.admins.destroy', $secondAdmin))
            ->assertSessionHas('error_akun');
        $this->assertDatabaseHas('users', ['id' => $secondAdmin->id]);

        // Batalkan pesanan mengembalikan stok
        $this->actingAs($secondAdmin)
            ->patch(route('katalog.batal', $order))
            ->assertRedirect(route('dashboard') . '#katalog');

        $this->assertSame('cancelled', $order->fresh()->status);
        $this->assertSame(4, $product->fresh()->stock);
    }
}
