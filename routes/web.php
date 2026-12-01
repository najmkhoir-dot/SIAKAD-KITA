
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\ProgramStudiController;

/*
|--------------------------------------------------------------------------
| Route untuk Pengguna yang Belum Login
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');
});

/*
|--------------------------------------------------------------------------
| Route untuk Pengguna yang Sudah Login
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Dashboard Admin dan Master Data
    Route::middleware('role:admin')
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {

            Route::get('/dashboard', function () {
                return view('dashboard.admin');
            })->name('dashboard');

            // CRUD Program Studi
            Route::resource('program-studi', ProgramStudiController::class)
                ->parameters([
                    'program-studi' => 'programStudi',
                ]);
        });

    // Dashboard Dosen
    Route::middleware('role:dosen')
        ->prefix('dosen')
        ->name('dosen.')
        ->group(function () {

            Route::get('/dashboard', function () {
                return view('dashboard.dosen');
            })->name('dashboard');
        });

    // Dashboard Mahasiswa
    Route::middleware('role:mahasiswa')
        ->prefix('mahasiswa')
        ->name('mahasiswa.')
        ->group(function () {

            Route::get('/dashboard', function () {
                return view('dashboard.mahasiswa');
            })->name('dashboard');
        });
});
