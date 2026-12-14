<?php

use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\Auth\CustomerRegistrationController;
use App\Http\Controllers\Auth\DemoAccessController;
use App\Http\Controllers\Auth\SessionController;
use App\Http\Controllers\FreshCleanController;
use App\Http\Controllers\NotificationController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => auth()->check()
    ? redirect()->route(match (auth()->user()->role) {
        'admin' => 'admin.dashboard', 'kasir' => 'kasir.transaksi', 'kurir' => 'kurir.tugas', default => 'pelanggan.pesanan',
    })
    : redirect()->route('login'));

Route::middleware('guest')->group(function () {
    Route::get('/login', [SessionController::class, 'create'])->name('login');
    Route::post('/login', [SessionController::class, 'store'])->middleware('throttle:5,1')->name('login.store');
    Route::post('/demo-login/{role}', DemoAccessController::class)->middleware('throttle:10,1')->name('login.demo');
    Route::get('/register', [CustomerRegistrationController::class, 'create'])->name('register');
    Route::post('/register', [CustomerRegistrationController::class, 'store'])->middleware('throttle:5,1')->name('register.store');
});

// Temporary local capture entry; removed after proposal screenshots are generated.
if (app()->isLocal()) {
    Route::get('/__capture/{role}', function (\Illuminate\Http\Request $request, string $role) {
        return app(DemoAccessController::class)($request, $role);
    })->whereIn('role', ['admin', 'kasir', 'kurir', 'pelanggan']);
}

Route::middleware('auth')->group(function () {
    Route::post('/logout', [SessionController::class, 'destroy'])->name('logout');
    Route::get('/notifikasi', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifikasi/{id}/baca', [NotificationController::class, 'read'])->name('notifications.read');

    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [FreshCleanController::class, 'admin'])->name('dashboard');
        Route::get('/pengguna', [UserManagementController::class, 'index'])->name('users');
        Route::post('/pengguna', [UserManagementController::class, 'store'])->name('users.store');
        Route::get('/layanan', [FreshCleanController::class, 'layanan'])->name('layanan');
        Route::get('/layanan/{service}/edit', [FreshCleanController::class, 'editLayanan'])->name('layanan.edit');
        Route::put('/layanan/{service}', [FreshCleanController::class, 'updateLayanan'])->name('layanan.update');
        Route::delete('/layanan/{service}', [FreshCleanController::class, 'hapusLayanan'])->name('layanan.destroy');
        Route::get('/jadwal-kurir', [FreshCleanController::class, 'jadwalKurir'])->name('jadwal-kurir');
        Route::get('/profil-laundry', [FreshCleanController::class, 'profilLaundry'])->name('profil-laundry');
        Route::post('/profil-laundry', [FreshCleanController::class, 'simpanProfilLaundry'])->name('profil-laundry.update');
        Route::get('/transaksi', [FreshCleanController::class, 'transaksiAdmin'])->name('transaksi');
        Route::patch('/transaksi/{nota}/lunas', [FreshCleanController::class, 'tandaiLunas'])->name('transaksi.paid');
    });

    Route::middleware('role:kasir')->prefix('kasir')->name('kasir.')->group(function () {
        Route::get('/', [FreshCleanController::class, 'kasir'])->name('transaksi');
        Route::post('/transaksi', [FreshCleanController::class, 'simpanTransaksi'])->name('transaksi.store');
        Route::get('/jadwal', [FreshCleanController::class, 'jadwalKasir'])->name('jadwal');
        Route::get('/status-pesanan', [FreshCleanController::class, 'statusPesanan'])->name('status-pesanan');
        Route::delete('/status-pesanan/{nota}', [FreshCleanController::class, 'hapusTransaksi'])->name('status-pesanan.destroy');
        Route::patch('/status-pesanan/{nota}/progress', [FreshCleanController::class, 'lanjutkanStatusPesanan'])->name('status-pesanan.progress');
        Route::patch('/status-pesanan/{nota}/lunas', [FreshCleanController::class, 'tandaiLunas'])->name('status-pesanan.paid');
    });

    Route::middleware('role:kurir')->prefix('kurir')->name('kurir.')->group(function () {
        Route::get('/', [FreshCleanController::class, 'kurir'])->name('tugas');
        Route::patch('/tugas/{nota}/konfirmasi', [FreshCleanController::class, 'konfirmasiKurir'])->name('tugas.konfirmasi');
        Route::get('/riwayat', [FreshCleanController::class, 'riwayatKurir'])->name('riwayat');
    });

    Route::middleware('role:pelanggan')->prefix('pelanggan')->name('pelanggan.')->group(function () {
        Route::get('/', [FreshCleanController::class, 'pelanggan'])->name('pesanan');
        Route::post('/pesanan', [FreshCleanController::class, 'buatPesananPelanggan'])->name('pesanan.store');
    });
});
