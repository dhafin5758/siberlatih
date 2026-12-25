<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['solve_id', 'content', 'status', 'feedback', 'reviewed_by', 'reviewed_at'])]
class Writeup extends Model
{
    use HasFactory;

    protected $primaryKey = 'solve_id';

    public $incrementing = false;

    protected function casts(): array
    {
        return [
            'status' => 'string',
            'reviewed_at' => 'datetime',
        ];
    }

    public function solve(): BelongsTo
    {
        return $this->belongsTo(Solve::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}
