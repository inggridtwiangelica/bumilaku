<?php

use App\Http\Controllers\AkunAdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\PengaturanController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\PesananPublikController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\RekapController;
use App\Http\Controllers\RiwayatController;
use App\Http\Controllers\StokController;
use Illuminate\Support\Facades\Route;

// Publik (pembeli, tanpa login)
Route::get('/', [LandingController::class, 'index'])->name('landing');
Route::get('/pesan', [PesananPublikController::class, 'form'])->name('pesan.form');
Route::post('/pesan', [PesananPublikController::class, 'simpan'])->name('pesan.simpan');
Route::get('/pesan/berhasil', [PesananPublikController::class, 'berhasil'])->name('pesan.berhasil');
Route::get('/lacak', [PesananPublikController::class, 'lacakForm'])->name('lacak');
Route::post('/lacak', [PesananPublikController::class, 'lacakCari'])->middleware('throttle:20,1')->name('lacak.cari');
Route::post('/lacak/ulang', [PesananPublikController::class, 'unggahUlang'])->middleware('throttle:20,1')->name('lacak.ulang');
Route::post('/lacak/pelunasan', [PesananPublikController::class, 'unggahPelunasan'])->middleware('throttle:20,1')->name('lacak.pelunasan');

// Login admin dan Wenda
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:3,10')->name('login.proses');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Admin dan Wenda
Route::middleware(['auth', 'role:admin,wenda'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/pesanan', [PesananController::class, 'index'])->name('pesanan.index');
    Route::get('/pesanan/{pesanan}', [PesananController::class, 'show'])->name('pesanan.show');
    Route::post('/pesanan/{pesanan}/status', [PesananController::class, 'ubahStatus'])->name('pesanan.status');
    Route::post('/pembayaran/{pembayaran}/konfirmasi', [PesananController::class, 'konfirmasi'])->name('pembayaran.konfirmasi');
    Route::post('/pembayaran/{pembayaran}/tolak', [PesananController::class, 'tolak'])->name('pembayaran.tolak');

    Route::get('/produk', [ProdukController::class, 'index'])->name('produk.index');
    Route::post('/produk', [ProdukController::class, 'simpan'])->name('produk.simpan');
    Route::put('/produk/{varian}', [ProdukController::class, 'ubah'])->name('produk.ubah');
    Route::delete('/produk/{varian}', [ProdukController::class, 'hapus'])->name('produk.hapus');

    Route::get('/stok', [StokController::class, 'index'])->name('stok.index');
    Route::put('/stok', [StokController::class, 'simpan'])->name('stok.simpan');
});

// Khusus Wenda
Route::middleware(['auth', 'role:wenda'])->group(function () {
    Route::get('/rekap', [RekapController::class, 'index'])->name('rekap.index');
    Route::get('/riwayat', [RiwayatController::class, 'index'])->name('riwayat.index');

    Route::get('/akun-admin', [AkunAdminController::class, 'index'])->name('akun.index');
    Route::post('/akun-admin', [AkunAdminController::class, 'simpan'])->name('akun.simpan');
    Route::put('/akun-admin/{user}', [AkunAdminController::class, 'ubah'])->name('akun.ubah');
    Route::post('/akun-admin/{user}/status', [AkunAdminController::class, 'toggle'])->name('akun.toggle');

    Route::get('/pengaturan', [PengaturanController::class, 'index'])->name('pengaturan.index');
    Route::post('/pengaturan', [PengaturanController::class, 'simpan'])->name('pengaturan.simpan');
});