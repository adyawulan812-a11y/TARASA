<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\NasabahController;
use App\Http\Controllers\PengajuanController;
use App\Http\Controllers\PencairanController;
use App\Http\Controllers\PengembalianController;
use App\Http\Controllers\RiwayatController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AngsuranController;
use App\Http\Controllers\KelompokController;



/*
|--------------------------------------------------------------------------
| LOGIN
|--------------------------------------------------------------------------
*/

Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');

    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])
    ->name('password.request');

Route::post('/forgot-password', [AuthController::class, 'updateForgotPassword'])
    ->name('password.update');


    /*
|--------------------------------------------------------------------------
| LOGOUT
|--------------------------------------------------------------------------
*/

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');

/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');
  Route::resource('user', UserController::class)
            ->except(['show']);

            Route::get('/nasabah/import', function () {
    return view('nasabah.import');
})->name('nasabah.import.form');

Route::post('/nasabah/import', [NasabahController::class, 'import'])
    ->name('nasabah.import');

    Route::post('/nasabah/import-jumlah-pengajuan', [NasabahController::class, 'importJumlahPengajuan'])
    ->name('nasabah.importJumlahPengajuan');

    Route::get('/nasabah/sinkronisasi-kelompok', [NasabahController::class, 'sinkronisasiKelompok'])
    ->name('nasabah.sinkronisasi.kelompok');
        Route::resource('nasabah', NasabahController::class);

        Route::resource('pengajuan', PengajuanController::class);
        Route::post(
    '/pengajuan/import',
    [PengajuanController::class, 'import']
)->name('pengajuan.import');

        Route::resource('pencairan', PencairanController::class);

        // Route::resource('pengembalian', PengembalianController::class);

        Route::get('/riwayat', [RiwayatController::class, 'index'])
            ->name('riwayat.index');

        Route::get('/riwayat/{nasabah}', [RiwayatController::class, 'show'])
            ->name('riwayat.show');

        Route::get('/laporan', [LaporanController::class, 'index'])
            ->name('laporan.index');

        Route::get('/laporan/{nasabah}', [LaporanController::class, 'show'])
            ->name('laporan.show');

        Route::get('/laporan-cetak', [LaporanController::class, 'print'])
            ->name('laporan.print');

         Route::get('/profile', [ProfileController::class, 'index'])
            ->name('profile');

        Route::put('/profile', [ProfileController::class, 'update'])
            ->name('profile.update');
            
       Route::resource('kelompok', KelompokController::class);

        Route::get('/angsuran/{pencairan_id}', [AngsuranController::class, 'index'])
    ->name('angsuran.index');
Route::get('/angsuran/{id}/edit', [AngsuranController::class, 'edit'])
    ->name('angsuran.edit');

Route::put('/angsuran/{id}', [AngsuranController::class, 'update'])
    ->name('angsuran.update');

    Route::post('/angsuran/{pencairan_id}/generate', [AngsuranController::class, 'generate'])
    ->name('angsuran.generate');

    Route::post('/angsuran/bayar/{id}', [AngsuranController::class, 'bayar'])
    ->name('angsuran.bayar');

    Route::get('/angsuran/{pencairan_id}', [AngsuranController::class, 'index'])
    ->name('angsuran.index');

Route::post('/angsuran/{pencairan_id}/generate', [AngsuranController::class, 'generate'])
    ->name('angsuran.generate');

Route::post('/angsuran/bayar/{id}', [AngsuranController::class, 'bayar'])
    ->name('angsuran.bayar');
    });