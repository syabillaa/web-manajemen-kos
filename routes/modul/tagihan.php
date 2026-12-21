<?php

use App\Http\Controllers\Admin\TagihanController as AdminTagihanController;
use App\Http\Controllers\Penyewa\TagihanController as PenyewaTagihanController;
use Illuminate\Support\Facades\Route;

Route::middleware('role:pemilik,admin')->group(function () {
    Route::get('/admin/tagihan', [AdminTagihanController::class, 'index'])->name('admin.tagihan.index');
    Route::get('/admin/tagihan/buat', [AdminTagihanController::class, 'create'])->name('admin.tagihan.create');
});

Route::middleware('role:penyewa')->group(function () {
    Route::get('/penyewa/tagihan', [PenyewaTagihanController::class, 'index'])->name('penyewa.tagihan.index');
});
