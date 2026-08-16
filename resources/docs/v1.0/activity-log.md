# Activity Log (Audit Trail)

The Activity Log module records user interactions and system events across the application.

---

## Database Schema

The `activity_logs` table is designed with UUID as the Primary Key and includes the following column structure and indexes:

| Column | Data Type | Description |
| --- | --- | --- |
| `id` | UUID | Primary Key |
| `user_id` | UUID (Nullable) | Foreign key to `users(id)` (`nullOnDelete`) |
| `module` | String (Indexed) | Module name (e.g., `Authentication`, `Users`, `Roles`) |
| `action` | String (Indexed) | Activity type (`LOGIN`, `CREATE`, `UPDATE`, `DELETE`) |
| `model` | String (Nullable) | Eloquent Model class name (`App\Models\User`) |
| `record_id` | String / UUID (Nullable) | Activity record object ID |
| `description` | Text | Short activity description |
| `before` | JSON (Nullable) | Data state before changes |
| `after` | JSON (Nullable) | Data state after changes |
| `properties` | JSON (Nullable) | Additional metadata |
| `ip_address` | String(45) | Client IP Address |
| `user_agent` | Text (Nullable) | Browser / Device User Agent |
| `method` | String(10) | HTTP Method (`GET`, `POST`, `PUT`, `DELETE`) |
| `route` | String (Nullable) | Laravel Route Name |
| `url` | String | Request URL |
| `created_at` | Timestamp (Indexed) | Timestamp when the activity occurred |

---

## Implementation Steps

### 1. Database Migration

The first step is creating the `activity_logs` table with UUID primary key and performance indexes.

File: `database/migrations/2026_08_16_100000_create_activity_logs_table.php`

```php
Schema::create('activity_logs', function (Blueprint $table) {
    $table->uuid('id')->primary();
    $table->foreignUuid('user_id')->nullable()->constrained('users')->nullOnDelete();
    $table->string('module')->index();
    $table->string('action')->index();
    $table->string('model')->nullable();
    $table->string('record_id')->nullable()->index();
    $table->text('description');
    $table->json('before')->nullable();
    $table->json('after')->nullable();
    $table->json('properties')->nullable();
    $table->string('ip_address', 45)->nullable();
    $table->text('user_agent')->nullable();
    $table->string('method', 10)->default('GET');
    $table->string('route')->nullable();
    $table->string('url');
    $table->timestamp('created_at')->useCurrent()->index();

    $table->index(['module', 'action']);
});
```

Run the migration command:
```bash
php artisan migrate
```

---

### 2. Eloquent Model & Relationships

Create the Eloquent model `App\Models\ActivityLog` and link its relationship with the `User` model.

File: `app/Models/ActivityLog.php`

```php
namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivityLog extends Model
{
    use HasUuids;

    public $timestamps = false;
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'user_id', 'module', 'action', 'model', 'record_id',
        'description', 'before', 'after', 'properties',
        'ip_address', 'user_agent', 'method', 'route', 'url', 'created_at',
    ];

    protected function casts(): array
    {
        return [
            'before' => 'array',
            'after' => 'array',
            'properties' => 'array',
            'created_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
```

Add the relationship to `App\Models\User`:
```php
public function activityLogs(): HasMany
{
    return $this->hasMany(ActivityLog::class);
}
```

---

### 3. Helper Logging (`ActivityLogHelper`)

Use the static helper `App\Helpers\ActivityLogHelper` to record new activity logs effortlessly anywhere in the application:

File: `app/Helpers/ActivityLogHelper.php`

```php
use App\Helpers\ActivityLogHelper;

// General Log
ActivityLogHelper::log('Settings', 'UPDATE', 'Updated system configuration.');

// Auth Activity Log
ActivityLogHelper::logAuth('LOGIN', "User {$user->name} logged in.", $user);

// CRUD Activity Log
ActivityLogHelper::logCrud(
    module: 'Users',
    action: 'CREATE',
    description: "Created user {$user->name}.",
    model: $user,
    after: ['name' => $user->name, 'email' => $user->email]
);
```

---

### 4. Query Service (`ActivityLogService`)

The `ActivityLogService` class handles searching, filtering, and paginating activity logs:

File: `app/Services/ActivityLog/ActivityLogService.php`

```php
namespace App\Services\ActivityLog;

use App\Models\ActivityLog;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ActivityLogService
{
    public function getLogs(array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        $query = ActivityLog::with('user');

        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('description', 'like', "%{$search}%")
                  ->orWhere('module', 'like', "%{$search}%")
                  ->orWhere('action', 'like', "%{$search}%")
                  ->orWhere('ip_address', 'like', "%{$search}%")
                  ->orWhere('url', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($uq) use ($search) {
                      $uq->where('name', 'like', "%{$search}%");
                  });
            });
        }

        if (!empty($filters['module'])) {
            $query->where('module', $filters['module']);
        }

        if (!empty($filters['action'])) {
            $query->where('action', $filters['action']);
        }

        if (!empty($filters['user_id'])) {
            $query->where('user_id', $filters['user_id']);
        }

        if (!empty($filters['start_date'])) {
            $query->whereDate('created_at', '>=', $filters['start_date']);
        }

        if (!empty($filters['end_date'])) {
            $query->whereDate('created_at', '<=', $filters['end_date']);
        }

        $sortBy = $filters['sort_by'] ?? 'created_at';
        $sortOrder = $filters['sort_order'] ?? 'desc';
        $query->orderBy($sortBy, $sortOrder);

        return $query->paginate($perPage);
    }

    public function find(string $id): ActivityLog
    {
        return ActivityLog::with('user')->findOrFail($id);
    }
}
```

---

### 5. Authentication Listener Integration

The Event Listener `App\Listeners\LogAuthenticationActivity` automatically listens to Laravel built-in auth events (`Login`, `Logout`, `Registered`, `PasswordReset`, `Verified`).

File: `app/Listeners/LogAuthenticationActivity.php`

```php
namespace App\Listeners;

use App\Models\User;
use App\Services\ActivityLog\ActivityLogService;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Events\Verified;

class LogAuthenticationActivity
{
    public function __construct(
        protected ActivityLogService $activityLogService
    ) {}

    public function handleLogin(Login $event): void
    {
        $user = $event->user;
        if ($user) {
            $this->activityLogService->logAuth(
                action: 'LOGIN',
                description: "User {$user->name} logged in.",
                user: $user
            );
        }
    }

    public function handleLogout(Logout $event): void
    {
        $user = $event->user;
        if ($user) {
            $this->activityLogService->logAuth(
                action: 'LOGOUT',
                description: "User {$user->name} logged out.",
                user: $user
            );
        }
    }

    public function subscribe($events): array
    {
        return [
            Login::class => 'handleLogin',
            Logout::class => 'handleLogout',
            Registered::class => 'handleRegistered',
            PasswordReset::class => 'handlePasswordReset',
            Verified::class => 'handleVerified',
        ];
    }
}
```

---

### 6. REST API Endpoints & Controller

Route registration in `routes/api.php`, controller `ActivityLogController`, and Form Request `IndexActivityLogRequest`:

File: `routes/api.php`
```php
use App\Http\Controllers\Api\ActivityLog\ActivityLogController;
use Illuminate\Support\Facades\Route;

Route::get('/activity-logs', [ActivityLogController::class, 'index']);
Route::get('/activity-logs/{id}', [ActivityLogController::class, 'show']);
```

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

### 7. Frontend TypeScript Type Definition (`ActivityLogResponse.ts`)

TypeScript Interface file for consuming API responses in React frontend:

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
