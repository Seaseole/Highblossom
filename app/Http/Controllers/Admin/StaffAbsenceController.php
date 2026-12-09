<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Models\StaffAbsence;
use Illuminate\View\View;

/**
 * Manage staff absences in the admin panel.
 */
final class StaffAbsenceController
{
    /**
     * Display the staff-absence table.
     *
     * The filtering, searching and paging all happen inside the
     * `admin.record-table` component, so the controller only has to hand it the
     * page.
     */
    public function index(): View
    {
        return view('admin.absences.index');
    }

    /**
     * Display the specified absence with staff details.
     */
    public function show(StaffAbsence $absence): View
    {
        $absence->load('staff');

        return view('admin.absences.show', compact('absence'));
    }
}
