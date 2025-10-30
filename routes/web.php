<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductAdminController;
use App\Http\Controllers\Admin\OrderAdminController;
use App\Http\Controllers\Admin\UserAdminController;
use App\Http\Controllers\AuthController;

/*
|--------------------------------------------------------------------------
| Web Routes Sweetella 🍰
|--------------------------------------------------------------------------
| Semua rute website e-commerce Sweetella ada di sini.
| Warna dominan pink soft, tampilan manis, fungsi lengkap 
*/

Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

Route::get('/logout', [AuthController::class, 'logout'])->name('logout');


// Setelah login, masuk ke halaman utama (misal HomeController)
Route::get('/home', [HomeController::class, 'index'])->middleware('auth');


// ===========================
// 🍪 HALAMAN USER (pelanggan)
// ===========================
Route::get('/', [HomeController::class, 'index'])->name('home');

// Produk
Route::get('/produk', [ProductController::class, 'index'])->name('produk.index');
Route::get('/produk/{id}', [ProductController::class, 'show'])->name('produk.show');

// Pesanan & Checkout
Route::middleware(['auth'])->group(function() {
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout/proses', [CheckoutController::class, 'store'])->name('checkout.store');

    Route::get('/pesanan', [OrderController::class, 'index'])->name('pesanan.index');
    Route::get('/pesanan/{id}', [OrderController::class, 'show'])->name('pesanan.show');

    // Profil & Riwayat
    Route::get('/profil', [UserController::class, 'profile'])->name('user.profile');
    Route::post('/profil/update', [UserController::class, 'updateProfile'])->name('user.updateProfile');
    Route::get('/riwayat', [UserController::class, 'orderHistory'])->name('user.riwayat');
});

// ===========================
//  HALAMAN ADMIN
// ===========================
Route::prefix('admin')->middleware(['auth', 'isAdmin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

    // CRUD Produk
    Route::resource('/produk', ProductAdminController::class, ['as' => 'admin']);

    // Manajemen Pesanan
    Route::get('/pesanan', [OrderAdminController::class, 'index'])->name('admin.pesanan.index');
    Route::get('/pesanan/{id}', [OrderAdminController::class, 'show'])->name('admin.pesanan.show');
    Route::post('/pesanan/{id}/status', [OrderAdminController::class, 'updateStatus'])->name('admin.pesanan.updateStatus');

    // Kelola User
    Route::get('/user', [UserAdminController::class, 'index'])->name('admin.user.index');
    Route::delete('/user/{id}', [UserAdminController::class, 'destroy'])->name('admin.user.destroy');
});
