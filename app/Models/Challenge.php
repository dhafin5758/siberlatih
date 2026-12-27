<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Builder;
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

    private const DIFFICULTY_SQL = "COALESCE(challenges.difficulty, CASE WHEN challenges.points <= 150 THEN 'easy' WHEN challenges.points <= 300 THEN 'medium' ELSE 'hard' END)";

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

    public function scopeLearningOrder(Builder $query): Builder
    {
        return $query->orderByRaw('CASE '.self::DIFFICULTY_SQL." WHEN 'easy' THEN 1 WHEN 'medium' THEN 2 ELSE 3 END")
            ->orderBy('challenges.points')
            ->orderBy('challenges.id');
    }

    public function scopeAtDifficulty(Builder $query, string $difficulty): Builder
    {
        return $query->whereRaw(self::DIFFICULTY_SQL.' = ?', [$difficulty]);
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
