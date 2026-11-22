<?php

declare(strict_types=1);

namespace App\Providers;

use App\Models\User;
use App\Support\Authorization\Access;
use Auditify\Facades\Auditify;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Opcodes\LogViewer\Facades\LogViewer;

/**
 * Authorization service provider.
 *
 * Owns every gate definition and the authorization callbacks for the operator
 * tooling packages, so access rules live in one place instead of the general
 * application bootstrap.
 */
final class AuthServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap the application's authorization rules.
     */
    public function boot(): void
    {
        // Super Admin bypasses every check; null leaves other gates in play.
        // The non-nullable User hint makes the Gate skip this for guests.
        Gate::before(fn (User $user, string $ability): ?bool => $user->hasRole(Access::ROLE_SUPER_ADMIN) ? true : null);

        Gate::define(Access::VIEW_SCHEDULER_LIST, fn (User $user): ?bool => $user->hasRole(Access::ROLE_SUPER_ADMIN) ? true : null);
        Gate::define(Access::MANAGE_ENVIRONMENT, fn (User $user): bool => $user->hasRole(Access::ROLE_SUPER_ADMIN));
        Gate::define(Access::VIEW_ADMIN_TOOLS, fn (User $user): bool => $user->hasRole(Access::ROLE_SUPER_ADMIN));

        // One callback shared by every operator package: guests are rejected,
        // everyone else is decided by the same gate.
        $adminTools = fn (Request $request): bool => $request->user()?->can(Access::VIEW_ADMIN_TOOLS) ?? false;

        LogViewer::auth($adminTools);
        Auditify::auth($adminTools);
    }
}
