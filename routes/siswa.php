<?php

use App\Http\Controllers\Siswa\ChallengeController;
use App\Http\Controllers\Siswa\DashboardController;
use App\Http\Controllers\Siswa\FlagController;
use App\Http\Controllers\Siswa\LeaderboardController;
use App\Http\Controllers\Siswa\MateriController;
use App\Http\Controllers\Siswa\WriteupController;
use Illuminate\Support\Facades\Route;

Route::prefix('siswa')->middleware(['auth', 'role:siswa'])->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('siswa.dashboard');

    Route::get('/materi', [MateriController::class, 'index'])->name('siswa.materi.index');
    Route::get('/materi/{material}', [MateriController::class, 'show'])->name('siswa.materi.show');

    Route::get('/challenges', [ChallengeController::class, 'index'])->name('siswa.challenges.index');
    Route::get('/challenges/{challenge}', [ChallengeController::class, 'show'])->name('siswa.challenges.show');
    Route::get('/challenges/{challenge}/download', [ChallengeController::class, 'download'])->name('siswa.challenges.download');
    Route::post('/challenges/{challenge}/submit-flag', [FlagController::class, 'store'])->name('siswa.challenges.submit-flag');

    Route::get('/leaderboard', LeaderboardController::class)->name('siswa.leaderboard');
    Route::get('/writeups', [WriteupController::class, 'index'])->name('siswa.writeups.index');
    Route::get('/writeups/{writeup}', [WriteupController::class, 'show'])->name('siswa.writeups.show');
    Route::post('/challenges/{challenge}/writeup', [WriteupController::class, 'store'])->name('siswa.writeups.store');
});
