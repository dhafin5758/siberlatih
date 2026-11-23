<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::prefix('auth')->group(function () {
    Route::get('/login', function () {
        return view('auth.login');
    });
    Route::get('/register-siswa', function () {
        return view('auth.register-siswa');
    });
    Route::get('/register-mentor', function () {
        return view('auth.register-mentor');
    });
});

Route::prefix('siswa')->group(function () {
    Route::get('/dashboard', function () {
        return view('siswa.dashboard');
    });
    Route::get('/materi', function () {
        return view('siswa.materi.index');
    });
    Route::get('/materi/show', function () {
        return view('siswa.materi.show');
    });
    Route::get('/challenges', function () {
        return view('siswa.challenges.index');
    });
    Route::get('/challenges/show', function () {
        return view('siswa.challenges.show');
    });
    Route::get('/leaderboard', function () {
        return view('siswa.leaderboard');
    });
});

Route::prefix('mentor')->group(function () {
    Route::get('/dashboard', function () {
        return view('mentor.dashboard');
    });
    Route::get('/status-pengajuan', function () {
        return view('mentor.status-pengajuan');
    });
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
    Route::get('/writeups', function () {
        return view('mentor.writeups.index');
    });
    Route::get('/writeups/show', function () {
        return view('mentor.writeups.show');
    });
});

Route::prefix('pembina')->group(function () {
    Route::get('/dashboard', function () {
        return view('pembina.dashboard');
    });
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
