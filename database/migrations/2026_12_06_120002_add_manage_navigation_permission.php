<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

/**
 * Grant the permission that gates the frontend navigation screens.
 *
 * RolesAndPermissionsSeeder covers fresh installs; this migration is what makes
 * the gate resolvable on databases seeded before the feature existed.
 */
return new class extends Migration
{
    /**
     * Create the permission and attach it to the roles that edit navigation.
     */
    public function up(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $permission = Permission::findOrCreate('manage navigation', 'web');

        foreach (['Super Admin', 'Admin'] as $roleName) {
            $role = Role::query()->where('name', $roleName)->first();

            if ($role) {
                $role->givePermissionTo($permission);
            }
        }
    }

    /**
     * Remove the permission again, leaving role grants to be swept by Spatie.
     */
    public function down(): void
    {
        Permission::where('name', 'manage navigation')->get()->each->delete();

        app()[PermissionRegistrar::class]->forgetCachedPermissions();
    }
};
