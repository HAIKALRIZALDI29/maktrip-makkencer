<?php

use App\Http\Controllers\Panel\ArticleController;
use App\Http\Controllers\Panel\BookingController;
use App\Http\Controllers\Panel\CancellationController;
use App\Http\Controllers\Panel\DashboardController;
use App\Http\Controllers\Panel\ItemController;
use App\Http\Controllers\Panel\StaffLogController;
use App\Http\Controllers\Panel\UserController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:staff,admin'])
    ->prefix('panel')
    ->name('panel.')
    ->group(function () {

        // Dashboard (dapat diakses via /panel maupun /panel/dashboard)
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.view');

        // Items CRUD
        Route::resource('items', ItemController::class)->except(['show']);

        // Articles CRUD
        Route::resource('articles', ArticleController::class)->except(['show']);

        // Transaksi & Kondisi Pengembalian Alat
        Route::get('bookings', [BookingController::class, 'index'])->name('bookings.index');
        Route::get('bookings/{booking}', [BookingController::class, 'show'])->name('bookings.show');
        Route::patch('bookings/{booking}/items/{bookingItem}', [BookingController::class, 'updateItemCondition'])->name('bookings.items.update');
        Route::patch('bookings/{booking}/complete', [BookingController::class, 'complete'])->name('bookings.complete');

        // Pengajuan Pembatalan & Refund
        Route::get('cancellations', [CancellationController::class, 'index'])->name('cancellations.index');
        Route::patch('cancellations/{cancellation}/approve', [CancellationController::class, 'approve'])->name('cancellations.approve');
        Route::patch('cancellations/{cancellation}/reject', [CancellationController::class, 'reject'])->name('cancellations.reject');

        // Rute Khusus Admin
        Route::middleware('role:admin')->group(function () {
            Route::resource('users', UserController::class)->except(['show']);
            Route::get('logs', [StaffLogController::class, 'index'])->name('logs.index');
        });
    });
