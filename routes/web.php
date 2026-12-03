<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PeminjamanRuangController;

use App\Http\Controllers\Admin\ProgramStudiController;
use App\Http\Controllers\Admin\PeriodeAkademikController;
use App\Http\Controllers\Admin\MasterDataController;

/*
|--------------------------------------------------------------------------
| Halaman Utama
|--------------------------------------------------------------------------
*/

Route::get('/', function (Request $request) {
    if (!auth()->check()) {
        return redirect()->route('login');
    }

    $role = strtolower(trim((string) auth()->user()->role));

    return match ($role) {
        'admin' => redirect()->route('admin.dashboard'),
        'dosen' => redirect()->route('dosen.dashboard'),
        'mahasiswa' => redirect()->route('mahasiswa.dashboard'),
        default => abort(403),
    };
});

/*
|--------------------------------------------------------------------------
| Login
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
| Logout dan Route Pengguna Login
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    Route::get('/ruangan', [
        PeminjamanRuangController::class,
        'index'
    ])->name('ruangan.index');

    /*
    |--------------------------------------------------------------------------
    | Mahasiswa dan Dosen
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:mahasiswa,dosen')->group(function () {

        Route::get('/peminjaman-ruang/create', [
            PeminjamanRuangController::class,
            'create'
        ])->name('peminjaman-ruang.create');

        Route::post('/peminjaman-ruang', [
            PeminjamanRuangController::class,
            'store'
        ])->name('peminjaman-ruang.store');

        Route::get('/peminjaman-saya', [
            PeminjamanRuangController::class,
            'mine'
        ])->name('peminjaman-saya');
    });

    /*
    |--------------------------------------------------------------------------
    | Admin
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:admin')
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {

            Route::get('/dashboard', function () {
                return view('dashboard.admin');
            })->name('dashboard');

            Route::resource('program-studi', ProgramStudiController::class)
                ->parameters([
                    'program-studi' => 'programStudi'
                ]);

            Route::resource('periode-akademik', PeriodeAkademikController::class)
                ->parameters([
                    'periode-akademik' => 'periodeAkademik'
                ]);

            Route::resource('dosen', MasterDataController::class)
                ->parameters([
                    'dosen' => 'record'
                ]);

            Route::resource('mahasiswa', MasterDataController::class)
                ->parameters([
                    'mahasiswa' => 'record'
                ]);

            Route::resource('mata-kuliah', MasterDataController::class)
                ->parameters([
                    'mata-kuliah' => 'record'
                ]);

            Route::resource('ruang', MasterDataController::class)
                ->parameters([
                    'ruang' => 'record'
                ]);

            Route::get('/peminjaman-ruang', [
                PeminjamanRuangController::class,
                'adminIndex'
            ])->name('peminjaman-ruang.index');

            Route::patch('/peminjaman-ruang/{id}/setujui', [
                PeminjamanRuangController::class,
                'approve'
            ])->name('peminjaman-ruang.approve');

            Route::patch('/peminjaman-ruang/{id}/tolak', [
                PeminjamanRuangController::class,
                'reject'
            ])->name('peminjaman-ruang.reject');
        });

    /*
    |--------------------------------------------------------------------------
    | Dosen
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
    | Mahasiswa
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
