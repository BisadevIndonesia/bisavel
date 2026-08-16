# Activity Log API

The Activity Log API allows you to query audit trail records with support for filtering, searching, sorting, and pagination.

---

## 1. Request & Response Contract

### A. List Activity Logs (`GET /api/activity-logs`)

#### Query Parameters

| Parameter | Type | Description |
| --- | --- | --- |
| `page` | integer | Page number for pagination |
| `per_page` | integer | Number of items per page (max: 100) |
| `search` | string | Search keyword matching description, module, action, IP, URL, or user name |
| `module` | string | Filter by module name (e.g., `Users`, `Authentication`, `Roles`) |
| `action` | string | Filter by action type (e.g., `LOGIN`, `CREATE`, `UPDATE`, `DELETE`) |
| `user_id` | uuid | Filter by user UUID |
| `start_date` | date | Filter records created on or after date (`YYYY-MM-DD`) |
| `end_date` | date | Filter records created on or before date (`YYYY-MM-DD`) |
| `sort_by` | string | Column to sort by (`created_at`, `module`, `action`, `method`, `url`) |
| `sort_order` | string | Sort direction (`asc` or `desc`) |

---

### Features & Example Responses

#### 1. Pagination
Requests support paginated results using `page` and `per_page` parameters.

Example Request:
`GET /api/activity-logs?page=1&per_page=2`

Example Response (200 OK):
```json
{
    "success": true,
    "message": "Activity logs retrieved successfully.",
    "data": [
        {
            "id": "01a00a24-cf5a-72b7-92fe-99611bf666b7",
            "user": {
                "id": "01a00a24-cf56-7351-a614-3a3cf6af91f3",
                "name": "Administrator"
            },
            "module": "Users",
            "action": "UPDATE",
            "model": "App\\Models\\User",
            "record_id": "01a00a24-cf56-7351-a614-3a3cf6af91f3",
            "description": "Updated user profile.",
            "ip_address": "127.0.0.1",
            "method": "PUT",
            "url": "http://localhost/manage-user/1",
            "created_at": "2026-08-16T10:30:00Z"
        }
    ],
    "meta": {
        "current_page": 1,
        "per_page": 2,
        "total": 15
    }
}
```

#### 2. Search
Search logs globally by description, module, action, IP address, URL, or user name.

Example Request:
`GET /api/activity-logs?search=Administrator`

Example Response (200 OK):
```json
{
    "success": true,
    "message": "Activity logs retrieved successfully.",
    "data": [
        {
            "id": "01a00a24-cf5a-72b7-92fe-99611bf666b7",
            "user": {
                "id": "01a00a24-cf56-7351-a614-3a3cf6af91f3",
                "name": "Administrator"
            },
            "module": "Authentication",
            "action": "LOGIN",
            "model": null,
            "record_id": null,
            "description": "User Administrator logged in.",
            "ip_address": "127.0.0.1",
            "method": "POST",
            "url": "http://localhost/login",
            "created_at": "2026-08-16T10:30:00Z"
        }
    ],
    "meta": {
        "current_page": 1,
        "per_page": 10,
        "total": 1
    }
}
```

#### 3. Filtering
Filter records by module, action, user ID, or date range.

Example Request:
`GET /api/activity-logs?module=Users&action=CREATE`

Example Response (200 OK):
```json
{
    "success": true,
    "message": "Activity logs retrieved successfully.",
    "data": [
        {
            "id": "01a00a24-cf5a-72b7-92fe-99611bf667c8",
            "user": {
                "id": "01a00a24-cf56-7351-a614-3a3cf6af91f3",
                "name": "Administrator"
            },
            "module": "Users",
            "action": "CREATE",
            "model": "App\\Models\\User",
            "record_id": "01a00a24-cf56-7351-a614-998877665544",
            "description": "Created new user John Doe.",
            "ip_address": "127.0.0.1",
            "method": "POST",
            "url": "http://localhost/manage-user",
            "created_at": "2026-08-16T11:00:00Z"
        }
    ],
    "meta": {
        "current_page": 1,
        "per_page": 10,
        "total": 1
    }
}
```

#### 4. Sorting
Sort records by `created_at`, `module`, `action`, `method`, or `url` in ascending or descending order.

Example Request:
`GET /api/activity-logs?sort_by=created_at&sort_order=asc`

Example Response (200 OK):
```json
{
    "success": true,
    "message": "Activity logs retrieved successfully.",
    "data": [
        {
            "id": "01a00a24-cf5a-72b7-92fe-000000000001",
            "user": null,
            "module": "System",
            "action": "SEED",
            "model": null,
            "record_id": null,
            "description": "Initial system seed.",
            "ip_address": "127.0.0.1",
            "method": "CLI",
            "url": "http://localhost",
            "created_at": "2026-08-01T00:00:00Z"
        }
    ],
    "meta": {
        "current_page": 1,
        "per_page": 10,
        "total": 20
    }
}
```

---

### B. Activity Log Detail (`GET /api/activity-logs/{id}`)

Example Request:
`GET /api/activity-logs/01a00a24-cf5a-72b7-92fe-99611bf666b7`

Example Response (200 OK):

```json
{
    "success": true,
    "message": "Activity log retrieved successfully.",
    "data": {
        "id": "01a00a24-cf5a-72b7-92fe-99611bf666b7",
        "user": {
            "id": "01a00a24-cf56-7351-a614-3a3cf6af91f3",
            "name": "Administrator"
        },
        "module": "Users",
        "action": "UPDATE",
        "model": "App\\Models\\User",
        "record_id": "01a00a24-cf56-7351-a614-3a3cf6af91f3",
        "description": "Updated user profile.",
        "before": {
            "name": "John"
        },
        "after": {
            "name": "John Doe"
        },
        "properties": {
            "role": "Administrator"
        },
        "ip_address": "127.0.0.1",
        "user_agent": "Mozilla/5.0...",
        "method": "PUT",
        "url": "http://localhost/manage-user/1",
        "created_at": "2026-08-16T10:30:00Z"
    }
}
```

---

### C. TypeScript Definitions (`ActivityLogResponse.ts`)

File: `resources/js/features/dashboard/activity-log/types/ActivityLogResponse.ts`

```typescript
export interface ActivityLogUser {
    id: string;
    name: string;
}

export interface ActivityLogResponse {
    id: string;
    user?: ActivityLogUser | null;
    module: string;
    action: string;
    model?: string | null;
    record_id?: string | null;
    description: string;
    ip_address?: string | null;
    method: string;
    url: string;
    created_at: string;
}

export interface ActivityLogDetailResponse extends ActivityLogResponse {
    before?: Record<string, unknown> | null;
    after?: Record<string, unknown> | null;
    properties?: Record<string, unknown> | null;
    user_agent?: string | null;
    route?: string | null;
}
```

---

## 2. Code Implementation & Architecture

### A. Routes (`routes/api.php`)

```php
use App\Http\Controllers\Api\ActivityLog\ActivityLogController;
use Illuminate\Support\Facades\Route;

Route::get('/activity-logs', [ActivityLogController::class, 'index']);
Route::get('/activity-logs/{id}', [ActivityLogController::class, 'show']);
```

---

### B. Form Request (`IndexActivityLogRequest`)

File: `app/Http/Requests/Api/ActivityLog/IndexActivityLogRequest.php`

```php
namespace App\Http\Requests\Api\ActivityLog;

use Illuminate\Foundation\Http\FormRequest;

class IndexActivityLogRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'page' => 'nullable|integer|min:1',
            'per_page' => 'nullable|integer|min:1|max:100',
            'search' => 'nullable|string',
            'module' => 'nullable|string',
            'action' => 'nullable|string',
            'user_id' => 'nullable|uuid',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date',
            'sort_by' => 'nullable|string|in:created_at,module,action,method,url',
            'sort_order' => 'nullable|string|in:asc,desc',
        ];
    }
}
```

---

### C. Controller (`ActivityLogController`)

File: `app/Http/Controllers/Api/ActivityLog/ActivityLogController.php`

```php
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

    public function index(IndexActivityLogRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $perPage = (int) ($validated['per_page'] ?? 10);
        $logs = $this->activityLogService->getLogs($validated, $perPage);
        $response = $this->activityLogFormatter->formatPaginated($logs);

        return response()->json($response);
    }

    public function show(string $id): JsonResponse
    {
        $log = $this->activityLogService->find($id);
        $response = $this->activityLogFormatter->formatDetail($log);

        return response()->json($response);
    }
}
```

---

### D. Formatter (`ActivityLogFormatter`)

File: `app/Services/ActivityLog/ActivityLogFormatter.php`

```php
namespace App\Services\ActivityLog;

use App\Models\ActivityLog;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ActivityLogFormatter
{
    public function formatPaginated(LengthAwarePaginator $paginator): array
    {
        return [
            'success' => true,
            'message' => 'Activity logs retrieved successfully.',
            'data' => collect($paginator->items())->map(fn(ActivityLog $log) => $this->formatListItem($log))->toArray(),
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
            ],
        ];
    }

    public function formatListItem(ActivityLog $log): array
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
```
