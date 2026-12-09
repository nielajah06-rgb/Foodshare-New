<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\CsController;
use App\Http\Controllers\MitraController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

// Katalog & Detail Restoran (Publik)
Route::get('/', [CatalogController::class, 'index'])->name('home');
Route::get('/resto/{restaurant:slug}', [CatalogController::class, 'show'])->name('resto.show');

// Autentikasi Umum
Route::get('/login', fn () => redirect()->route('home')
    ->with('error', 'Silakan masuk sebagai Pembeli terlebih dahulu.')
    ->with('open_modal', 'login'))->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Keranjang Belanja (Session-based, mendukung multi-restoran terpisah)
Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index');
Route::post('/keranjang/tambah', [CartController::class, 'add'])->name('cart.add');
Route::patch('/keranjang/{menuItem}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/keranjang/{menuItem}', [CartController::class, 'remove'])->name('cart.remove');

// Bantuan CS
Route::post('/cs', [CsController::class, 'store'])->name('cs.store');

// Pembeli (Konsumen)
Route::middleware(['auth', 'role:Konsumen'])->group(function () {
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::get('/pesanan/sukses/{checkoutGroupId}', [CheckoutController::class, 'success'])->name('orders.success');
    Route::get('/pesanan', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/pesanan/{order}/qr.svg', [OrderController::class, 'qrSvg'])->name('orders.qr');
    Route::post('/pesanan/{order}/review', [OrderController::class, 'storeReview'])->name('orders.review');
});

// Mitra Restoran
Route::middleware(['auth', 'role:Restoran'])->prefix('mitra')->name('mitra.')->group(function () {
    Route::get('/dashboard', [MitraController::class, 'dashboard'])->name('dashboard');
    Route::post('/verifikasi', [MitraController::class, 'verifyVoucher'])->name('verify');
    Route::post('/pesanan/{order}/konfirmasi-cash', [MitraController::class, 'confirmCash'])->name('orders.confirm-cash');
    Route::post('/menu', [MitraController::class, 'storeMenu'])->name('menu.store');
    Route::put('/menu/{menuItem}', [MitraController::class, 'updateMenu'])->name('menu.update');
    Route::delete('/menu/{menuItem}', [MitraController::class, 'destroyMenu'])->name('menu.destroy');
    Route::put('/profil', [MitraController::class, 'updateProfile'])->name('profile.update');
});

// Portal Admin
Route::get('/admin/login', [AuthController::class, 'adminLoginForm'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'adminLogin'])->name('admin.login.post');

Route::middleware(['auth', 'role:Admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::delete('/users/{user}', [AdminController::class, 'deleteUser'])->name('users.delete');
    Route::post('/restaurants/{restaurant}/blacklist', [AdminController::class, 'toggleBlacklist'])->name('restaurants.blacklist');
    Route::delete('/reviews/{review}', [AdminController::class, 'deleteReview'])->name('reviews.delete');
    Route::post('/cs/{report}/toggle', [AdminController::class, 'toggleCs'])->name('cs.toggle');
    Route::delete('/cs/{report}', [AdminController::class, 'deleteCs'])->name('cs.delete');
});
