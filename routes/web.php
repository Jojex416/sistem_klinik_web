<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PasienController;
use App\Http\Controllers\ObatController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => redirect('/login'));

Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::resource('pasien', PasienController::class)
        ->middleware('role:admin,dokter');

    Route::resource('obat', ObatController::class)
        ->middleware('role:admin,apoteker');

    Route::resource('users', UserController::class)
        ->middleware('role:admin');
});

require __DIR__.'/auth.php';