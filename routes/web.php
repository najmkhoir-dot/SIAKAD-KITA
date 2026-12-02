<?php

use App\Http\Controllers\Admin\ProgramStudiController;
use App\Http\Controllers\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\PeriodeAkademikController;
use App\Http\Controllers\Admin\MasterDataController;

Route::get('/', function (Request $request) {
    $user = $request->user();

    if (!$user) {
        return redirect()->route('login');
    }

    return match (strtolower(trim((string) $user->role))) {
        'admin' => redirect()->route('admin.dashboard'),
        'dosen' => redirect()->route('dosen.dashboard'),
        'mahasiswa' => redirect()->route('mahasiswa.dashboard'),
        default => redirect()->route('login'),
    };
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::middleware('role:admin')
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {
            Route::get('/dashboard', fn () => view('dashboard.admin'))->name('dashboard');
            Route::resource('program-studi', ProgramStudiController::class)
                ->parameters(['program-studi' => 'programStudi']);

            Route::resource('periode-akademik', PeriodeAkademikController::class)
                ->parameters(['periode-akademik' => 'periodeAkademik']);

            Route::resource('dosen', MasterDataController::class)
                ->parameters(['dosen' => 'record']);

            Route::resource('mahasiswa', MasterDataController::class)
                ->parameters(['mahasiswa' => 'record']);

            Route::resource('mata-kuliah', MasterDataController::class)
                ->parameters(['mata-kuliah' => 'record']);

            Route::resource('ruang', MasterDataController::class)
                ->parameters(['ruang' => 'record']);
        });

    Route::middleware('role:dosen')
        ->prefix('dosen')
        ->name('dosen.')
        ->group(function () {
            Route::get('/dashboard', fn () => view('dashboard.dosen'))->name('dashboard');
        });

    Route::middleware('role:mahasiswa')
        ->prefix('mahasiswa')
        ->name('mahasiswa.')
        ->group(function () {
            Route::get('/dashboard', fn () => view('dashboard.mahasiswa'))->name('dashboard');
        });
});
