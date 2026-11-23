<?php

use App\Http\Controllers\DemoController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'auth.login')->name('login');

Route::get('/admin', [DemoController::class, 'admin'])->name('admin.dashboard');
Route::get('/admin/layanan', [DemoController::class, 'layanan'])->name('admin.layanan');
Route::get('/admin/jadwal-kurir', [DemoController::class, 'jadwalKurir'])->name('admin.jadwal-kurir');
Route::get('/admin/profil-laundry', [DemoController::class, 'profilLaundry'])->name('admin.profil-laundry');
Route::get('/admin/transaksi', [DemoController::class, 'transaksiAdmin'])->name('admin.transaksi');
Route::get('/kasir', [DemoController::class, 'kasir'])->name('kasir.transaksi');
Route::get('/kasir/jadwal', [DemoController::class, 'jadwalKasir'])->name('kasir.jadwal');
Route::get('/kasir/status-pesanan', [DemoController::class, 'statusPesanan'])->name('kasir.status-pesanan');
Route::get('/kurir', [DemoController::class, 'kurir'])->name('kurir.tugas');
Route::get('/kurir/riwayat', [DemoController::class, 'riwayatKurir'])->name('kurir.riwayat');
Route::get('/pelanggan', [DemoController::class, 'pelanggan'])->name('pelanggan.pesanan');
