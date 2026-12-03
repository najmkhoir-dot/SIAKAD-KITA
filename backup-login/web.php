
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
| HALAMAN UTAMA
|--------------------------------------------------------------------------
*/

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


/*
|--------------------------------------------------------------------------
| AUTHENTICATION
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
| ROUTE PENGGUNA YANG SUDAH LOGIN
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');


    /*
    |--------------------------------------------------------------------------
    | KETERSEDIAAN RUANGAN
    |--------------------------------------------------------------------------
    | Dapat diakses admin, dosen, dan mahasiswa.
    */

    Route::get('/ruangan', [PeminjamanRuangController::class, 'index'])
        ->name('ruangan.index');


    /*
    |--------------------------------------------------------------------------
    | PEMINJAMAN RUANGAN MAHASISWA DAN DOSEN
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:mahasiswa,dosen')->group(function () {

        Route::get('/peminjaman-ruang/create', [PeminjamanRuangController::class, 'create'])
            ->name('peminjaman-ruang.create');

        Route::post('/peminjaman-ruang', [PeminjamanRuangController::class, 'store'])
            ->name('peminjaman-ruang.store');

        Route::get('/peminjaman-saya', [PeminjamanRuangController::class, 'mine'])
            ->name('peminjaman-saya');

    });


    /*
    |--------------------------------------------------------------------------
    | DASHBOARD DAN MENU ADMIN
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:admin')
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {

            // Dashboard Admin
            Route::get('/dashboard', fn () => view('dashboard.admin'))
                ->name('dashboard');


            // Master Program Studi
            Route::resource('program-studi', ProgramStudiController::class)
                ->parameters(['program-studi' => 'programStudi']);


            // Master Periode Akademik
            Route::resource('periode-akademik', PeriodeAkademikController::class)
                ->parameters(['periode-akademik' => 'periodeAkademik']);


            // Master Dosen
            Route::resource('dosen', MasterDataController::class)
                ->parameters(['dosen' => 'record']);


            // Master Mahasiswa
            Route::resource('mahasiswa', MasterDataController::class)
                ->parameters(['mahasiswa' => 'record']);


            // Master Mata Kuliah
            Route::resource('mata-kuliah', MasterDataController::class)
                ->parameters(['mata-kuliah' => 'record']);


            // Master Ruangan
            Route::resource('ruang', MasterDataController::class)
                ->parameters(['ruang' => 'record']);


            /*
            |--------------------------------------------------------------------------
            | PERSETUJUAN PEMINJAMAN RUANGAN OLEH ADMIN
            |--------------------------------------------------------------------------
            */

            Route::get('/peminjaman-ruang', [PeminjamanRuangController::class, 'adminIndex'])
                ->name('peminjaman-ruang.index');

            Route::patch('/peminjaman-ruang/{id}/setujui', [PeminjamanRuangController::class, 'approve'])
                ->name('peminjaman-ruang.approve');

            Route::patch('/peminjaman-ruang/{id}/tolak', [PeminjamanRuangController::class, 'reject'])
                ->name('peminjaman-ruang.reject');

        });


    /*
    |--------------------------------------------------------------------------
    | DASHBOARD DOSEN
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:dosen')->prefix('dosen')->name('dosen.')->group(function () {

        Route::get('/dashboard', fn () => view('dashboard.dosen'))
            ->name('dashboard');

    });


    /*
    |--------------------------------------------------------------------------
    | DASHBOARD MAHASISWA
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:mahasiswa')->prefix('mahasiswa')->name('mahasiswa.')->group(function () {

        Route::get('/dashboard', fn () => view('dashboard.mahasiswa'))
            ->name('dashboard');

    });

});
