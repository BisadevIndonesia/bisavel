<?php

namespace App\Helpers;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class ActivityLogHelper
{
    /**
     * Create a new activity log record.
     */
    public static function log(
        string $module,
        string $action,
        string $description,
        ?array $before = null,
        ?array $after = null,
        ?string $model = null,
        ?string $recordId = null,
        ?array $properties = null,
        ?User $user = null
    ): ActivityLog {
        $request = request();

        return ActivityLog::create([
            'user_id' => $user?->id ?? Auth::id(),
            'module' => $module,
            'action' => strtoupper($action),
            'model' => $model,
            'record_id' => $recordId,
            'description' => $description,
            'before' => $before,
            'after' => $after,
            'properties' => $properties,
            'ip_address' => $request?->ip(),
            'user_agent' => $request?->userAgent(),
            'method' => $request?->method() ?? 'CLI',
            'route' => $request?->route()?->getName(),
            'url' => $request?->fullUrl() ?? 'console',
            'created_at' => now(),
        ]);
    }

    /**
     * Helper to log authentication activities.
     */
    public static function logAuth(
        string $action,
        string $description,
        ?User $user = null,
        ?array $properties = null
    ): ActivityLog {
        return static::log(
            module: 'Authentication',
            action: $action,
            description: $description,
            user: $user,
            properties: $properties
        );
    }

    /**
     * Helper to log CRUD activities.
     */
    public static function logCrud(
        string $module,
        string $action,
        string $description,
        mixed $model = null,
        ?array $before = null,
        ?array $after = null,
        ?array $properties = null,
        ?User $user = null
    ): ActivityLog {
        $modelClass = null;
        $recordId = null;

        if (is_object($model)) {
            $modelClass = get_class($model);
            if (method_exists($model, 'getKey')) {
                $recordId = (string) $model->getKey();
            }
        } elseif (is_string($model)) {
            $modelClass = $model;
        }

        return static::log(
            module: $module,
            action: $action,
            description: $description,
            before: $before,
            after: $after,
            model: $modelClass,
            recordId: $recordId,
            properties: $properties,
            user: $user
        );
    }
}
