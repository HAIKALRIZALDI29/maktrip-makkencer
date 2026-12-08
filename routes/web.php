<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Front\HomeController;
use App\Http\Controllers\Front\CatalogController;
use App\Http\Controllers\Front\ArticleController;
use App\Http\Controllers\Front\AuthController;
use App\Http\Controllers\Front\ProfileController;
use App\Http\Controllers\Front\BookingController;
use App\Http\Controllers\Front\CheckinController;
use App\Http\Controllers\Front\CancellationController;

// ─── PUBLIC FRONT ROUTES ─────────────────────────────────────────────────────

Route::get('/', [HomeController::class, 'index'])->name('home');

// Catalog
Route::get('/catalog', [CatalogController::class, 'index'])->name('catalog.index');

// Articles
Route::get('/articles', [ArticleController::class, 'index'])->name('articles.index');
Route::get('/articles/{slug}', [ArticleController::class, 'show'])->name('articles.show');

// Auth
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Profile (protected)
Route::middleware('auth')->prefix('profile')->name('profile.')->group(function () {
    Route::get('/', [ProfileController::class, 'index'])->name('index');
    Route::put('/', [ProfileController::class, 'update'])->name('update');
    Route::post('/cancellations', [CancellationController::class, 'store'])->name('cancellations.store');
});

// Booking: keranjang multi-item & checkout (wajib login)
Route::middleware('auth')->prefix('booking')->name('booking.')->group(function () {
    Route::get('/', [BookingController::class, 'index'])->name('index');
    Route::get('/pesan/{item}', [BookingController::class, 'pesan'])->name('pesan');
    Route::post('/cart/add', [BookingController::class, 'addToCart'])->name('cart.add');
    Route::post('/cart', [BookingController::class, 'addToCart'])->name('cart.add.legacy');
    Route::patch('/cart/{itemId}', [BookingController::class, 'updateCart'])->whereNumber('itemId')->name('cart.update');
    Route::delete('/cart/{itemId}', [BookingController::class, 'removeFromCart'])->whereNumber('itemId')->name('cart.remove');
    Route::post('/checkout', [BookingController::class, 'store'])->name('checkout');
    Route::post('/', [BookingController::class, 'store'])->name('store');
    Route::get('/sukses', [BookingController::class, 'success'])->name('success');
});

// Cek booking & digital pickup pass
Route::get('/checkin', [CheckinController::class, 'index'])->name('checkin.index');
Route::post('/checkin', [CheckinController::class, 'search'])->middleware('throttle:20,1')->name('checkin.search');
Route::get('/cek-booking', [CheckinController::class, 'index'])->name('checkin.cek');
Route::post('/cek-booking', [CheckinController::class, 'search'])->middleware('throttle:20,1')->name('checkin.cek.search');

// ─── PANEL ROUTES ─────────────────────────────────────────────────────────────
require __DIR__.'/panel.php';
