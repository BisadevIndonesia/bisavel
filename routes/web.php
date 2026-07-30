<?php

use App\Http\Controllers\Public\DocsController;
use Illuminate\Support\Facades\Route;
use Illuminate\Foundation\Application;

Route::get('/', function () {
    return view('pages.home', [
        'laravelVersion' => Application::VERSION,
        'reactVersion' => $package['devDependencies']['react'] ?? null,
    ]);
})->name('home');

Route::get('/docs/{version}/{page}', [DocsController::class, 'index'])->name('docs.1.0.installation');

require __DIR__ . '/auth.php';
