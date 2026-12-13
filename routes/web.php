<?php

use App\Http\Controllers\DemoController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'auth.login')->name('login');

Route::get('/admin', [DemoController::class, 'admin'])->name('admin.dashboard');
Route::get('/admin/layanan', [DemoController::class, 'layanan'])->name('admin.layanan');
Route::get('/admin/layanan/{index}/edit', [DemoController::class, 'editLayanan'])->whereNumber('index')->name('admin.layanan.edit');
Route::put('/admin/layanan/{index}', [DemoController::class, 'updateLayanan'])->whereNumber('index')->name('admin.layanan.update');
Route::delete('/admin/layanan/{index}', [DemoController::class, 'hapusLayanan'])->whereNumber('index')->name('admin.layanan.destroy');
Route::get('/admin/jadwal-kurir', [DemoController::class, 'jadwalKurir'])->name('admin.jadwal-kurir');
Route::get('/admin/profil-laundry', [DemoController::class, 'profilLaundry'])->name('admin.profil-laundry');
Route::post('/admin/profil-laundry', [DemoController::class, 'simpanProfilLaundry'])->name('admin.profil-laundry.update');
Route::get('/admin/transaksi', [DemoController::class, 'transaksiAdmin'])->name('admin.transaksi');
Route::get('/kasir', [DemoController::class, 'kasir'])->name('kasir.transaksi');
Route::post('/kasir/transaksi', [DemoController::class, 'simpanTransaksi'])->name('kasir.transaksi.store');
Route::get('/kasir/jadwal', [DemoController::class, 'jadwalKasir'])->name('kasir.jadwal');
Route::get('/kasir/status-pesanan', [DemoController::class, 'statusPesanan'])->name('kasir.status-pesanan');
Route::delete('/kasir/status-pesanan/{nota}', [DemoController::class, 'hapusTransaksi'])->name('kasir.status-pesanan.destroy');
Route::patch('/kasir/status-pesanan/{nota}/progress', [DemoController::class, 'lanjutkanStatusPesanan'])->name('kasir.status-pesanan.progress');
Route::get('/kurir', [DemoController::class, 'kurir'])->name('kurir.tugas');
Route::patch('/kurir/tugas/{nota}/konfirmasi', [DemoController::class, 'konfirmasiKurir'])->name('kurir.tugas.konfirmasi');
Route::get('/kurir/riwayat', [DemoController::class, 'riwayatKurir'])->name('kurir.riwayat');
Route::get('/pelanggan', [DemoController::class, 'pelanggan'])->name('pelanggan.pesanan');
Route::post('/pelanggan/pesanan', [DemoController::class, 'buatPesananPelanggan'])->name('pelanggan.pesanan.store');
