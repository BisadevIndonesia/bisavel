<?php

namespace App\Http\Controllers\Api\ActivityLog;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\ActivityLog\IndexActivityLogRequest;
use App\Services\ActivityLog\ActivityLogFormatter;
use App\Services\ActivityLog\ActivityLogService;
use Illuminate\Http\JsonResponse;

class ActivityLogController extends Controller
{
    public function __construct(
        protected ActivityLogService $activityLogService,
        protected ActivityLogFormatter $activityLogFormatter
    ) {}

    /**
     * Display a listing of activity logs.
     */
    public function index(IndexActivityLogRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $perPage = (int) ($validated['per_page'] ?? 10);
        $logs = $this->activityLogService->getLogs($validated, $perPage);
        $response = $this->activityLogFormatter->formatPaginated($logs);

        return response()->json($response);
    }

    /**
     * Display the specified activity log detail.
     */
    public function show(string $id): JsonResponse
    {
        $log = $this->activityLogService->find($id);
        $response = $this->activityLogFormatter->formatDetail($log);

        return response()->json($response);
    }
}
