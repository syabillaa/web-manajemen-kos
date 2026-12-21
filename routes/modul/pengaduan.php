<?php

use App\Http\Controllers\Admin\PengaduanController as AdminPengaduanController;
use App\Http\Controllers\Penyewa\PengaduanController as PenyewaPengaduanController;
use Illuminate\Support\Facades\Route;

Route::middleware('role:pemilik,admin')->group(function () {
    Route::get('/admin/pengaduan', [AdminPengaduanController::class, 'index'])->name('admin.pengaduan.index');
    Route::get('/admin/pengaduan/{pengaduan}', [AdminPengaduanController::class, 'show'])->whereNumber('pengaduan')->name('admin.pengaduan.show');
    Route::put('/admin/pengaduan/{pengaduan}', [AdminPengaduanController::class, 'update'])->whereNumber('pengaduan')->name('admin.pengaduan.update');
});

Route::middleware('role:penyewa')->group(function () {
    Route::get('/penyewa/pengaduan', [PenyewaPengaduanController::class, 'index'])->name('penyewa.pengaduan.index');
    Route::get('/penyewa/pengaduan/buat', [PenyewaPengaduanController::class, 'create'])->name('penyewa.pengaduan.create');
    Route::post('/penyewa/pengaduan', [PenyewaPengaduanController::class, 'store'])->name('penyewa.pengaduan.store');
    Route::get('/penyewa/pengaduan/{pengaduan}', [PenyewaPengaduanController::class, 'show'])->whereNumber('pengaduan')->name('penyewa.pengaduan.show');
});
