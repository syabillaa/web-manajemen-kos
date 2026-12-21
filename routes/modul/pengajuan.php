<?php

use App\Http\Controllers\Admin\PengajuanSewaController as AdminPengajuanSewaController;
use App\Http\Controllers\Calon\PengajuanController as CalonPengajuanController;
use App\Http\Controllers\Pemilik\PengajuanSewaController as PemilikPengajuanSewaController;
use Illuminate\Support\Facades\Route;

Route::middleware('role:pemilik')->group(function () {
    Route::get('/pemilik/pengajuan', [PemilikPengajuanSewaController::class, 'index'])->name('pemilik.pengajuan.index');
});

Route::middleware('role:admin')->group(function () {
    Route::get('/admin/pengajuan', [AdminPengajuanSewaController::class, 'index'])->name('admin.pengajuan.index');
});

Route::middleware('role:calon_penyewa')->group(function () {
    Route::get('/calon/pengajuan', [CalonPengajuanController::class, 'index'])->name('calon.pengajuan.index');
    Route::get('/calon/pengajuan/buat', [CalonPengajuanController::class, 'create'])->name('calon.pengajuan.create');
});
