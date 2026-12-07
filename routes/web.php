<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\NasabahController;
use App\Http\Controllers\KelompokController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;


/*
|--------------------------------------------------------------------------
| LOGIN
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');


/*
|--------------------------------------------------------------------------
| FORGOT PASSWORD
|--------------------------------------------------------------------------
*/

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

        /*
        |--------------------------------------------------------------------------
        | DASHBOARD
        |--------------------------------------------------------------------------
        */

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');


        /*
        |--------------------------------------------------------------------------
        | KELOLA USER
        |--------------------------------------------------------------------------
        */

        Route::resource('user', UserController::class)
            ->except(['show']);


        /*
        |--------------------------------------------------------------------------
        | DATA NASABAH
        |--------------------------------------------------------------------------
        */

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


        /*
        |--------------------------------------------------------------------------
        | DATA KELOMPOK
        |--------------------------------------------------------------------------
        */

        Route::resource('kelompok', KelompokController::class);


        /*
        |--------------------------------------------------------------------------
        | LAPORAN
        |--------------------------------------------------------------------------
        */

        Route::get('/laporan', [LaporanController::class, 'index'])
            ->name('laporan.index');

        Route::get('/laporan/{nasabah}', [LaporanController::class, 'show'])
            ->name('laporan.show');

        Route::get('/laporan-cetak', [LaporanController::class, 'print'])
            ->name('laporan.print');


        /*
        |--------------------------------------------------------------------------
        | PROFILE
        |--------------------------------------------------------------------------
        */
      
        Route::get('/profile', [ProfileController::class, 'edit'])
    ->name('profile');

    Route::put('/profile', [ProfileController::class, 'update'])
    ->name('profile.update');

        Route::get('/about', function () {
            return view('aboutus.index');
        })->name('about');
            });