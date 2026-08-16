<?php

namespace App\Services\ActivityLog;

use App\Helpers\ActivityLogHelper;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ActivityLogService
{
    /**
     * Create a new activity log record via helper.
     */
    public function log(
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
        return ActivityLogHelper::log(
            module: $module,
            action: $action,
            description: $description,
            before: $before,
            after: $after,
            model: $model,
            recordId: $recordId,
            properties: $properties,
            user: $user
        );
    }

    /**
     * Helper to log authentication activities via helper.
     */
    public function logAuth(
        string $action,
        string $description,
        ?User $user = null,
        ?array $properties = null
    ): ActivityLog {
        return ActivityLogHelper::logAuth($action, $description, $user, $properties);
    }

    /**
     * Helper to log CRUD activities via helper.
     */
    public function logCrud(
        string $module,
        string $action,
        string $description,
        mixed $model = null,
        ?array $before = null,
        ?array $after = null,
        ?array $properties = null,
        ?User $user = null
    ): ActivityLog {
        return ActivityLogHelper::logCrud($module, $action, $description, $model, $before, $after, $properties, $user);
    }

    /**
     * Get paginated activity logs with search, filtering, and sorting.
     */
    public function getLogs(array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        $search = $filters['search'] ?? null;
        $module = $filters['module'] ?? null;
        $action = $filters['action'] ?? null;
        $userId = $filters['user_id'] ?? null;
        $startDate = $filters['start_date'] ?? null;
        $endDate = $filters['end_date'] ?? null;
        $sortBy = $filters['sort_by'] ?? 'created_at';
        $sortOrder = strtolower($filters['sort_order'] ?? 'desc') === 'asc' ? 'asc' : 'desc';

        $allowedSortColumns = ['created_at', 'module', 'action', 'method', 'url'];
        if (!in_array($sortBy, $allowedSortColumns, true)) {
            $sortBy = 'created_at';
        }

        return ActivityLog::query()
            ->with('user:id,name')
            ->when(filled($search), function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('description', 'like', "%{$search}%")
                        ->orWhere('module', 'like', "%{$search}%")
                        ->orWhere('action', 'like', "%{$search}%")
                        ->orWhere('ip_address', 'like', "%{$search}%")
                        ->orWhereHas('user', function ($uq) use ($search) {
                            $uq->where('name', 'like', "%{$search}%");
                        });
                });
            })
            ->when(filled($module), fn($query) => $query->where('module', $module))
            ->when(filled($action), fn($query) => $query->where('action', strtoupper($action)))
            ->when(filled($userId), fn($query) => $query->where('user_id', $userId))
            ->when(filled($startDate), fn($query) => $query->where('created_at', '>=', "{$startDate} 00:00:00"))
            ->when(filled($endDate), fn($query) => $query->where('created_at', '<=', "{$endDate} 23:59:59"))
            ->orderBy($sortBy, $sortOrder)
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * Find a single activity log by ID.
     */
    public function find(string $id): ActivityLog
    {
        return ActivityLog::with('user:id,name')->findOrFail($id);
    }
}
