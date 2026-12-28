<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PeminjamanRuangController;

use App\Http\Controllers\Admin\ProgramStudiController;
use App\Http\Controllers\Admin\PeriodeAkademikController;
use App\Http\Controllers\Admin\MasterDataController;
use App\Http\Controllers\Admin\JadwalController;
use App\Http\Controllers\Admin\ModeSimulasiController;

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

            Route::get('/mode-simulasi', [ModeSimulasiController::class, 'index'])
                ->name('mode-simulasi.index');

            Route::post('/mode-simulasi/aktifkan', [ModeSimulasiController::class, 'activate'])
                ->name('mode-simulasi.aktifkan');

            Route::post('/mode-simulasi/keluar', [ModeSimulasiController::class, 'exit'])
                ->name('mode-simulasi.keluar');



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

            Route::resource('jadwal', JadwalController::class);

            Route::get('/pembayaran', [\App\Http\Controllers\Admin\PembayaranAdminController::class, 'index'])
                ->name('pembayaran.index');

            Route::post('/pembayaran/tagihan', [\App\Http\Controllers\Admin\PembayaranAdminController::class, 'storeTagihan'])
                ->name('pembayaran.tagihan.store');

            Route::patch('/pembayaran/{id}/setujui', [\App\Http\Controllers\Admin\PembayaranAdminController::class, 'setujui'])
                ->name('pembayaran.setujui');

            Route::patch('/pembayaran/{id}/tolak', [\App\Http\Controllers\Admin\PembayaranAdminController::class, 'tolak'])
                ->name('pembayaran.tolak');
        });

    /*
    |--------------------------------------------------------------------------
    | Dosen
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:dosen')->prefix('dosen')->name('dosen.')->group(function () {
        Route::get('/dashboard', fn () => view('dashboard.dosen'))->name('dashboard');

        Route::get('/jadwal', [\App\Http\Controllers\Dosen\JadwalDosenController::class, 'index'])
            ->name('jadwal.index');

        Route::get('/mahasiswa-bimbingan', [\App\Http\Controllers\Dosen\MahasiswaBimbinganController::class, 'index'])
            ->name('mahasiswa-bimbingan.index');


        Route::get('/frs', [\App\Http\Controllers\Dosen\FrsDosenController::class, 'index'])
            ->name('frs.index');

        Route::patch('/frs/{id}/setujui', [\App\Http\Controllers\Dosen\FrsDosenController::class, 'setujui'])
            ->name('frs.setujui');

        Route::patch('/frs/{id}/tolak', [\App\Http\Controllers\Dosen\FrsDosenController::class, 'tolak'])
            ->name('frs.tolak');
    });

    /*
    |--------------------------------------------------------------------------
    | Mahasiswa
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:mahasiswa')->prefix('mahasiswa')->name('mahasiswa.')->group(function () {
        Route::get('/dashboard', fn () => view('dashboard.mahasiswa'))->name('dashboard');

        Route::get('/jadwal', [\App\Http\Controllers\Mahasiswa\JadwalMahasiswaController::class, 'index'])
            ->name('jadwal.index');
        Route::get('/frs', [\App\Http\Controllers\Mahasiswa\FrsMahasiswaController::class, 'index'])
            ->name('frs.index');

        Route::post('/frs', [\App\Http\Controllers\Mahasiswa\FrsMahasiswaController::class, 'store'])
            ->name('frs.store');

        Route::get('/pembayaran', [\App\Http\Controllers\Mahasiswa\PembayaranMahasiswaController::class, 'index'])
            ->name('pembayaran.index');

        Route::post('/pembayaran/{id}', [\App\Http\Controllers\Mahasiswa\PembayaranMahasiswaController::class, 'store'])
            ->name('pembayaran.store');
    });
}); 
/*
|--------------------------------------------------------------------------
| Modul Kelas Pengganti, Bimbingan, Audit Log, dan Generator
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/kelas-pengganti', [\App\Http\Controllers\Admin\KelasPenggantiController::class, 'index'])
            ->name('kelas-pengganti.index');

        Route::patch('/kelas-pengganti/{kelasPengganti}/setujui', [\App\Http\Controllers\Admin\KelasPenggantiController::class, 'approve'])
            ->name('kelas-pengganti.approve');

        Route::patch('/kelas-pengganti/{kelasPengganti}/tolak', [\App\Http\Controllers\Admin\KelasPenggantiController::class, 'reject'])
            ->name('kelas-pengganti.reject');

        Route::get('/audit-log', [\App\Http\Controllers\Admin\AuditLogController::class, 'index'])
            ->name('audit-log.index');

        Route::get('/generator-jadwal', [\App\Http\Controllers\Admin\GeneratorJadwalController::class, 'index'])
            ->name('generator-jadwal.index');

        Route::post('/generator-jadwal', [\App\Http\Controllers\Admin\GeneratorJadwalController::class, 'run'])
            ->name('generator-jadwal.run');
    });

    Route::middleware('role:dosen')->prefix('dosen')->name('dosen.')->group(function () {
        Route::get('/kelas-pengganti', [\App\Http\Controllers\Dosen\KelasPenggantiController::class, 'index'])
            ->name('kelas-pengganti.index');

        Route::post('/kelas-pengganti', [\App\Http\Controllers\Dosen\KelasPenggantiController::class, 'store'])
            ->name('kelas-pengganti.store');

        Route::delete('/kelas-pengganti/{kelasPengganti}', [\App\Http\Controllers\Dosen\KelasPenggantiController::class, 'cancel'])
            ->name('kelas-pengganti.cancel');

        Route::get('/bimbingan', [\App\Http\Controllers\Dosen\BimbinganController::class, 'index'])
            ->name('bimbingan.index');

        Route::patch('/bimbingan/{bimbingan}', [\App\Http\Controllers\Dosen\BimbinganController::class, 'update'])
            ->name('bimbingan.update');
    });

    Route::middleware('role:mahasiswa')->prefix('mahasiswa')->name('mahasiswa.')->group(function () {
        Route::get('/bimbingan', [\App\Http\Controllers\Mahasiswa\BimbinganController::class, 'index'])
            ->name('bimbingan.index');

        Route::post('/bimbingan', [\App\Http\Controllers\Mahasiswa\BimbinganController::class, 'store'])
            ->name('bimbingan.store');

        Route::delete('/bimbingan/{bimbingan}', [\App\Http\Controllers\Mahasiswa\BimbinganController::class, 'cancel'])
            ->name('bimbingan.cancel');
    });
});


