<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\UserRequest;
use App\Models\User;
use App\Services\UserService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

/**
 * Manage CRUD operations for admin users.
 */
final class UserController
{
    public function __construct(
        private readonly UserService $userService,
    ) {}

    /**
     * Display a paginated, filterable list of admin users.
     */
    public function index(Request $request): View
    {
        if ($request->filled('role') && ! is_array($request->input('role'))) {
            $request->merge(['role' => [$request->input('role')]]);
        }

        $roles = Role::query()->withCount('users')->orderBy('name')->get();

        if (is_array($request->input('role'))) {
            $request->merge(['role' => array_map(
                fn ($value) => is_scalar($value) ? ($roles->firstWhere('id', $value)?->name ?? $value) : $value,
                $request->input('role'),
            )]);
        }

        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'role' => ['nullable', 'array'],
            'role.*' => ['required', 'string', Rule::in($roles->pluck('name')->merge($roles->pluck('id')))],
        ]);

        $search = trim($filters['search'] ?? '');
        $selectedRoles = $filters['role'] ?? [];

        $users = User::query()
            ->with('roles')
            ->when($selectedRoles, fn ($query, array $values) => $query->whereHas('roles', fn ($query) => $query
                ->whereIn('name', $values)
                ->orWhereIn('id', $values)))
            ->when($search, fn ($query, string $value) => $query->where(function ($query) use ($value): void {
                $query->where('name', 'like', "%{$value}%")
                    ->orWhere('email', 'like', "%{$value}%");
            }))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $totalCount = User::query()->count();

        $filterDefinitions = [[
            'id' => 'role',
            'label' => 'Role',
            'options' => $roles->map(fn (Role $role): array => [
                'value' => $role->name,
                'label' => $role->name,
                'count' => $role->users_count,
            ])->all(),
        ]];

        return view('admin.users.index', compact('users', 'filterDefinitions', 'totalCount'));
    }

    /**
     * Show the form for creating a new user.
     */
    public function create(): View
    {
        $roles = Role::all();

        return view('admin.users.create', compact('roles'));
    }

    /**
     * Store a newly created user in storage.
     */
    public function store(UserRequest $request): RedirectResponse
    {
        $this->userService->create($request->validated());

        return redirect()
            ->route('admin.users.index')
            ->with('success', __('messages.user_created'));
    }

    /**
     * Show the form for editing the specified user.
     */
    public function edit(User $user): View
    {
        $roles = Role::all();
        $user->load('roles');

        return view('admin.users.edit', compact('user', 'roles'));
    }

    /**
     * Update the specified user in storage.
     */
    public function update(UserRequest $request, User $user): RedirectResponse
    {
        $this->userService->update($user, $request->validated());

        return redirect()
            ->route('admin.users.index')
            ->with('success', __('messages.user_updated'));
    }

    /**
     * Remove the specified user from storage.
     */
    public function destroy(User $user): RedirectResponse
    {
        $this->userService->delete($user);

        return redirect()
            ->route('admin.users.index')
            ->with('success', __('messages.user_deleted'));
    }
}
