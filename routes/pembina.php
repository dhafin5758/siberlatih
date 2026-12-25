<?php

use App\Http\Controllers\Pembina\ActivityLogController;
use App\Http\Controllers\Pembina\CategoryController;
use App\Http\Controllers\Pembina\DashboardController;
use App\Http\Controllers\Pembina\MentorApprovalController;
use App\Http\Controllers\Pembina\ReportController;
use App\Http\Controllers\Pembina\StudentController;
use App\Http\Controllers\Siswa\LeaderboardController;
use Illuminate\Support\Facades\Route;

Route::prefix('pembina')
    ->name('pembina.')
    ->middleware(['auth', 'role:pembina'])
    ->group(function () {
        Route::get('/dashboard', DashboardController::class)->name('dashboard');
        Route::get('/leaderboard', LeaderboardController::class)->name('leaderboard');

        // DEV-04 (Faiq): CRUD Master Kategori
        Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
        Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
        Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
        Route::patch('/categories/{category}/toggle', [CategoryController::class, 'toggleActive'])->name('categories.toggle');
        Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');

        Route::get('/mentor', [MentorApprovalController::class, 'index'])->name('mentor.index');
        Route::get('/mentor/{mentorProfile}', [MentorApprovalController::class, 'show'])->name('mentor.show');
        Route::get('/mentor/{mentorProfile}/cv', [MentorApprovalController::class, 'downloadCv'])->name('mentor.cv');
        Route::patch('/mentor/{mentorProfile}/status', [MentorApprovalController::class, 'update'])->name('mentor.update');
        Route::get('/siswa', StudentController::class)->name('siswa.index');
        Route::get('/activity-logs', ActivityLogController::class)->name('activity-logs.index');

        // DEV-09 (Faiq): Modul Laporan & Ekspor PDF / Excel
        Route::prefix('laporan')->name('laporan.')->group(function () {
            Route::get('/progres-siswa', [ReportController::class, 'studentProgress'])->name('progres-siswa');
            Route::get('/aktivitas-mentor', [ReportController::class, 'mentorActivity'])->name('aktivitas-mentor');
            Route::get('/rekap-challenge', [ReportController::class, 'challengeRecap'])->name('rekap-challenge');
        });
    });
