<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\MentorApplicationStatusController;
use App\Http\Controllers\Auth\RegisteredMentorController;
use App\Http\Controllers\Auth\RegisteredStudentController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->prefix('auth')->group(function (): void {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])
        ->middleware('throttle:login')
        ->name('login.store');

    Route::get('/register-siswa', [RegisteredStudentController::class, 'create'])->name('register.siswa');
    Route::post('/register-siswa', [RegisteredStudentController::class, 'store'])->name('register.siswa.store');

    Route::get('/register-mentor', [RegisteredMentorController::class, 'create'])->name('register.mentor');
    Route::post('/register-mentor', [RegisteredMentorController::class, 'store'])->name('register.mentor.store');
});

Route::post('/auth/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::prefix('mentor')->middleware(['auth', 'role:mentor'])->group(function (): void {
    Route::get('/status-pengajuan', [MentorApplicationStatusController::class, 'show'])
        ->name('mentor.status');
    Route::post('/status-pengajuan/re-submit', [MentorApplicationStatusController::class, 'resubmit'])
        ->name('mentor.status.resubmit');
});
