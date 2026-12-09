<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use Illuminate\View\View;

/**
 * Serve the visitor analytics dashboard inside the admin shell.
 *
 * The heavy lifting is done by the AnalyticsDashboard Livewire component;
 * this controller only renders the wrapping view. Authorization is enforced
 * at the route level via Spatie middleware.
 */
final class AnalyticsController
{
    /**
     * Display the analytics overview page.
     */
    public function index(): View
    {
        return view('admin.analytics.index');
    }
}
