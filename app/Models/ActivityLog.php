<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

#[Fillable(['user_id', 'action', 'target_type', 'target_id', 'meta', 'created_at'])]
class ActivityLog extends Model
{
    use HasFactory;

    public const ACTION_LABELS = [
        'mentor_approved' => 'menyetujui pengajuan mentor',
        'mentor_rejected' => 'menolak pengajuan mentor',
        'mentor_deactivated' => 'menonaktifkan mentor',
        'challenge_created' => 'membuat challenge',
        'challenge_updated' => 'memperbarui challenge',
        'challenge_published' => 'mempublikasikan challenge',
        'challenge_hidden' => 'menyembunyikan challenge',
        'challenge_unhidden' => 'menampilkan kembali challenge',
        'challenge_closed' => 'menutup challenge',
        'flag_solved' => 'menyelesaikan challenge',
        'material_created' => 'membuat materi',
        'material_updated' => 'memperbarui materi',
        'material_published' => 'mempublikasikan materi',
        'material_hidden' => 'menyembunyikan materi',
        'material_unhidden' => 'menampilkan kembali materi',
        'category_created' => 'membuat kategori',
        'category_updated' => 'memperbarui kategori',
        'category_activated' => 'mengaktifkan kategori',
        'category_deactivated' => 'menonaktifkan kategori',
        'category_deleted' => 'menghapus kategori',
        'writeup_submitted' => 'mengirim write-up',
        'writeup_reviewed' => 'menilai write-up',
    ];

    public $timestamps = false;

    protected function casts(): array
    {
        return [
            'meta' => 'array',
            'created_at' => 'datetime',
        ];
    }

    public function actionLabel(): string
    {
        return self::ACTION_LABELS[$this->action] ?? str_replace('_', ' ', $this->action);
    }

    public function targetLabel(): ?string
    {
        $name = $this->meta['title'] ?? $this->meta['challenge_title'] ?? $this->meta['name'] ?? null;

        return is_string($name) ? $name : null;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function target(): MorphTo
    {
        return $this->morphTo(__FUNCTION__, 'target_type', 'target_id');
    }
}
