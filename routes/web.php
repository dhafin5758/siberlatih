<?php

use Illuminate\Support\Facades\Route;

require __DIR__.'/auth.php';
require __DIR__.'/siswa.php';
require __DIR__.'/mentor.php';
require __DIR__.'/pembina.php';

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
