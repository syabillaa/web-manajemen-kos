<?php

use App\Http\Controllers\Admin\KosController;
use Illuminate\Support\Facades\Route;

Route::middleware('role:pemilik,admin')->group(function () {
    Route::get('/admin/info-kos', [KosController::class, 'edit'])->name('admin.info-kos.edit');
});
