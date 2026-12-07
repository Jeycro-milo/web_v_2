<?php

namespace App\Services;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Model;

class AuditLogger
{
    public static function log(string $action, ?Model $model = null, array $metadata = []): void
    {
        AuditLog::create([
            'action' => $action,
            'model_type' => $model ? $model::class : 'system',
            'model_id' => $model?->getKey(),
            'user_id' => auth()->id(),
            'metadata' => $metadata,
        ]);
    }
}
