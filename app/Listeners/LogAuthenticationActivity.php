<?php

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
        /** @var User|null $user */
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
        /** @var User|null $user */
        $user = $event->user;
        if ($user) {
            $this->activityLogService->logAuth(
                action: 'LOGOUT',
                description: "User {$user->name} logged out.",
                user: $user
            );
        }
    }

    public function handleRegistered(Registered $event): void
    {
        /** @var User|null $user */
        $user = $event->user;
        if ($user) {
            $this->activityLogService->logAuth(
                action: 'REGISTER',
                description: "User {$user->name} registered an account.",
                user: $user
            );
        }
    }

    public function handlePasswordReset(PasswordReset $event): void
    {
        /** @var User|null $user */
        $user = $event->user;
        if ($user) {
            $this->activityLogService->logAuth(
                action: 'RESET_PASSWORD',
                description: "User {$user->name} reset password.",
                user: $user
            );
        }
    }

    public function handleVerified(Verified $event): void
    {
        /** @var User|null $user */
        $user = $event->user;
        if ($user) {
            $this->activityLogService->logAuth(
                action: 'VERIFY_EMAIL',
                description: "User {$user->name} verified email address.",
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
