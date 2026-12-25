<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['category_id', 'author_id', 'updated_by', 'title', 'description', 'points', 'flag_encrypted', 'attachment_path', 'difficulty', 'external_url', 'status'])]
#[Hidden(['flag_encrypted'])]
class Challenge extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'points' => 'integer',
            'flag_encrypted' => 'encrypted',
        ];
    }

    public function difficultyLabel(): string
    {
        return ucfirst($this->difficulty ?? match (true) {
            $this->points <= 150 => 'easy',
            $this->points <= 300 => 'medium',
            default => 'hard',
        });
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function editor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function materials(): BelongsToMany
    {
        return $this->belongsToMany(Material::class, 'challenge_material');
    }

    public function solves(): HasMany
    {
        return $this->hasMany(Solve::class);
    }
}
