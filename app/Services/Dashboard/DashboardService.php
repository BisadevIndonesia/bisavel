<?php

namespace App\Services\Dashboard;

use App\Models\User;
use Spatie\Permission\Models\Role;

class DashboardService
{
    /**
     * Get dashboard statistics.
     */
    public function getStatistics(): array
    {
        return [
            'total_users' => User::count(),
            'total_roles' => Role::count(),
        ];
    }
}
