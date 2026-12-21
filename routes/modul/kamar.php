<?php

use App\Http\Controllers\Admin\KamarController;
use Illuminate\Support\Facades\Route;

Route::middleware('role:pemilik,admin')->group(function () {
    Route::get('/admin/kamar', [KamarController::class, 'index'])->name('admin.kamar.index');
    Route::get('/admin/kamar/buat', [KamarController::class, 'create'])->name('admin.kamar.create');
});
