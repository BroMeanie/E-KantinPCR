
<?php

use App\Http\Controllers\KantinController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StanController;
use App\Http\Controllers\Auth\DashboardRedirectController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\SellerEntryController;
use App\Http\Controllers\Auth\SellerSetupController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard')->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

    // Dashboard mengarahkan pengguna berdasarkan role
    Route::get('/dashboard', DashboardRedirectController::class)
        ->name('dashboard');

    // Pengaturan awal dan akses toko penjual
    Route::middleware('role:penjual')->group(function () {
        Route::get('/penjual/pengaturan-awal', [SellerSetupController::class, 'create'])
            ->name('seller.setup');

        Route::post('/penjual/pengaturan-awal', [SellerSetupController::class, 'store'])
            ->name('seller.setup.store');

        Route::get('/penjual/pilih-toko', [SellerEntryController::class, 'show'])
            ->name('seller.entry');

        Route::post('/penjual/pilih-toko/masuk', [SellerEntryController::class, 'enter'])
            ->name('seller.entry.enter');
    });

    // Fitur utama kantin
    Route::prefix('kantin')->name('kantin.')->group(function () {

        // Pembeli
        Route::middleware('role:pembeli')->group(function () {
            Route::get('/pembeli', [KantinController::class, 'pembeli'])
                ->name('pembeli');

            Route::get('/menu', [KantinController::class, 'menu'])
                ->name('menu');

            Route::post('/pesanan', [KantinController::class, 'buatPesanan'])
                ->name('pesanan.store');
        });

        // Penjual
        Route::middleware(['role:penjual', 'seller.profile'])->group(function () {
            Route::get('/penjual', [KantinController::class, 'penjual'])
                ->name('penjual');

            Route::post('/pesanan/{order}/konfirmasi', [KantinController::class, 'konfirmasiPesanan'])
                ->name('pesanan.confirm');
        });

        // Driver
        Route::middleware('role:driver')->group(function () {
            Route::get('/driver', [KantinController::class, 'driver'])
                ->name('driver');

            Route::post('/driver/availability', [KantinController::class, 'toggleAvailability'])
                ->name('driver.availability');

            Route::post('/pesanan/{order}/ambil', [KantinController::class, 'ambilPesanan'])
                ->name('pesanan.pickup');

            Route::post('/pesanan/{order}/selesai', [KantinController::class, 'selesaikanPesanan'])
                ->name('pesanan.complete');
        });

        // Bukti pengantaran
        Route::get('/pesanan/{order}/bukti', [KantinController::class, 'lihatBuktiPengantaran'])
            ->middleware('role:pembeli,penjual,driver')
            ->name('pesanan.proof');
    });

    // CRUD produk dan stan untuk penjual
    Route::middleware(['role:penjual', 'seller.profile'])->group(function () {
        Route::resource('products', ProductController::class)->except('show');
        Route::resource('stan', StanController::class)->except('show');
    });
});
