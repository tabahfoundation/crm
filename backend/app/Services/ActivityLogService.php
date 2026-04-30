<?php

namespace App\Services;

use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class ActivityLogService
{
    public function log(string $action, Model $entity, ?array $before, ?array $after, ?Request $request = null): void
    {
        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => $action,
            'entity_type' => $entity::class,
            'entity_id' => $entity->getKey(),
            'before_snapshot' => $before,
            'after_snapshot' => $after,
            'ip_hash' => $request ? hash('sha256', (string) $request->ip()) : null,
            'user_agent' => $request?->userAgent(),
        ]);
    }
}
