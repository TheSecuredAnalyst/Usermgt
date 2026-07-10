<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class AuditService
{
    public function log(Model $model, string $field, mixed $old, mixed $new, ?User $actor, ?string $reason = null): AuditLog
    {
        return AuditLog::create([
            'auditable_type' => $model::class,
            'auditable_id' => $model->getKey(),
            'field' => $field,
            'old_value' => is_scalar($old) || $old === null ? $old : json_encode($old),
            'new_value' => is_scalar($new) || $new === null ? $new : json_encode($new),
            'changed_by' => $actor?->id,
            'reason' => $reason,
            'created_at' => now(),
        ]);
    }
}
