<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Panel\DashboardController;
use App\Http\Controllers\Panel\ItemController;
use App\Http\Controllers\Panel\ArticleController;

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

        // Tahap 2 Placeholders
        Route::get('cancellations', function () {
            return view('panel.placeholder', ['title' => 'Pengajuan Pembatalan']);
        })->name('cancellations.index');

        Route::get('item-conditions', function () {
            return view('panel.placeholder', ['title' => 'Kondisi Alat']);
        })->name('item-conditions.index');

        Route::get('accounts', function () {
            return view('panel.placeholder', ['title' => 'Manajemen Akun']);
        })->name('accounts.index');

        Route::get('staff-logs', function () {
            return view('panel.placeholder', ['title' => 'Catatan Tindakan Staff']);
        })->name('staff-logs.index');
    });
