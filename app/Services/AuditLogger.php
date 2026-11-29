<?php

namespace App\Services;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Model;

/**
 * AuditLogger
 *
 * Records who changed what, when, and what the values were before/after.
 * Usage:
 *   AuditLogger::log('score.updated', $assessment, $oldValues, $newValues);
 *   AuditLogger::log('assessment.submitted', $assessment);
 */
class AuditLogger
{
    /**
     * @param  string        $action        Human-readable dotted action name
     * @param  Model         $model         The model being audited
     * @param  array|null    $oldValues     Snapshot before the change
     * @param  array|null    $newValues     Snapshot after the change
     */
    public static function log(
        string $action,
        Model $model,
        ?array $oldValues = null,
        ?array $newValues = null
    ): AuditLog {
        $userId = auth()->id() ?? 0;
        $ip     = request()?->ip();

        return AuditLog::create([
            'user_id'        => $userId,
            'action'         => $action,
            'auditable_type' => get_class($model),
            'auditable_id'   => $model->getKey(),
            'old_values'     => $oldValues,
            'new_values'     => $newValues,
            'ip_address'     => $ip,
        ]);
    }

    /**
     * Convenience: log a model's dirty attributes as a change.
     */
    public static function logDirty(string $action, Model $model): AuditLog
    {
        $old = array_intersect_key($model->getOriginal(), $model->getDirty());
        $new = $model->getDirty();
        return static::log($action, $model, $old ?: null, $new ?: null);
    }
}
