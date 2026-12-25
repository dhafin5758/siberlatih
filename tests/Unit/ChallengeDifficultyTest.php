<?php

namespace Tests\Unit;

use App\Models\Challenge;
use PHPUnit\Framework\TestCase;

class ChallengeDifficultyTest extends TestCase
{
    public function test_difficulty_uses_point_boundaries_and_explicit_override(): void
    {
        $challenge = new Challenge;
        $challenge->points = 150;
        $this->assertSame('Easy', $challenge->difficultyLabel());
        $challenge->points = 151;
        $this->assertSame('Medium', $challenge->difficultyLabel());
        $challenge->points = 300;
        $this->assertSame('Medium', $challenge->difficultyLabel());
        $challenge->points = 301;
        $this->assertSame('Hard', $challenge->difficultyLabel());
        $challenge->difficulty = 'easy';
        $this->assertSame('Easy', $challenge->difficultyLabel());
    }
}
