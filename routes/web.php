<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MotorcycleController;
use App\Http\Controllers\MotorcycleController as CatalogController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BookingController;

// ========================================
// HALAMAN PUBLIK
// ========================================

Route::get('/', [HomeController::class, 'index'])
    ->name('home');

Route::get('/motorcycles', [CatalogController::class, 'index'])
    ->name('motorcycles.index');

Route::get('/motorcycles/{motorcycle}', [CatalogController::class, 'show'])
    ->name('motorcycles.show');


// ========================================
// GUEST
// ========================================

Route::middleware('guest')->group(function () {

    Route::get('/register', [RegisterController::class, 'create'])
        ->name('register');

    Route::post('/register', [RegisterController::class, 'store'])
        ->name('register.store');

    Route::get('/login', [LoginController::class, 'create'])
        ->name('login');

    Route::post('/login', [LoginController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('login.store');

});


// ========================================
// PENGGUNA YANG SUDAH LOGIN
// ========================================

Route::middleware('auth')->group(function () {

    Route::post('/logout', [LoginController::class, 'destroy'])
        ->name('logout');

});


// ========================================
// CUSTOMER
// ========================================

Route::middleware(['auth', 'role:customer'])->group(function () {

    // Menampilkan profil customer
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    // Memperbarui profil customer
    Route::put('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    // Menampilkan form booking
    Route::get('/motorcycles/{motorcycle}/booking', [BookingController::class, 'create'])
        ->name('bookings.create');

    // Menyimpan booking
    Route::post('/motorcycles/{motorcycle}/booking', [BookingController::class, 'store'])
        ->name('bookings.store');

    // Menampilkan ringkasan booking (BARU)
    Route::get('/bookings/{booking}', [BookingController::class, 'show'])
        ->name('bookings.show');

});


// ========================================
// ADMIN
// ========================================

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard admin
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        // CRUD motor
        Route::resource('motorcycles', MotorcycleController::class)
            ->only([
                'index',
                'create',
                'store',
                'edit',
                'update',
                'destroy'
            ]);

    });