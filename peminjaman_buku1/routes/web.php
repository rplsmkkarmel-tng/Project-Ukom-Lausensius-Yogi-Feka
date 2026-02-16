<?php
use App\Http\Controllers\anggota;
use App\Http\Controllers\loginController;
use App\Http\Controllers\dashboardController;
use Illuminate\Support\Facades\Route;
use App\http\Controllers\bukuController;
use App\Http\Controllers\anggotaController;
use App\Http\Controllers\peminjamanController;

Route::get('/lihat_buku', [bukucontroller::class, 'index'])->name('buku.index');
Route::get('/tambah_buku', [BukuController::class, 'create']);
Route::post('/buku_store', [BukuController::class, 'store']);
Route::get('/edit_buku/{id}', [BukuController::class, 'edit'])->name('buku.edit');
Route::put('/update_buku/{id}', [BukuController::class, 'update'])->name('buku.update');
Route::delete('/delete_buku/{id}', [BukuController::class, 'destroy'])->name('buku.destroy');


Route::get('/dashboard', [dashboardController::class, 'index'])->name('dashboard');


Route::get('/lihat_anggota', [anggotaController::class, 'index'])->name('anggota.index');
Route::get('/tambah_anggota', [anggotaController::class, 'create'])->name('anggota.create');
Route::get('/edit_anggota/{id}', [anggotaController::class, 'edit'])->name('anggota.edit');
Route::put('/update_anggota/{id}', [anggotaController::class, 'update'])->name('anggota.update');
Route::delete('/delete_anggota/{id}', [anggotaController::class, 'destroy'])->name('anggota.destroy');
Route::post('/simpan_anggota', [anggotaController::class, 'store'])
    ->name('simpan_anggota');
Route::resource('anggota', anggotaController::class);

Route::get('/login', [loginController::class, 'index'])->name('login');
Route::post('/login', [loginController::class, 'login'])->name('login.process');
Route::post('/logout', [loginController::class, 'logout'])->name('logout');

Route::get('/lihatpeminjaman', [PeminjamanController::class, 'index'])->name('peminjaman.index');
