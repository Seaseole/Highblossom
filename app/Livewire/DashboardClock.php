<?php

declare(strict_types=1);

namespace App\Livewire;

use App\Services\Contracts\AvailabilityServiceInterface;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Date;
use Livewire\Component;

/**
 * The masthead clock, kept by the server rather than by the browser.
 *
 * The clock is the one glyph on the desk a reader trusts without thinking:
 * every span on the rail and the minutes left in the day are measured against
 * it. A browser-computed clock drifts from the shop's own timezone and stops
 * advancing the moment the tab is throttled, so this readout asks the server
 * for the time instead — once a second, and only while the masthead is on
 * screen.
 *
 * One writer per glyph: the desk's JavaScript keeps only the rail's now line,
 * so nothing else moves the digits. A tick costs a format and a cached
 * settings read, never a query, and the first paint is the server's own
 * answer, so a reader without JavaScript still sees the right time.
 */
final class DashboardClock extends Component
{
    /**
     * Draw the masthead clock at the moment the server rendered it.
     *
     * The minute comes from AvailabilityService::formatTime() so the shop's
     * 12/24-hour preference is read in exactly one place; seconds read the
     * same way in both preferences, so they join the glyph rather than the
     * format rule.
     */
    public function render(): View
    {
        $now = Date::now();

        return view('livewire.dashboard-clock', [
            'clock' => app(AvailabilityServiceInterface::class)->formatTime($now),
            'seconds' => $now->format('s'),
            'iso' => $now->toIso8601String(),
        ]);
    }
}
