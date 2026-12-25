<?php

namespace App\Policies;

use App\Models\Solve;
use App\Models\User;
use App\Models\Writeup;

class WriteupPolicy
{
    public function view(User $user, Writeup $writeup): bool
    {
        return ($user->role === 'siswa' && $writeup->solve->user_id === $user->id)
            || $this->viewAny($user);
    }

    public function viewAny(User $user): bool
    {
        return $user->role === 'mentor' && $user->mentorProfile?->status === 'approved';
    }

    public function submit(User $user, Solve $solve): bool
    {
        return $user->role === 'siswa' && $solve->user_id === $user->id && ! $solve->writeup()->exists();
    }

    public function review(User $user, Writeup $writeup): bool
    {
        return $this->viewAny($user) && $writeup->status === 'submitted';
    }
}
