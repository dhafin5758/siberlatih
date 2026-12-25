<?php

namespace Tests\Unit;

use App\Models\MentorProfile;
use App\Models\Solve;
use App\Models\User;
use App\Models\Writeup;
use App\Policies\WriteupPolicy;
use PHPUnit\Framework\TestCase;

class WriteupPolicyTest extends TestCase
{
    public function test_only_student_owner_and_approved_mentor_can_view_writeup(): void
    {
        $policy = new WriteupPolicy;
        $solve = new Solve;
        $solve->user_id = 1;
        $writeup = new Writeup;
        $writeup->setRelation('solve', $solve);
        $owner = new User;
        $owner->id = 1;
        $owner->role = 'siswa';
        $other = new User;
        $other->id = 2;
        $other->role = 'siswa';
        $pembina = new User;
        $pembina->role = 'pembina';
        $mentor = $this->mentorWithStatus('approved');
        $this->assertTrue($policy->view($owner, $writeup));
        $this->assertFalse($policy->view($other, $writeup));
        $this->assertFalse($policy->view($pembina, $writeup));
        $this->assertTrue($policy->view($mentor, $writeup));
        $this->assertFalse($policy->view($this->mentorWithStatus('pending'), $writeup));
    }

    public function test_only_approved_mentor_can_review_a_submitted_writeup(): void
    {
        $policy = new WriteupPolicy;
        $writeup = new Writeup;
        $writeup->status = 'submitted';
        $approved = $this->mentorWithStatus('approved');
        $this->assertTrue($policy->review($approved, $writeup));
        foreach (['pending', 'rejected', 'inactive'] as $status) {
            $this->assertFalse($policy->review($this->mentorWithStatus($status), $writeup));
        }
        foreach (['accepted', 'needs_revision'] as $status) {
            $writeup->status = $status;
            $this->assertFalse($policy->review($approved, $writeup));
        }
        $writeup->status = 'submitted';
        foreach (['siswa', 'pembina'] as $role) {
            $user = new User;
            $user->role = $role;
            $this->assertFalse($policy->review($user, $writeup));
        }
    }

    private function mentorWithStatus(string $status): User
    {
        $user = new User;
        $user->role = 'mentor';
        $profile = new MentorProfile;
        $profile->status = $status;
        $user->setRelation('mentorProfile', $profile);

        return $user;
    }
}
