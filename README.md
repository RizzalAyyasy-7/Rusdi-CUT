# Rusdi Cut

Aplikasi web reservasi barbershop dan katalog produk perawatan, dibangun dengan Laravel dan PostgreSQL. Project kelompok untuk UAS mata kuliah Pengembangan Perangkat Lunak Web (Framework) (Praktikum).

Pelanggan dapat melihat barber, layanan, dan produk, lalu login untuk membuat reservasi (memilih layanan, tanggal, jam, dan barber, serta menambah produk) atau memesan produk dari katalog. Admin mengelola data barber, jadwal, layanan, produk, dan akun, serta memproses reservasi dan pesanan yang masuk.

## Teknologi

Laravel 13, PHP 8.3+, PostgreSQL 16, Blade, Tailwind CSS (Vite), Docker (Nginx + PHP-FPM + PostgreSQL), PHPUnit.

## Anggota Kelompok

| Nama | NIM | Peran | Master / Transaksi | Bagian yang dikerjakan |
|---|---|---|---|---|
| Syah Rizzal Ayyasy | 434251044 | Ketua: repository, autentikasi, RBAC, seeder akun | M1 | T1 |
| Kafka Althaf Rafay | 434251067 | Layout Blade, halaman Guest, dashboard tiap role | M2 | T2 |
| Abdullah Hammam | 434251049 | Pengujian otomatis, README, ERD, Docker | M3 | T3 |
| Natha Narendra Okzafrila | 434251043 | Laporan Query Builder, review pull request | - | T4, T5 |

## Fitur

**Guest**
- Melihat beranda: barber, layanan, dan produk.
- Registrasi dan login.

**Pelanggan (Role 2)**
- Membuat reservasi dengan memilih layanan, tanggal, jam, dan barber, serta produk tambahan.
- Memesan produk dari katalog.
- Melihat riwayat dan membatalkan reservasi atau pesanan yang masih menunggu.

**Admin (Role 1)**
- Mengelola barber (dengan foto), jadwal barber, layanan, produk (dengan gambar dan kategori), dan akun admin.
- Mengonfirmasi atau membatalkan reservasi, menyelesaikan atau membatalkan pesanan.
- Dashboard: reservasi hari ini, jumlah menunggu konfirmasi, estimasi omzet, grafik 7 hari, dan produk dengan stok menipis.

## Data Master dan Transaksi

| Kode | Nama | Keterangan |
|---|---|---|
| M1 | Barber | CRUD, foto, status aktif/nonaktif, validasi dengan Form Request |
| M2 | Layanan | CRUD, harga, durasi, status aktif |
| M3 | Produk | CRUD, kategori, stok, gambar, pencarian, filter kategori, pagination |
| - | Kategori Produk, Jadwal Barber | Data pendukung |
| T1 | Pembuatan reservasi | Pelanggan. Header-detail (reservasi + produk tambahan) dalam `DB::transaction()`, stok berkurang |
| T2 | Konfirmasi / pembatalan reservasi | Admin. Alur status `pending` -> `confirmed` / `cancelled`, pembatalan mengembalikan stok |
| T3 | Pembatalan reservasi oleh pelanggan | Hanya saat `pending`, stok dikembalikan |
| T4 | Checkout pesanan produk | Pelanggan. Header-detail (pesanan + item) dalam `DB::transaction()`, stok berkurang |
| T5 | Penyelesaian / pembatalan pesanan | Admin dan pelanggan. Alur status `pending` -> `done` / `cancelled` |

Relasi Eloquent: Kategori `hasMany` Produk, Barber `hasMany` Jadwal, Reservasi `belongsTo` User / Barber / Layanan, Reservasi `belongsToMany` Produk (pivot `reservation_product`), Pesanan `hasMany` Item.

Produk yang sudah dipakai reservasi tidak dapat dihapus (muncul pesan, produk dapat dinonaktifkan).

## Matriks Hak Akses

C = create, R = read, U = update, D = delete, `-` = tidak ada akses.

| Fitur | Guest | Role 2 (Pelanggan) | Role 1 (Admin) |
|---|---|---|---|
| M1 Barber | R (beranda) | R | C R U D |
| M2 Layanan | R (beranda) | R | C R U D |
| M3 Produk | R (beranda) | R (katalog) | C R U D |
| Kategori produk | - | - | C R |
| Jadwal barber | - | R (slot tersedia) | C R U D |
| Akun admin | - | - | C R U D |
| T1 Reservasi | - | C R (miliknya) | R |
| T2 Konfirmasi / pembatalan reservasi | - | - | U |
| T3 Pembatalan reservasi oleh pelanggan | - | U (miliknya) | - |
| T4 Pesanan produk | - | C R (miliknya) | R |
| T5 Penyelesaian / pembatalan pesanan | - | U (batal, miliknya) | U |
| Rekap dashboard | - | - | R |

Pembatasan akses dilakukan di server: middleware `auth` dan `admin` (`AdminOnly`, respons 403), serta pengecekan kepemilikan data di controller. Guest yang membuka halaman terlindungi dialihkan ke halaman login.

## ERD

```mermaid
erDiagram
    roles ||--o{ users : "role_id"
    users ||--o{ reservasis : "user_id"
    users ||--o{ orders : "user_id"
    barbers ||--o{ barber_schedules : "barber_id"
    barbers ||--o{ reservasis : "barber_id"
    services |o--o{ reservasis : "service_id"
    categories |o--o{ products : "categorie_id"
    reservasis ||--o{ reservation_product : "reservasi_id"
    products ||--o{ reservation_product : "product_id"
    orders ||--o{ order_items : "order_id"
    products |o--o{ order_items : "product_id"

    roles {
        bigint id PK
        string name
    }
    users {
        bigint id PK
        string name
        string username
        string email
        string password
        bigint role_id FK
    }
    barbers {
        bigint id PK
        string name
        string specialization
        string phone
        string email
        string status
        string photo
    }
    barber_schedules {
        bigint id PK
        bigint barber_id FK
        date schedule_date
        time start_time
        time end_time
        int slot_quota
        boolean is_active
    }
    services {
        bigint id PK
        string name
        decimal price
        int duration_minutes
        boolean is_active
    }
    categories {
        bigint id PK
        string name
    }
    products {
        bigint id PK
        string name
        string image
        decimal price
        int stock
        boolean is_active
        bigint categorie_id FK
    }
    reservasis {
        bigint id PK
        bigint user_id FK
        bigint barber_id FK
        bigint service_id FK
        date reservation_date
        time time_slot
        string status
        text notes
    }
    reservation_product {
        bigint id PK
        bigint reservasi_id FK
        bigint product_id FK
        int quantity
        decimal unit_price
    }
    orders {
        bigint id PK
        bigint user_id FK
        decimal total
        string status
    }
    order_items {
        bigint id PK
        bigint order_id FK
        bigint product_id FK
        string product_name
        int quantity
        decimal unit_price
    }
```

## Instalasi dan Menjalankan

### Dengan Docker (disarankan)

```bash
git clone [ISI-URL-REPOSITORY]
cd Rusdi-CUT
cp .env.example .env
```

Ubah bagian database di `.env`:

```
DB_CONNECTION=pgsql
DB_HOST=db
DB_PORT=5432
DB_DATABASE=RusdiCUT
DB_USERNAME=postgres
DB_PASSWORD=postgres
```

Lalu jalankan:

```bash
docker compose up -d --build
docker compose exec app composer install
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate --seed
```

Buka `http://localhost:8080`. PostgreSQL tersedia di port host `5433`.

### Tanpa Docker

Butuh PHP 8.3+, Composer, Node.js, dan PostgreSQL. Atur `DB_HOST=127.0.0.1` dan kredensial lokal di `.env`.

```bash
composer install
npm install && npm run build
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

### Menjalankan Tes

```bash
php artisan test
```

## Akun Seeder

| Role | Username | Password | Halaman login |
|---|---|---|---|
| Admin (Role 1) | `admin` | `12345678` | `/admin/login` |
| Pelanggan (Role 2) | `user` | `12345678` | `/login` |

Seeder juga mengisi 3 kategori, 6 layanan, 3 barber beserta jadwal 7 hari ke depan, 4 produk, 3 reservasi contoh, dan 1 pesanan contoh.

## Struktur Singkat

```
app/Http/Controllers/   controller (auth, barber, layanan, produk, reservasi, pesanan, dll.)
app/Http/Middleware/    AdminOnly (pembatas akses admin)
app/Http/Requests/      Form Request
app/Models/             model Eloquent
database/migrations/    struktur tabel
database/seeders/       data awal dan akun
resources/views/        Blade: layouts, admin, halaman pelanggan, komponen
routes/web.php          seluruh rute
tests/Feature/          pengujian otomatis
```
# Rusdi-CUT
