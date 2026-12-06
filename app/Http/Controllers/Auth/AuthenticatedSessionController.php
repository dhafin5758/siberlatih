<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        $identifier = $request->validated('identifier');
        $user = filter_var($identifier, FILTER_VALIDATE_EMAIL)
            ? User::query()->where('email', $identifier)->first()
            : User::query()
                ->where('role', 'siswa')
                ->whereHas('studentProfile', fn ($query) => $query->where('nisn', $identifier))
                ->first();

        if ($user === null || ! Auth::attempt([
            'email' => $user->email,
            'password' => $request->validated('password'),
        ])) {
            throw ValidationException::withMessages([
                'identifier' => 'Email/NISN atau kata sandi tidak valid.',
            ]);
        }

        $request->session()->regenerate();

        return $this->redirectFor($user);
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('status', 'Anda berhasil keluar.');
    }

    private function redirectFor(User $user): RedirectResponse
    {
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
    }
}
