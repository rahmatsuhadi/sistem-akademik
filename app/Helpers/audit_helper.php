<?php

use App\Enums\AuditAction;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Contracts\Activity;

if (! function_exists('auditLog')) {
    function auditLog(?Model $model, AuditAction $action, string $description, array $properties = []): Activity
    {
        $log = activity();

        if ($model) {
            $log->performedOn($model);
        }

        return $log->event($action->value)
            ->withProperties($properties)
            ->log($description);
    }
}
