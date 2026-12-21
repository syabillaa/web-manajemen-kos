<?php

use App\Http\Controllers\Admin\PengumumanController as AdminPengumumanController;
use App\Http\Controllers\PengumumanController;
use Illuminate\Support\Facades\Route;

Route::middleware('role:pemilik,admin')->group(function () {
    Route::get('/admin/pengumuman', [AdminPengumumanController::class, 'index'])->name('admin.pengumuman.index');
    Route::get('/admin/pengumuman/buat', [AdminPengumumanController::class, 'create'])->name('admin.pengumuman.create');
});

Route::middleware('role:pemilik,admin,penyewa,calon_penyewa')->group(function () {
    Route::get('/pengumuman', [PengumumanController::class, 'index'])->name('pengumuman.index');
});
