<?php

use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\Dashboard\ManagePermission\ManagePermissionController;
use App\Http\Controllers\Dashboard\ManageRole\ManageRoleController;
use App\Http\Controllers\Dashboard\ManageUser\ManageUserController;
use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

// Route::get('/', function () {
//     $package = json_decode(File::get(base_path('package.json')), true);

//     return Inertia::render('Welcome', [
//         'canLogin' => Route::has('login'),
//         'canRegister' => Route::has('register'),
//         'laravelVersion' => Application::VERSION,
//         'reactVersion' => $package['devDependencies']['react'] ?? null,
//         'inertiaVersion' => $package['devDependencies']['@inertiajs/react'] ?? null,
//         'phpVersion' => PHP_VERSION,
//     ]);
// });
Route::get('/docs/gettings-started', function () {
    return Inertia::render('Public/Docs/GettingStarted/Index');
});

Route::middleware(['auth', 'verified'])->prefix('dashboard')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/manage-role', [ManageRoleController::class, 'index'])->name('manage-role');
    Route::post('/manage-role', [ManageRoleController::class, 'store'])->name('manage-role.store');
    Route::delete('/manage-role/{role}', [ManageRoleController::class, 'destroy'])->name('manage-role.destroy');
    Route::patch('/manage-role/{role}', [ManageRoleController::class, 'update'])->name('manage-role.update');
    Route::patch('/manage-role/{role}/permissions', [ManagePermissionController::class, 'syncPermissions'])->name('manage-role.sync-permissions');

    Route::get('/manage-user', [ManageUserController::class, 'index'])->name('manage-user');
    Route::post('/manage-user', [ManageUserController::class, 'store'])->name('manage-user.store');
    Route::patch('/manage-user/{user}', [ManageUserController::class, 'update'])->name('manage-user.update');
    Route::delete('/manage-user/{user}', [ManageUserController::class, 'destroy'])->name('manage-user.destroy');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
    