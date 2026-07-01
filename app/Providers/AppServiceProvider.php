<?php

namespace App\Providers;

use App\Services\AuditLogService;
use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Auth\Events\Verified;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();

        Event::listen(function (Login $event) {
            AuditLogService::log(
                'Authentication',
                'LOGIN',
                "{$event->user->name} logged into the system.",
            );
        });

        Event::listen(function (Logout $event) {
            AuditLogService::log(
                'Authentication',
                'LOGOUT',
                "{$event->user->name} logged out of the system.",
            );
        });

        Event::listen(function (Failed $event) {
            AuditLogService::log(
                'Authentication',
                'LOGIN',
                "Failed login attempt for {$event->credentials['email']}.",
                null, null,
                'FAILED_LOGIN',
            );
        });

        Event::listen(function (PasswordReset $event) {
            AuditLogService::log(
                'Authentication',
                'PASSWORD_RESET',
                "{$event->user->name} reset their password.",
            );
        });

        Event::listen(function (Verified $event) {
            AuditLogService::log(
                'Authentication',
                'EMAIL_VERIFIED',
                "{$event->user->name} verified their email address.",
            );
        });
    }
}
