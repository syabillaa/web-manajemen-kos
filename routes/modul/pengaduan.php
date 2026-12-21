<?php

use App\Http\Controllers\Admin\PengaduanController as AdminPengaduanController;
use App\Http\Controllers\Penyewa\PengaduanController as PenyewaPengaduanController;
use Illuminate\Support\Facades\Route;

Route::middleware('role:pemilik,admin')->group(function () {
    Route::get('/admin/pengaduan', [AdminPengaduanController::class, 'index'])->name('admin.pengaduan.index');
});

Route::middleware('role:penyewa')->group(function () {
    Route::get('/penyewa/pengaduan', [PenyewaPengaduanController::class, 'index'])->name('penyewa.pengaduan.index');
    Route::get('/penyewa/pengaduan/buat', [PenyewaPengaduanController::class, 'create'])->name('penyewa.pengaduan.create');
});
