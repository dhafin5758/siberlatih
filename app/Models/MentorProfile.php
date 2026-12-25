<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['user_id', 'mentor_type', 'status', 'cv_path', 'rejection_reason', 'reviewed_by', 'reviewed_at'])]
class MentorProfile extends Model
{
    use HasFactory;

    public const STATUS_LABELS = [
        'pending' => 'Menunggu verifikasi',
        'approved' => 'Aktif',
        'rejected' => 'Ditolak',
        'inactive' => 'Nonaktif',
    ];

    protected $primaryKey = 'user_id';

    public $incrementing = false;

    protected function casts(): array
    {
        return [
            'reviewed_at' => 'datetime',
        ];
    }

    public function reviewVersion(): string
    {
        return hash('sha256', (string) $this->cv_path);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}
