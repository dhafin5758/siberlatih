<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterMentorRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Throwable;

class RegisteredMentorController extends Controller
{
    public function create(): View
    {
        return view('auth.register-mentor');
    }

    public function store(RegisterMentorRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $cvPath = $request->file('cv_file')->store('mentor-cvs', 'local');

        if ($cvPath === false) {
            return back()->withInput()->withErrors([
                'cv_file' => 'CV tidak dapat disimpan. Silakan coba lagi.',
            ]);
        }

        try {
            $user = DB::transaction(function () use ($data, $cvPath): User {
                $user = User::query()->create([
                    'name' => $data['name'],
                    'email' => $data['email'],
                    'password' => $data['password'],
                    'role' => 'mentor',
                ]);

                $user->mentorProfile()->create([
                    'mentor_type' => $data['mentor_type'],
                    'status' => 'pending',
                    'cv_path' => $cvPath,
                ]);

                return $user;
            });
        } catch (Throwable $exception) {
            Storage::disk('local')->delete($cvPath);

            throw $exception;
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('mentor.status')->with(
            'status',
            'Pengajuan mentor berhasil dikirim dan menunggu verifikasi Pembina.'
        );
    }
}
