
<?php

use App\Http\Controllers\KantinController;
use App\Http\Controllers\PengaduanController;
use App\Http\Controllers\Admin\PengaduanController as AdminPengaduanController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StanController;
use App\Http\Controllers\Auth\DashboardRedirectController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\SellerEntryController;
use App\Http\Controllers\Auth\SellerSetupController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\DriverController as AdminDriverController;
use App\Http\Controllers\Admin\PenjualController as AdminPenjualController;
use App\Http\Controllers\Admin\StanController as AdminStanController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard')->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');

    Route::get('/daftar', [RegisterController::class, 'createPembeli'])->name('register');
    Route::post('/daftar', [RegisterController::class, 'storePembeli'])->middleware('throttle:10,1')->name('register.store');
    Route::get('/daftar/driver', [RegisterController::class, 'createDriver'])->name('register.driver');
    Route::post('/daftar/driver', [RegisterController::class, 'storeDriver'])->middleware('throttle:10,1')->name('register.driver.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

    // Dashboard mengarahkan pengguna berdasarkan role
    Route::get('/dashboard', DashboardRedirectController::class)
        ->name('dashboard');

    // Admin: kelola stan, akun penjual, dan persetujuan driver
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::resource('stan', AdminStanController::class)->except('show');
        Route::resource('penjual', AdminPenjualController::class)->except('show')->parameters(['penjual' => 'penjual']);
        Route::get('/driver', [AdminDriverController::class, 'index'])->name('driver.index');
        Route::post('/driver/{driver}/setujui', [AdminDriverController::class, 'setujui'])->name('driver.setujui');
        Route::post('/driver/{driver}/tolak', [AdminDriverController::class, 'tolak'])->name('driver.tolak');
        Route::get('/pengaduan', [AdminPengaduanController::class, 'index'])->name('pengaduan.index');
        Route::post('/pengaduan/{pengaduan}', [AdminPengaduanController::class, 'update'])->name('pengaduan.update');
    });

    // Pengaturan awal dan akses toko penjual
    Route::middleware('role:penjual')->group(function () {
        Route::get('/penjual/pengaturan-awal', [SellerSetupController::class, 'create'])
            ->name('seller.setup');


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

            Route::get('/pesanan-saya', [KantinController::class, 'pesananSaya'])
                ->name('pesanan.index');

            Route::get('/pesanan-saya/{order}', [KantinController::class, 'detailPesanan'])
                ->name('pesanan.show');

            Route::post('/pesanan-saya/{order}/batal', [KantinController::class, 'batalkanPesanan'])
                ->name('pesanan.cancel');

            Route::post('/pesanan-saya/{order}/bayar', [KantinController::class, 'unggahBuktiBayar'])
                ->name('pesanan.pay');
        });

        // Penjual
        Route::middleware(['role:penjual', 'seller.profile'])->group(function () {
            Route::get('/penjual', [KantinController::class, 'penjual'])
                ->name('penjual');

            Route::post('/pesanan/{order}/konfirmasi', [KantinController::class, 'konfirmasiPesanan'])
                ->name('pesanan.confirm');

            Route::post('/pesanan/{order}/siap', [KantinController::class, 'tandaiSiap'])
                ->name('pesanan.ready');

            Route::post('/pesanan/{order}/tolak', [KantinController::class, 'tolakPesanan'])
                ->name('pesanan.reject');

            Route::post('/pesanan/{order}/verifikasi-bayar', [KantinController::class, 'verifikasiBayar'])
                ->name('pesanan.verifypay');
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

        // Pengaduan ke admin (pembeli, penjual, driver)
        Route::middleware(['role:pembeli,penjual,driver', 'seller.profile'])->group(function () {
            Route::get('/pengaduan', [PengaduanController::class, 'index'])->name('pengaduan.index');
            Route::post('/pengaduan', [PengaduanController::class, 'store'])->name('pengaduan.store');
        });

        // Bukti pembayaran (hanya pembeli pemilik dan penjual stan terkait)
        Route::get('/pesanan/{order}/bukti-bayar', [KantinController::class, 'lihatBuktiBayar'])
            ->middleware('role:pembeli,penjual')
            ->name('pesanan.payproof');

        // Bukti pengantaran
        Route::get('/pesanan/{order}/bukti', [KantinController::class, 'lihatBuktiPengantaran'])
            ->middleware('role:pembeli,penjual,driver')
            ->name('pesanan.proof');
    });

    // CRUD produk dan stan untuk penjual
    Route::middleware(['role:penjual', 'seller.profile'])->group(function () {
        Route::resource('products', ProductController::class)->except('show');
        Route::resource('stan', StanController::class)->only(['index', 'edit', 'update']);
    });
});
