<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function studentProfile(): HasOne
    {
        return $this->hasOne(StudentProfile::class);
    }

    public function mentorProfile(): HasOne
    {
        return $this->hasOne(MentorProfile::class);
    }

    public function solves()
    {
        return $this->hasMany(Solve::class);
    }

    public function authoredMaterials()
    {
        return $this->hasMany(Material::class, 'author_id');
    }

    public function updatedMaterials()
    {
        return $this->hasMany(Material::class, 'updated_by');
    }

    public function authoredChallenges()
    {
        return $this->hasMany(Challenge::class, 'author_id');
    }

    public function updatedChallenges()
    {
        return $this->hasMany(Challenge::class, 'updated_by');
    }

    public function reviewedMentorProfiles()
    {
        return $this->hasMany(MentorProfile::class, 'reviewed_by');
    }

    public function reviewedWriteups()
    {
        return $this->hasMany(Writeup::class, 'reviewed_by');
    }

    public function activityLogs()
    {
        return $this->hasMany(ActivityLog::class);
    }
}
