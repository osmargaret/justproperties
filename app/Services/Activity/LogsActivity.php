<?php

namespace App\Services\Activity;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class LogsActivity
{
    public function record(string $action, Model $subject, array $properties = [], ?User $causer = null): ActivityLog
    {
        return ActivityLog::query()->create([
            'user_id' => $causer?->id,
            'action' => $action,
            'subject_type' => $subject->getMorphClass(),
            'subject_id' => $subject->getKey(),
            'properties' => $properties !== [] ? $properties : null,
        ]);
    }
}