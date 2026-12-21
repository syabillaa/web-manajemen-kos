<?php

use App\Http\Controllers\AktivasiController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/masuk', [AuthController::class, 'showLogin'])->name('login');
Route::post('/masuk', [AuthController::class, 'login'])->name('login.proses');
Route::get('/daftar', [AuthController::class, 'showRegister'])->name('register');
Route::post('/daftar', [AuthController::class, 'register'])->name('register.proses');
Route::post('/keluar', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/aktivasi', [AktivasiController::class, 'show'])->name('aktivasi');
    Route::post('/aktivasi', [AktivasiController::class, 'simpan'])->name('aktivasi.simpan');

    Route::middleware('password.diganti')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Route modul dimuat per file agar minim konflik git antar tim.
        foreach (glob(__DIR__.'/modul/*.php') ?: [] as $routeModul) {
            require $routeModul;
        }
    });
});
