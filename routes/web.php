<?php

use App\Http\Controllers\Mentor\WriteupReviewController;
use App\Http\Controllers\Siswa\LeaderboardController;
use Illuminate\Support\Facades\Route;

require __DIR__.'/auth.php';
require __DIR__.'/siswa.php';

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $user = request()->user();
    $routeName = match ($user->role) {
        'siswa' => 'siswa.dashboard',
        'mentor' => $user->mentorProfile?->status === 'approved'
            ? 'mentor.dashboard'
            : 'mentor.status',
        'pembina' => 'pembina.dashboard',
        default => null,
    };

    abort_if($routeName === null, 403);

    return redirect()->route($routeName);
})->middleware('auth')->name('dashboard');

Route::prefix('mentor')->middleware(['auth', 'role:mentor', 'mentor.approved'])->group(function () {
    Route::get('/dashboard', function () {
        return view('mentor.dashboard');
    })->name('mentor.dashboard');
    Route::get('/challenges', function () {
        return view('mentor.challenges.index');
    });
    Route::get('/challenges/create', function () {
        return view('mentor.challenges.create');
    });
    Route::get('/materi', function () {
        return view('mentor.materi.index');
    });
    Route::get('/materi/create', function () {
        return view('mentor.materi.create');
    });
    Route::get('/leaderboard', LeaderboardController::class)->name('mentor.leaderboard');
    Route::get('/writeups', [WriteupReviewController::class, 'index'])->name('mentor.writeups.index');
    Route::get('/writeups/{writeup}', [WriteupReviewController::class, 'show'])->name('mentor.writeups.show');
    Route::patch('/writeups/{writeup}', [WriteupReviewController::class, 'update'])->name('mentor.writeups.update');
});

Route::prefix('pembina')->middleware(['auth', 'role:pembina'])->group(function () {
    Route::get('/leaderboard', LeaderboardController::class)->name('pembina.leaderboard');
    Route::get('/dashboard', function () {
        return view('pembina.dashboard');
    })->name('pembina.dashboard');
    Route::get('/mentor', function () {
        return view('pembina.mentor.index');
    });
    Route::get('/mentor/show', function () {
        return view('pembina.mentor.show');
    });
    Route::get('/siswa', function () {
        return view('pembina.siswa.index');
    });
    Route::get('/activity-logs', function () {
        return view('pembina.activity-logs.index');
    });
    Route::prefix('laporan')->group(function () {
        Route::get('/progres-siswa', function () {
            return view('pembina.laporan.progres-siswa');
        });
        Route::get('/aktivitas-mentor', function () {
            return view('pembina.laporan.aktivitas-mentor');
        });
        Route::get('/rekap-challenge', function () {
            return view('pembina.laporan.rekap-challenge');
        });
    });
});
