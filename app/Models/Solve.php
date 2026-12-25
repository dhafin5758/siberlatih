<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable(['user_id', 'challenge_id', 'solved_at', 'points_awarded'])]
class Solve extends Model
{
    use HasFactory;
    public $timestamps = false;

    protected function casts(): array
    {
        return [
            'solved_at' => 'datetime',
            'points_awarded' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function challenge(): BelongsTo
    {
        return $this->belongsTo(Challenge::class);
    }

    public function writeup(): HasOne
    {
        return $this->hasOne(Writeup::class);
    }
}
