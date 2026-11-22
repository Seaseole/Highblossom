<?php

declare(strict_types=1);

namespace App\Support\Authorization;

/**
 * Canonical role and gate ability names.
 *
 * Shared by the providers and services that authorize access, so a typo in one
 * place cannot silently open or close a gate.
 */
final class Access
{
    /** Role that bypasses every permission check. */
    public const ROLE_SUPER_ADMIN = 'Super Admin';

    /** Ability granting access to operator tooling (log viewer, audit trail). */
    public const VIEW_ADMIN_TOOLS = 'viewAdminTools';

    /** Ability granting access to the scheduler list UI. */
    public const VIEW_SCHEDULER_LIST = 'viewSchedulerList';

    /** Ability granting access to environment editing and the decomposer. */
    public const MANAGE_ENVIRONMENT = 'manage environment';
}
