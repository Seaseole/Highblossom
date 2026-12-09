<?php

use Illuminate\Database\Migrations\Migration;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

/**
 * Grant the permissions that gate the CMS page management screens.
 *
 * RolesAndPermissionsSeeder covers fresh installs; this migration is what makes
 * the gates resolvable on databases that were seeded before the feature existed.
 */
return new class extends Migration
{
    /**
     * Create the permissions and attach them to the roles that manage pages.
     */
    public function up(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            'view pages',
            'create pages',
            'update pages',
            'delete pages',
            'publish pages',
        ];

        foreach ($permissions as $name) {
            Permission::findOrCreate($name, 'web');
        }

        foreach (['Super Admin', 'Admin'] as $roleName) {
            $role = Role::query()->where('name', $roleName)->first();

            if ($role) {
                $role->givePermissionTo($permissions);
            }
        }
    }

    /**
     * Remove the permissions again, leaving role grants to be swept by Spatie.
     */
    public function down(): void
    {
        $permissions = [
            'view pages',
            'create pages',
            'update pages',
            'delete pages',
            'publish pages',
        ];

        Permission::whereIn('name', $permissions)->get()->each->delete();

        app()[PermissionRegistrar::class]->forgetCachedPermissions();
    }
};
