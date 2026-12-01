<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

/*
|--------------------------------------------------------------------------
| Route untuk Pengguna yang Belum Login
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    // Menampilkan halaman login
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    // Memproses login
    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');

});

/*
|--------------------------------------------------------------------------
| Route untuk Pengguna yang Sudah Login
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    // Proses logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    /*
    |--------------------------------------------------------------------------
    | Dashboard Admin
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:admin')
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {

            Route::get('/dashboard', function () {
                return view('dashboard.admin');
            })->name('dashboard');

        });

    /*
    |--------------------------------------------------------------------------
    | Dashboard Dosen
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:dosen')
        ->prefix('dosen')
        ->name('dosen.')
        ->group(function () {

            Route::get('/dashboard', function () {
                return view('dashboard.dosen');
            })->name('dashboard');

        });

    /*
    |--------------------------------------------------------------------------
    | Dashboard Mahasiswa
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:mahasiswa')
        ->prefix('mahasiswa')
        ->name('mahasiswa.')
        ->group(function () {

            Route::get('/dashboard', function () {
                return view('dashboard.mahasiswa');
            })->name('dashboard');

        });

});
