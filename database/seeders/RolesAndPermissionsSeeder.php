<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // Define permissions
        $permissions = [
            // Blog
            'view blog',
            'create blog',
            'update blog',
            'delete blog',
            'publish blog',
            'manage revisions',

            // Bookings
            'view bookings',
            'create bookings',
            'update bookings',
            'delete bookings',

            // Inspections
            'view inspections',
            'create inspections',
            'update inspections',
            'delete inspections',

            // Gallery
            'view gallery',
            'manage gallery',

            // Services
            'view services',
            'manage services',

            // Settings
            'view settings',
            'update settings',
            'manage settings',

            // SEO
            'manage seo',

            // Content
            'manage pages',
            'manage categories',
            'manage tags',
            'manage testimonials',

            // Communication
            'view contact messages',
            'manage contact numbers',

            // HR
            'manage absences',

            // Access Control
            'manage users',
            'manage roles',
            'manage user sessions',
            'access admin panel',

            // System
            'manage versions',
            'manage cache',
            'view system overview',
            'export system overview',

            // Analytics
            'view analytics',

            // Pages (CMS)
            'view pages',
            'create pages',
            'update pages',
            'delete pages',
            'publish pages',
            'manage navigation',

            // dashboard
            'view dashboard',

        ];

        // Create permissions
        foreach ($permissions as $permission) {
            Permission::findOrCreate($permission, 'web');
        }

        // Create Super Admin role
        $superAdminRole = Role::findOrCreate('Super Admin');
        $superAdminRole->givePermissionTo(Permission::all());

        // Create Admin role
        $adminRole = Role::findOrCreate('Admin');
        $adminRole->givePermissionTo([
            'view blog',
            'create blog',
            'update blog',
            'delete blog',
            'publish blog',
            'view bookings',
            'create bookings',
            'update bookings',
            'delete bookings',
            'view inspections',
            'create inspections',
            'update inspections',
            'delete inspections',
            'view gallery',
            'manage gallery',
            'view services',
            'manage services',
            'view settings',
            'manage settings',
            'manage pages',
            'view pages',
            'create pages',
            'update pages',
            'delete pages',
            'publish pages',
            'manage navigation',
            'view analytics',
            'manage categories',
            'manage tags',
            'manage testimonials',
            'view contact messages',
            'manage contact numbers',
            'manage absences',
            'manage versions',
            'access admin panel',
        ]);

        // Create Staff role
        $staffRole = Role::findOrCreate('Staff');
        $staffRole->givePermissionTo([
            'view blog',
            'create blog',
            'update blog',
            'view bookings',
            'create bookings',
            'update bookings',
            'view inspections',
            'create inspections',
            'view gallery',
            'view services',
            'access admin panel',
        ]);

        // Create User role
        $userRole = Role::findOrCreate('User');
        $userRole->givePermissionTo([
            'view dashboard',
            'access admin panel',
            'view services',
        ]);

        // Assign Super Admin role to the first user
        $user = User::first();
        if ($user) {
            $user->assignRole($superAdminRole);
        }
    }
}
