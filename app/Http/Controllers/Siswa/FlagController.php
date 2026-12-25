<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Challenge;
use App\Services\FlagValidationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;

class FlagController extends Controller
{
    private const MAX_ATTEMPTS_PER_MINUTE = 10;

    public function __construct(
        private readonly FlagValidationService $flagValidationService
    ) {}

    public function store(Request $request, Challenge $challenge): JsonResponse
    {
        $user = $request->user();
        $rateLimitKey = sprintf('flag-submit:%d:%d', $user->id, $challenge->id);

        if ($challenge->status !== 'published') {
            return response()->json(['success' => false, 'status' => 'unavailable', 'message' => 'Challenge ini sedang tidak aktif.'], 403);
        }

        if ($user->solves()->where('challenge_id', $challenge->id)->exists()) {
            return response()->json(['success' => false, 'status' => 'already_solved', 'message' => 'Challenge ini sudah pernah Anda selesaikan sebelumnya.'], 409);
        }

        if (RateLimiter::tooManyAttempts($rateLimitKey, self::MAX_ATTEMPTS_PER_MINUTE)) {
            $retryAfter = RateLimiter::availableIn($rateLimitKey);

            return response()->json([
                'success' => false,
                'status' => 'rate_limited',
                'message' => "Terlalu banyak percobaan pengiriman flag. Coba lagi dalam {$retryAfter} detik.",
                'retry_after' => $retryAfter,
            ], 429)->header('Retry-After', (string) $retryAfter);
        }

        $validated = $request->validate([
            'flag' => ['required', 'string', 'max:500'],
        ]);

        RateLimiter::hit($rateLimitKey, 60);

        $result = $this->flagValidationService->submit($user, $challenge, $validated['flag']);
        $httpCode = $result['http_code'];
        unset($result['http_code']);

        return response()->json($result, $httpCode);
    }
}
