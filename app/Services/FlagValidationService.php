<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\Challenge;
use App\Models\Solve;
use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;

class FlagValidationService
{
    /**
     * Validasi flag exact-match case-sensitive, catat solve satu kali, dan perbarui skor siswa.
     *
     * @return array{success: bool, status: string, message: string, http_code: int, points_awarded?: int, total_points?: int, solved_at?: string}
     */
    public function submit(User $user, Challenge $challenge, string $submittedFlag): array
    {
        if ($challenge->status !== 'published') {
            return [
                'success' => false,
                'status' => 'unavailable',
                'message' => 'Challenge ini sedang tidak aktif atau sudah ditutup.',
                'http_code' => 403,
            ];
        }

        if ($this->hasSolved($user, $challenge)) {
            return [
                'success' => false,
                'status' => 'already_solved',
                'message' => 'Challenge ini sudah pernah Anda selesaikan sebelumnya.',
                'http_code' => 409,
            ];
        }

        $expectedFlag = (string) $challenge->flag_encrypted;

        if (! hash_equals($expectedFlag, $submittedFlag)) {
            return [
                'success' => false,
                'status' => 'wrong_flag',
                'message' => 'Flag salah. Periksa kembali format dan huruf besar/kecilnya.',
                'http_code' => 422,
            ];
        }

        try {
            $result = DB::transaction(function () use ($user, $challenge): array {
                $solvedAt = now();
                $pointsAwarded = (int) $challenge->points;

                Solve::query()->create([
                    'user_id' => $user->id,
                    'challenge_id' => $challenge->id,
                    'solved_at' => $solvedAt,
                    'points_awarded' => $pointsAwarded,
                ]);

                $profile = StudentProfile::query()
                    ->where('user_id', $user->id)
                    ->lockForUpdate()
                    ->first();

                $totalPoints = $pointsAwarded;
                if ($profile) {
                    $totalPoints = (int) $profile->total_points + $pointsAwarded;
                    $profile->update([
                        'total_points' => $totalPoints,
                        'last_solve_at' => $solvedAt,
                    ]);
                }

                ActivityLog::query()->create([
                    'user_id' => $user->id,
                    'action' => 'flag_solved',
                    'target_type' => Challenge::class,
                    'target_id' => $challenge->id,
                    'meta' => [
                        'challenge_title' => $challenge->title,
                        'points_awarded' => $pointsAwarded,
                    ],
                    'created_at' => $solvedAt,
                ]);

                return [
                    'success' => true,
                    'status' => 'solved',
                    'message' => "Flag benar! Anda memperoleh +{$pointsAwarded} PTS.",
                    'http_code' => 200,
                    'points_awarded' => $pointsAwarded,
                    'total_points' => $totalPoints,
                    'solved_at' => $solvedAt->format('d M Y H:i'),
                ];
            });

            return $result;
        } catch (UniqueConstraintViolationException) {
            return [
                'success' => false,
                'status' => 'already_solved',
                'message' => 'Challenge ini sudah pernah Anda selesaikan sebelumnya.',
                'http_code' => 409,
            ];
        }
    }

    private function hasSolved(User $user, Challenge $challenge): bool
    {
        return Solve::query()
            ->where('user_id', $user->id)
            ->where('challenge_id', $challenge->id)
            ->exists();
    }
}
