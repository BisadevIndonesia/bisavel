<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Services\Dashboard\DashboardService;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __construct(
        protected DashboardService $dashboardService
    ) {}

    /**
     * Display Dashboard Page.
     */
    public function index(): Response
    {
        return Inertia::render('Dashboard/Page', [
            'statistics' => $this->dashboardService->getStatistics(),
        ]);
    }
}
