<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TokoController;
use App\Http\Controllers\AuthController;

// --- HALAMAN PUBLIK (Bisa diakses siapa saja) ---
Route::get('/', [TokoController::class, 'index']);
Route::get('/tentang', [TokoController::class, 'tentang']);
Route::get('/produk/{id}', [TokoController::class, 'detail']);
Route::post('/tambah-keranjang/{id}', [TokoController::class, 'tambahKeranjang']);
Route::get('/keranjang', [TokoController::class, 'keranjang']);
Route::get('/hapus-keranjang/{id}', [TokoController::class, 'hapusKeranjang']);

// --- LOGIN & REGISTER ---
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register']);
Route::get('/logout', [AuthController::class, 'logout']);

// --- AREA KHUSUS USER (Harus Login kalau mau checkout) ---
Route::middleware(['auth'])->group(function () {
    Route::post('/checkout', [TokoController::class, 'checkout']);
});

// --- AREA KHUSUS ADMIN (Hanya Role Admin yang bisa masuk) ---
Route::middleware(['auth', 'is_admin'])->group(function () {
    Route::get('/admin', [TokoController::class, 'admin']);
    Route::post('/simpan-barang', [TokoController::class, 'simpan']);

    // PRODUK MANAJEMEN
    Route::get('/admin/produk/edit/{id}', [TokoController::class, 'editProduk']);
    Route::post('/admin/produk/update/{id}', [TokoController::class, 'updateProduk']);
    Route::get('/admin/produk/hapus/{id}', [TokoController::class, 'hapusProduk']);

    // TAMBAHAN BARU: Update Status Pesanan
    Route::post('/admin/order/{id}', [TokoController::class, 'updateStatus']);
    // MANAJEMEN KATEGORI
    Route::post('/admin/kategori', [TokoController::class, 'simpanKategori']);
    Route::get('/admin/hapus-kategori/{id}', [TokoController::class, 'hapusKategori']);
});