<?php

namespace App\Services;

use App\Models\ActivityLog;

class ActivityLogService
{
    public static function log(string $action,$model = null,?string $description = null,?array $changes = null): void 
    {
        ActivityLog::create([
            'actor_id' => auth()->id(),

            'action' => $action,

            'auditable_type' => $model
                ? get_class($model)
                : null,

            'auditable_id' => $model?->id,

            'description' => $description,

            'changes' => $changes,

            'ip_address' => request()->ip(),
        ]);
    }
}