<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Actions\StoreInspectionAction;
use App\Actions\UpdateInspectionAction;
use App\Http\Requests\Admin\StoreInspectionNoteRequest;
use App\Http\Requests\Admin\StoreInspectionRequest;
use App\Http\Requests\Admin\UpdateInspectionRequest;
use App\Models\Inspection;
use App\Models\InspectionNote;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Manage inspections in the admin panel.
 */
final class InspectionController
{
    /**
     * Display a paginated, filterable list of inspections.
     */
    public function index(Request $request): View
    {
        foreach (['status', 'location', 'type', 'staff'] as $filter) {
            if ($request->filled($filter) && ! is_array($request->input($filter))) {
                $request->merge([$filter => [$request->input($filter)]]);
            }
        }

        $locationOptions = Inspection::query()
            ->select('location')
            ->selectRaw('COUNT(*) as aggregate')
            ->groupBy('location')
            ->orderBy('location')
            ->get();
        $typeOptions = Inspection::query()
            ->select('type')
            ->selectRaw('COUNT(*) as aggregate')
            ->groupBy('type')
            ->orderBy('type')
            ->get();

        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', 'array'],
            'status.*' => ['required', 'string', Rule::in(['completed', 'in_progress', 'overdue', 'scheduled'])],
            'location' => ['nullable', 'array'],
            'location.*' => ['required', 'string', Rule::in($locationOptions->pluck('location'))],
            'type' => ['nullable', 'array'],
            'type.*' => ['required', 'string', Rule::in($typeOptions->pluck('type'))],
            'staff' => ['nullable', 'array'],
            'staff.*' => ['required', 'integer', Rule::exists(User::class, 'id')],
        ]);

        $search = trim($filters['search'] ?? '');
        $statuses = $filters['status'] ?? [];
        $locations = $filters['location'] ?? [];
        $types = $filters['type'] ?? [];
        $staffIds = $filters['staff'] ?? [];
        $now = now();

        $inspections = Inspection::with(['booking', 'staff'])
            ->when($statuses, function (Builder $query, array $values) use ($now): void {
                $query->where(function (Builder $query) use ($values, $now): void {
                    foreach ($values as $status) {
                        match ($status) {
                            'completed' => $query->orWhereNotNull('ended_at'),
                            'in_progress' => $query->orWhere(fn (Builder $query) => $query
                                ->whereNotNull('started_at')
                                ->whereNull('ended_at')),
                            'overdue' => $query->orWhere(fn (Builder $query) => $query
                                ->whereNull('started_at')
                                ->whereNull('ended_at')
                                ->where('scheduled_at', '<', $now)),
                            'scheduled' => $query->orWhere(fn (Builder $query) => $query
                                ->whereNull('started_at')
                                ->whereNull('ended_at')
                                ->where('scheduled_at', '>', $now)),
                        };
                    }
                });
            })
            ->when($locations, fn (Builder $query, array $values) => $query->whereIn('location', $values))
            ->when($types, fn (Builder $query, array $values) => $query->whereIn('type', $values))
            ->when($staffIds, fn (Builder $query, array $values) => $query->whereIn('staff_id', $values))
            ->when($search, fn (Builder $query, string $value) => $query->where(function (Builder $query) use ($value): void {
                $query->whereHas('booking', fn (Builder $query) => $query
                    ->where('client_name', 'like', "%{$value}%")
                    ->orWhere('client_email', 'like', "%{$value}%"))
                    ->orWhere('location', 'like', "%{$value}%")
                    ->orWhere('type', 'like', "%{$value}%");
            }))
            ->latest('scheduled_at')
            ->paginate(15)
            ->withQueryString();

        $totalCount = Inspection::query()->count();
        $statusCounts = Inspection::query()
            ->selectRaw("CASE WHEN ended_at IS NOT NULL THEN 'completed' WHEN started_at IS NOT NULL THEN 'in_progress' WHEN scheduled_at < ? THEN 'overdue' ELSE 'scheduled' END as status, COUNT(*) as aggregate", [$now])
            ->groupBy('status')
            ->pluck('aggregate', 'status');
        $staffMembers = User::query()->orderBy('name')->get(['id', 'name']);

        $filterDefinitions = [
            [
                'id' => 'status',
                'label' => 'Status',
                'searchPlaceholder' => 'Filter status…',
                'options' => collect(['completed', 'in_progress', 'overdue', 'scheduled'])
                    ->map(fn (string $status): array => [
                        'value' => $status,
                        'label' => ucfirst(str_replace('_', ' ', $status)),
                        'count' => (int) ($statusCounts[$status] ?? 0),
                    ])->all(),
            ],
            [
                'id' => 'location',
                'label' => 'Location',
                'optional' => true,
                'searchPlaceholder' => 'Filter location…',
                'options' => $locationOptions
                    ->map(fn (Inspection $location): array => [
                        'value' => $location->location,
                        'label' => ucfirst($location->location),
                        'count' => (int) $location->aggregate,
                    ])->all(),
            ],
            [
                'id' => 'type',
                'label' => 'Type',
                'optional' => true,
                'searchPlaceholder' => 'Filter type…',
                'options' => $typeOptions
                    ->map(fn (Inspection $type): array => [
                        'value' => $type->type,
                        'label' => ucfirst($type->type),
                        'count' => (int) $type->aggregate,
                    ])->all(),
            ],
            [
                'id' => 'staff',
                'label' => 'Staff',
                'icon' => 'user',
                'optional' => true,
                'searchPlaceholder' => 'Filter staff…',
                'options' => $staffMembers
                    ->map(fn (User $staff): array => [
                        'value' => (string) $staff->id,
                        'label' => $staff->name,
                    ])->all(),
            ],
        ];

        return view('admin.inspections.index', compact('inspections', 'filterDefinitions', 'totalCount'));
    }

    /**
     * Display the specified inspection with related bookings and staff.
     */
    public function show(Inspection $inspection): View
    {
        $inspection->load(['booking', 'staff', 'notes.author']);

        // Add users with 'update inspections' permission (or simply all active users for now)
        $staffMembers = User::all(); // Alternatively \App\Models\User::permission('update inspections')->get()

        return view('admin.inspections.show', compact('inspection', 'staffMembers'));
    }

    /**
     * Store a new inspection from a booking.
     */
    public function store(StoreInspectionRequest $request): RedirectResponse
    {
        $inspection = app(StoreInspectionAction::class)->execute(
            $request->validated(),
            $request->user()?->id
        );

        return redirect()
            ->route('admin.bookings.show', $inspection->booking_id)
            ->with('success', 'Appointment scheduled successfully.');
    }

    /**
     * Update the specified inspection.
     */
    public function update(UpdateInspectionRequest $request, Inspection $inspection): RedirectResponse
    {
        app(UpdateInspectionAction::class)->execute(
            $inspection,
            $request->validated(),
            $request->user()?->id
        );

        return back()->with('success', 'Appointment updated.');
    }

    /**
     * Delete the specified inspection.
     */
    public function destroy(Inspection $inspection): RedirectResponse
    {
        $bookingId = $inspection->booking_id;
        $inspection->delete();

        return redirect()
            ->route('admin.bookings.show', $bookingId)
            ->with('success', 'Appointment deleted.');
    }

    /**
     * Store an internal note on the specified inspection.
     */
    public function storeNote(StoreInspectionNoteRequest $request, Inspection $inspection): RedirectResponse
    {
        $inspection->notes()->create([
            ...$request->validated(),
            'user_id' => $request->user()?->id,
        ]);

        return back()->with('success', 'Note added.');
    }

    /**
     * Mark an action-item note as done, or reopen it.
     */
    public function toggleNoteDone(Request $request, Inspection $inspection, InspectionNote $note): RedirectResponse
    {
        $this->ensureNoteBelongsTo($inspection, $note);

        $note->update(['done_at' => $note->done_at === null ? now() : null]);

        return back()->with('success', $note->isOpen() ? 'Action reopened.' : 'Action marked done.');
    }

    /**
     * Delete an internal note.
     */
    public function destroyNote(Inspection $inspection, InspectionNote $note): RedirectResponse
    {
        $this->ensureNoteBelongsTo($inspection, $note);

        $note->delete();

        return back()->with('success', 'Note removed.');
    }

    /**
     * Reject a note that belongs to another inspection.
     *
     * Route binding resolves the note by its own id, so the parent segment in the
     * URL proves nothing on its own.
     */
    private function ensureNoteBelongsTo(Inspection $inspection, InspectionNote $note): void
    {
        abort_unless($note->inspection_id === $inspection->id, 404);
    }
}
