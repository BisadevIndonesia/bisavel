<?php

namespace App\Services\ActivityLog;

use App\Models\ActivityLog;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ActivityLogFormatter
{
    /**
     * Format paginated activity logs for API response.
     */
    public function formatPaginated(LengthAwarePaginator $logs): array
    {
        $transformedData = collect($logs->items())->map(function ($log) {
            return $this->formatItem($log);
        });

        return [
            'success' => true,
            'message' => 'Activity logs retrieved successfully.',
            'data' => $transformedData,
            'meta' => [
                'current_page' => $logs->currentPage(),
                'per_page' => $logs->perPage(),
                'total' => $logs->total(),
            ],
        ];
    }

    /**
     * Format a single activity log item for list response.
     */
    public function formatItem(ActivityLog $log): array
    {
        return [
            'id' => $log->id,
            'user' => $log->user ? [
                'id' => $log->user->id,
                'name' => $log->user->name,
            ] : null,
            'module' => $log->module,
            'action' => $log->action,
            'model' => $log->model,
            'record_id' => $log->record_id,
            'description' => $log->description,
            'ip_address' => $log->ip_address,
            'method' => $log->method,
            'url' => $log->url,
            'created_at' => $log->created_at?->format('Y-m-d\TH:i:s\Z'),
        ];
    }

    /**
     * Format a single activity log detail for API response.
     */
    public function formatDetail(ActivityLog $log): array
    {
        return [
            'success' => true,
            'message' => 'Activity log retrieved successfully.',
            'data' => [
                'id' => $log->id,
                'user' => $log->user ? [
                    'id' => $log->user->id,
                    'name' => $log->user->name,
                ] : null,
                'module' => $log->module,
                'action' => $log->action,
                'model' => $log->model,
                'record_id' => $log->record_id,
                'description' => $log->description,
                'before' => $log->before,
                'after' => $log->after,
                'properties' => $log->properties,
                'ip_address' => $log->ip_address,
                'user_agent' => $log->user_agent,
                'method' => $log->method,
                'url' => $log->url,
                'created_at' => $log->created_at?->format('Y-m-d\TH:i:s\Z'),
            ],
        ];
    }
}
