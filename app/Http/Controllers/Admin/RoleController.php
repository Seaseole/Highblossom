<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\RoleRequest;
use App\Services\RoleService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

/**
 * Manage CRUD operations for user roles and permissions.
 */
final class RoleController
{
    public function __construct(
        private readonly RoleService $roleService,
    ) {}

    /**
     * Display a filtered listing of all roles with their permissions.
     */
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
        ]);

        $search = trim($filters['search'] ?? '');

        $roles = Role::with('permissions')
            ->when($search, fn (Builder $query, string $value): Builder => $query->where(function (Builder $query) use ($value): void {
                $query->where('name', 'like', "%{$value}%")
                    ->orWhereHas('permissions', fn (Builder $query): Builder => $query->where('name', 'like', "%{$value}%"));
            }))
            ->latest()
            ->get();
        $permissions = Permission::all();
        $totalCount = $roles->count();
        $filterDefinitions = [];

        return view('admin.roles.index', compact('roles', 'permissions', 'filterDefinitions', 'totalCount'));
    }

    /**
     * Show the form for creating a new role.
     */
    public function create(): View
    {
        $permissions = Permission::all();

        return view('admin.roles.create', compact('permissions'));
    }

    /**
     * Store a newly created role in storage.
     */
    public function store(RoleRequest $request): RedirectResponse
    {
        $this->roleService->create($request->validated());

        return redirect()
            ->route('admin.roles.index')
            ->with('success', __('messages.role_created'));
    }

    /**
     * Show the form for editing the specified role.
     */
    public function edit(Role $role): View
    {
        $permissions = Permission::all();
        $role->load('permissions');

        return view('admin.roles.edit', compact('role', 'permissions'));
    }

    /**
     * Update the specified role in storage.
     */
    public function update(RoleRequest $request, Role $role): RedirectResponse
    {
        $this->roleService->update($role, $request->validated());

        return redirect()
            ->route('admin.roles.index')
            ->with('success', __('messages.role_updated'));
    }

    /**
     * Remove the specified role from storage.
     */
    public function destroy(Role $role): RedirectResponse
    {
        $success = $this->roleService->delete($role);

        if (! $success) {
            return redirect()
                ->route('admin.roles.index')
                ->with('error', __('messages.unauthorized'));
        }

        return redirect()
            ->route('admin.roles.index')
            ->with('success', __('messages.role_deleted'));
    }
}
