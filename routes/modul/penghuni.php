<?php

use App\Http\Controllers\Admin\PenghuniController;
use Illuminate\Support\Facades\Route;

Route::middleware('role:pemilik,admin')->group(function () {
    Route::get('/admin/penghuni', [PenghuniController::class, 'index'])->name('admin.penghuni.index');
    Route::get('/admin/penghuni/buat', [PenghuniController::class, 'create'])->name('admin.penghuni.create');
});
