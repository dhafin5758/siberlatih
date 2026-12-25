<?php

use App\Http\Controllers\Mentor\ChallengeController;
use App\Http\Controllers\Mentor\DashboardController;
use App\Http\Controllers\Mentor\MateriController;
use App\Http\Controllers\Mentor\WriteupReviewController;
use App\Http\Controllers\Siswa\LeaderboardController;
use App\Http\Controllers\Pembina\ReportController;
use Illuminate\Support\Facades\Route;

Route::prefix('mentor')
    ->name('mentor.')
    ->middleware(['auth', 'role:mentor', 'mentor.approved'])
    ->group(function () {
        Route::get('/dashboard', DashboardController::class)->name('dashboard');

        // DEV-04 (Faiq): CRUD Modul Materi & Kolaborasi Mentor
        Route::get('/materi', [MateriController::class, 'index'])->name('materi.index');
        Route::get('/materi/create', [MateriController::class, 'create'])->name('materi.create');
        Route::post('/materi', [MateriController::class, 'store'])->name('materi.store');
        Route::get('/materi/{material}/edit', [MateriController::class, 'edit'])->name('materi.edit');
        Route::put('/materi/{material}', [MateriController::class, 'update'])->name('materi.update');
        Route::patch('/materi/{material}/toggle-hide', [MateriController::class, 'toggleHide'])->name('materi.toggle-hide');

        // DEV-04 (Faiq): CRUD Challenge & Kolaborasi Mentor
        Route::get('/challenges', [ChallengeController::class, 'index'])->name('challenges.index');
        Route::get('/challenges/create', [ChallengeController::class, 'create'])->name('challenges.create');
        Route::post('/challenges', [ChallengeController::class, 'store'])->name('challenges.store');
        Route::get('/challenges/{challenge}/edit', [ChallengeController::class, 'edit'])->name('challenges.edit');
        Route::put('/challenges/{challenge}', [ChallengeController::class, 'update'])->name('challenges.update');
        Route::patch('/challenges/{challenge}/toggle-hide', [ChallengeController::class, 'toggleHide'])->name('challenges.toggle-hide');
        Route::patch('/challenges/{challenge}/close', [ChallengeController::class, 'close'])->name('challenges.close');

        Route::get('/leaderboard', LeaderboardController::class)->name('leaderboard');
        Route::get('/writeups', [WriteupReviewController::class, 'index'])->name('writeups.index');
        Route::get('/writeups/{writeup}', [WriteupReviewController::class, 'show'])->name('writeups.show');
        Route::patch('/writeups/{writeup}', [WriteupReviewController::class, 'update'])->name('writeups.update');
        Route::get('/laporan/rekap-challenge', [ReportController::class, 'challengeRecap'])->name('laporan.rekap-challenge');
    });
