<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\BarberController;
use App\Http\Controllers\BarberScheduleController;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/login', [App\Http\Controllers\AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [App\Http\Controllers\AuthController::class, 'login']);
Route::post('/logout', [App\Http\Controllers\AuthController::class, 'logout'])->name('logout');
Route::get('/register', [App\Http\Controllers\AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [App\Http\Controllers\AuthController::class, 'register']);
Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])->name('admin.login')->middleware('guest');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.submit');
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/dashboard', [BarberController::class, 'index'])->name('admin.dashboard');

    Route::post('/admin/barbers', [BarberController::class, 'store'])->name('admin.barbers.store');
    Route::put('/admin/barbers/{barber}', [BarberController::class, 'update'])->name('admin.barbers.update');
    Route::delete('/admin/barbers/{barber}', [BarberController::class, 'destroy'])->name('admin.barbers.destroy');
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
});

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/reservations', [\App\Http\Controllers\ReservasiLogController::class, 'index'])->name('admin.reservations.index');
    Route::patch('/admin/reservations/{reservasi}', [\App\Http\Controllers\ReservasiLogController::class, 'update'])->name('admin.reservations.update');
});
