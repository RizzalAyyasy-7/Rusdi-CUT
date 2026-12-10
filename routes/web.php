<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\BarberController;
use App\Http\Controllers\BarberScheduleController;
use App\Http\Controllers\ReservasiPelangganController;
use App\Http\Controllers\ReservasiLogController;

Route::get('/', function () {
    return view('welcome', [
        'barbers'  => \App\Models\Barber::active()->orderBy('id')->get(),
        'services' => \App\Models\Service::where('is_active', true)->orderBy('id')->get(),
        'products' => \App\Models\Product::where('is_active', true)->orderBy('name')->take(4)->get(),
    ]);
})->name('home');

Route::get('/masuk-dulu', function () {
    return redirect()->route('login')->with('error', 'Silakan login dulu untuk mengakses menu ini.');
})->name('login.required');

Route::get('/login', [App\Http\Controllers\AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [App\Http\Controllers\AuthController::class, 'login']);
Route::post('/logout', [App\Http\Controllers\AuthController::class, 'logout'])->name('logout');
Route::get('/register', [App\Http\Controllers\AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [App\Http\Controllers\AuthController::class, 'register']);
Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])->name('admin.login')->middleware('guest');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.submit');
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');


Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/dashboard', [BarberController::class, 'index'])->name('admin.dashboard');
    Route::post('/admin/barbers', [BarberController::class, 'store'])->name('admin.barbers.store');
    Route::put('/admin/barbers/{barber}', [BarberController::class, 'update'])->name('admin.barbers.update');
    Route::patch('/admin/barbers/{barber}/toggle-shift', [BarberController::class, 'toggleShift'])->name('admin.barbers.toggle-shift');
    Route::delete('/admin/barbers/{barber}', [BarberController::class, 'destroy'])->name('admin.barbers.destroy');
    Route::get('/admin/services', [\App\Http\Controllers\ServiceController::class, 'index'])->name('admin.services.index');
    Route::post('/admin/services', [\App\Http\Controllers\ServiceController::class, 'store'])->name('admin.services.store');
    Route::put('/admin/services/{service}', [\App\Http\Controllers\ServiceController::class, 'update'])->name('admin.services.update');
    Route::delete('/admin/services/{service}', [\App\Http\Controllers\ServiceController::class, 'destroy'])->name('admin.services.destroy');
    });

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/schedules', [BarberScheduleController::class, 'index'])->name('admin.schedules.index');
    Route::post('/admin/schedules', [BarberScheduleController::class, 'store'])->name('admin.schedules.store');
    Route::put('/admin/schedules/{schedule}', [BarberScheduleController::class, 'update'])->name('admin.schedules.update');
    Route::delete('/admin/schedules/{schedule}', [BarberScheduleController::class, 'destroy'])->name('admin.schedules.destroy');
});

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/products', [\App\Http\Controllers\ProductController::class, 'index'])->name('admin.products.index');
    Route::post('/admin/products', [\App\Http\Controllers\ProductController::class, 'store'])->name('admin.products.store');
    Route::put('/admin/products/{product}', [\App\Http\Controllers\ProductController::class, 'update'])->name('admin.products.update');
    Route::delete('/admin/products/{product}', [\App\Http\Controllers\ProductController::class, 'destroy'])->name('admin.products.destroy');
    Route::post('/admin/categories', [\App\Http\Controllers\CategoryController::class, 'store'])->name('admin.categories.store');
});

Route::middleware(['auth', 'admin'])->group(function () {
    Route::post('/admin/admins', [\App\Http\Controllers\AdminAccountController::class, 'store'])->name('admin.admins.store');
    Route::put('/admin/admins/{user}', [\App\Http\Controllers\AdminAccountController::class, 'update'])->name('admin.admins.update');
    Route::delete('/admin/admins/{user}', [\App\Http\Controllers\AdminAccountController::class, 'destroy'])->name('admin.admins.destroy');
});

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/reservasi', [ReservasiLogController::class, 'index'])->name('admin.reservations.index');
    Route::match(['put', 'patch'], '/admin/reservasi/{reservasi}', [ReservasiLogController::class, 'update'])->name('admin.reservations.update');
});

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [ReservasiPelangganController::class, 'index'])
        ->name('dashboard');

    Route::get('/reservasi/slots', [ReservasiPelangganController::class, 'slots'])
        ->name('reservasi.slots');

    Route::get('/reservasi/tersedia', [ReservasiPelangganController::class, 'tersedia'])
        ->name('reservasi.tersedia');

    Route::post('/reservasi', [ReservasiPelangganController::class, 'store'])
        ->name('reservasi.store');

    Route::get('/reservasi/{reservasi}', [ReservasiPelangganController::class, 'show'])
        ->name('reservasi.show');

    Route::match(['post', 'patch', 'put'], '/reservasi/{reservasi}/batal', [ReservasiPelangganController::class, 'batal'])
        ->name('reservasi.batal');

});

Route::middleware('auth')->group(function () {
    Route::post('/katalog/checkout', [\App\Http\Controllers\OrderController::class, 'store'])->name('katalog.checkout');
    Route::patch('/katalog/pesanan/{order}/batal', [\App\Http\Controllers\OrderController::class, 'batal'])->name('katalog.batal');
});

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/orders', [\App\Http\Controllers\OrderLogController::class, 'index'])->name('admin.orders.index');
    Route::match(['put', 'patch'], '/admin/orders/{order}', [\App\Http\Controllers\OrderLogController::class, 'update'])->name('admin.orders.update');
});


