<?php

use App\Http\Controllers\Admin\PenghuniController;
use Illuminate\Support\Facades\Route;

Route::middleware('role:pemilik,admin')->group(function () {
    Route::get('/admin/penghuni', [PenghuniController::class, 'index'])->name('admin.penghuni.index');
    Route::get('/admin/penghuni/{penghuni}', [PenghuniController::class, 'show'])->whereNumber('penghuni')->name('admin.penghuni.show');
});

Route::middleware('role:admin')->group(function () {
    Route::get('/admin/penghuni/buat', [PenghuniController::class, 'create'])->name('admin.penghuni.create');
    Route::post('/admin/penghuni', [PenghuniController::class, 'store'])->name('admin.penghuni.store');
    Route::post('/admin/penghuni/{penghuni}/reset-password', [PenghuniController::class, 'resetPassword'])->whereNumber('penghuni')->name('admin.penghuni.reset-password');
    Route::post('/admin/penghuni/{penghuni}/akhiri', [PenghuniController::class, 'akhiriSewa'])->whereNumber('penghuni')->name('admin.penghuni.akhiri');
});
