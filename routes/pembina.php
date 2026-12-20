<?php

use App\Http\Controllers\Pembina\CategoryController;
use App\Http\Controllers\Pembina\DashboardController;
use Illuminate\Support\Facades\Route;

Route::prefix('pembina')
    ->name('pembina.')
    ->middleware(['auth', 'role:pembina'])
    ->group(function () {
        Route::get('/dashboard', DashboardController::class)->name('dashboard');

        // DEV-04 (Faiq): CRUD Master Kategori
        Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
        Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
        Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
        Route::patch('/categories/{category}/toggle', [CategoryController::class, 'toggleActive'])->name('categories.toggle');
        Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');

        // Stub DEV-08 (Dzia): Panel Tata Kelola Pembina
        Route::get('/mentor', function () {
            return view('pembina.mentor.index');
        })->name('mentor.index');
        Route::get('/mentor/show', function () {
            return view('pembina.mentor.show');
        })->name('mentor.show');
        Route::get('/siswa', function () {
            return view('pembina.siswa.index');
        })->name('siswa.index');
        Route::get('/activity-logs', function () {
            return view('pembina.activity-logs.index');
        })->name('activity-logs.index');

        // Stub DEV-09 (Faiq): Modul Laporan
        Route::prefix('laporan')->name('laporan.')->group(function () {
            Route::get('/progres-siswa', function () {
                return view('pembina.laporan.progres-siswa');
            })->name('progres-siswa');
            Route::get('/aktivitas-mentor', function () {
                return view('pembina.laporan.aktivitas-mentor');
            })->name('aktivitas-mentor');
            Route::get('/rekap-challenge', function () {
                return view('pembina.laporan.rekap-challenge');
            })->name('rekap-challenge');
        });
    });
