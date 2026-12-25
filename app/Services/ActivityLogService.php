<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\User;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Model;

class ActivityLogService
{
    /**
     * @param  array<string, bool|int|string|null>  $detail
     */
    public function log(User $actor, string $action, Model $target, array $detail = [], ?DateTimeInterface $occurredAt = null): ActivityLog
    {
        return ActivityLog::query()->create([
            'user_id' => $actor->getKey(),
            'action' => $action,
            'target_type' => $target->getMorphClass(),
            'target_id' => $target->getKey(),
            'meta' => $detail === [] ? null : $detail,
            'created_at' => $occurredAt ?? now(),
        ]);
    }
}
