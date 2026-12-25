<?php

namespace Tests\Unit;

use App\Models\Challenge;
use App\Models\User;
use App\Services\FlagValidationService;
use PHPUnit\Framework\TestCase;

class FlagValidationServiceUnitTest extends TestCase
{
    public function test_submit_rejects_unpublished_challenge_without_database(): void
    {
        $service = new FlagValidationService();

        $user = new User();
        $user->id = 1;

        $challenge = new Challenge();
        $challenge->id = 10;
        $challenge->status = 'draft';

        $result = $service->submit($user, $challenge, 'CTF{anything}');

        $this->assertFalse($result['success']);
        $this->assertSame('unavailable', $result['status']);
        $this->assertSame(403, $result['http_code']);
    }
}
