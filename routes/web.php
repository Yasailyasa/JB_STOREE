<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// Route untuk halaman utama - selalu redirect ke login
Route::get('/', function () {
    return redirect('/login');
});

// Route untuk dashboard user - hanya bisa diakses jika sudah login dan role user
use App\Http\Controllers\UserDashboardController;
Route::get('/dashboard', [UserDashboardController::class, 'index'])->middleware(['auth', 'role:user'])->name('dashboard');

// Route untuk dashboard admin - hanya bisa diakses jika sudah login dan role admin
Route::get('/admin/dashboard', function () {
    return view('admin.dashboard');
})->middleware(['auth', 'role:admin'])->name('admin.dashboard');

// Route untuk halaman login - menampilkan form login
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
// Route untuk memproses login (POST request)
Route::post('/login', [AuthController::class, 'login']);
// Route untuk logout - hanya bisa diakses jika sudah login
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Route untuk produk - menggunakan resource route
use App\Http\Controllers\ProdukController;
Route::resource('produk', ProdukController::class)->middleware('auth');

// Route untuk admin - menggunakan resource route
use App\Http\Controllers\AdminController;
Route::resource('admin', AdminController::class)->middleware(['auth', 'role:admin']);

// Route untuk penjualan order - menggunakan resource route
use App\Http\Controllers\Penjualan_Order;
Route::resource('penjualan-order', Penjualan_Order::class)->middleware('auth');

// Route untuk detail penjualan - menggunakan resource route
use App\Http\Controllers\Detail_Penjualan;
Route::resource('detail-penjualan', Detail_Penjualan::class)->middleware('auth');

// Route untuk demo sidebar modern
Route::get('/sidebar-demo', function () {
    return view('layouts.sidebar-modern');
});

// Route untuk user - menggunakan resource route
use App\Http\Controllers\UserController;
Route::resource('user', UserController::class)->middleware(['auth', 'role:admin']);

// Route untuk notifikasi
use App\Http\Controllers\NotificationController;
Route::get('/notifications', [NotificationController::class, 'index'])->middleware('auth')->name('notifications.index');
Route::post('/notifications/{id}/mark-as-read', [NotificationController::class, 'markAsRead'])->middleware('auth')->name('notifications.markAsRead');
Route::post('/notifications/mark-all-as-read', [NotificationController::class, 'markAllAsRead'])->middleware('auth')->name('notifications.markAllAsRead');
