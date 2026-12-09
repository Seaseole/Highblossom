<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Staff;
use App\Support\SortOrderRules;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Manage CRUD operations for staff members.
 */
final class StaffController extends Controller
{
    /**
     * Display a filtered listing of all staff members ordered by position.
     */
    public function index(Request $request): View
    {
        if ($request->filled('status') && ! is_array($request->input('status'))) {
            $request->merge(['status' => [$request->input('status')]]);
        }

        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', 'array'],
            'status.*' => ['required', 'string', Rule::in(['active', 'inactive'])],
        ]);

        $search = trim($filters['search'] ?? '');
        $statuses = $filters['status'] ?? [];

        $staff = Staff::query()
            ->when($statuses, fn (Builder $query, array $values): Builder => $query->whereIn(
                'is_active',
                array_map(static fn (string $status): int => $status === 'active' ? 1 : 0, $values),
            ))
            ->when($search, fn (Builder $query, string $value): Builder => $query->where(function (Builder $query) use ($value): void {
                $query->where('name', 'like', "%{$value}%")
                    ->orWhere('role', 'like', "%{$value}%");
            }))
            ->orderBy('order')
            ->get();

        $totalCount = $staff->count();
        $filterDefinitions = [
            [
                'id' => 'status',
                'label' => 'Status',
                'searchPlaceholder' => 'Filter status…',
                'options' => [
                    ['value' => 'active', 'label' => 'Active'],
                    ['value' => 'inactive', 'label' => 'Inactive'],
                ],
            ],
        ];

        return view('admin.staff.index', compact('staff', 'filterDefinitions', 'totalCount'));
    }

    /**
     * Show the form for creating a new staff member.
     */
    public function create(): View
    {
        return view('admin.staff.create');
    }

    /**
     * Store a newly created staff member in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'role' => 'required|string|max:255',
            'bio' => 'nullable|string',
            'photo' => 'required|image|max:2048',
            'order' => SortOrderRules::rules(Staff::class, $request->all()),
        ]);

        $path = $request->file('photo')->store('staff', 'public');

        Staff::create([
            'name' => $validated['name'],
            'role' => $validated['role'],
            'bio' => $validated['bio'],
            'photo_path' => $path,
            'order' => $validated['order'] ?? null,
        ]);

        return redirect()->route('admin.staff.index')->with('success', 'Staff member added.');
    }

    /**
     * Show the form for editing the specified staff member.
     */
    public function edit(Staff $staff): View
    {
        return view('admin.staff.edit', compact('staff'));
    }

    /**
     * Update the specified staff member in storage.
     */
    public function update(Request $request, Staff $staff): RedirectResponse
    {
        SortOrderRules::normalize($request, Staff::class, $staff);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'role' => 'required|string|max:255',
            'bio' => 'nullable|string',
            'photo' => 'nullable|image|max:2048',
            'order' => SortOrderRules::rules(Staff::class, $request->all(), $staff),
        ]);

        if ($request->hasFile('photo')) {
            if ($staff->photo_path) {
                Storage::disk('public')->delete($staff->photo_path);
            }
            $staff->photo_path = $request->file('photo')->store('staff', 'public');
        }

        $staff->update([
            'name' => $validated['name'],
            'role' => $validated['role'],
            'bio' => $validated['bio'],
            'order' => $validated['order'],
        ]);

        return redirect()->route('admin.staff.index')->with('success', 'Staff member updated.');
    }

    /**
     * Remove the specified staff member from storage.
     */
    public function destroy(Staff $staff): RedirectResponse
    {
        if ($staff->photo_path) {
            Storage::disk('public')->delete($staff->photo_path);
        }
        $staff->delete();

        return redirect()->route('admin.staff.index')->with('success', 'Staff member removed.');
    }
}
