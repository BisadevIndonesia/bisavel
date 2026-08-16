<?php

use App\Http\Controllers\Api\ActivityLog\ActivityLogController;
use Illuminate\Support\Facades\Route;

Route::get('/activity-logs', [ActivityLogController::class, 'index']);
Route::get('/activity-logs/{id}', [ActivityLogController::class, 'show']);
