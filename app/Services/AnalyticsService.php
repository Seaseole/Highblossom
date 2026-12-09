<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\TrafficSource;
use App\Models\AnalyticsDaily;
use App\Models\Booking;
use App\Models\Quote;
use Carbon\Carbon;
use Illuminate\Support\Collection;

/**
 * Read-only query layer for the admin analytics dashboard.
 *
 * Every method hits the pre-aggregated `analytics_daily` table exclusively.
 * Raw `visitor_events` rows are never queried here — they exist only for the
 * rollup command to consume. Grouping is done in PHP where needed to stay
 * SQLite-compatible per project conventions.
 */
final readonly class AnalyticsService
{
    /**
     * Aggregate headline metrics for a date range.
     *
     * @return array{views: int, unique_visitors: int, sessions: int, bounces: int, bounce_rate: float}
     */
    public function getOverview(Carbon $from, Carbon $to): array
    {
        $rows = AnalyticsDaily::query()
            ->whereBetween('date', [$from->toDateString(), $to->toDateString()])
            ->get();

        $views = $rows->sum('views');
        $uniqueVisitors = $rows->sum('unique_visitors');
        $sessions = $rows->sum('sessions');
        $bounces = $rows->sum('bounces');

        return [
            'views' => (int) $views,
            'unique_visitors' => (int) $uniqueVisitors,
            'sessions' => (int) $sessions,
            'bounces' => (int) $bounces,
            'bounce_rate' => $sessions > 0 ? round(($bounces / $sessions) * 100, 2) : 0.0,
        ];
    }

    /**
     * Top pages by view count within a date range.
     *
     * @return Collection<int, array{path: string, views: int, unique_visitors: int, bounce_rate: float}>
     */
    public function getTopPages(int $limit, Carbon $from, Carbon $to): Collection
    {
        $rows = AnalyticsDaily::query()
            ->whereBetween('date', [$from->toDateString(), $to->toDateString()])
            ->get()
            ->groupBy('path')
            ->map(function (Collection $pathRows): array {
                $views = $pathRows->sum('views');
                $sessions = $pathRows->sum('sessions');
                $bounces = $pathRows->sum('bounces');

                return [
                    'path' => $pathRows->first()->path,
                    'views' => (int) $views,
                    'unique_visitors' => (int) $pathRows->sum('unique_visitors'),
                    'bounce_rate' => $sessions > 0 ? round(($bounces / $sessions) * 100, 2) : 0.0,
                ];
            })
            ->sortByDesc('views')
            ->take($limit)
            ->values();

        return $rows;
    }

    /**
     * Traffic source breakdown across all paths for a date range.
     *
     * @return array<string, int> Channel label => total visits
     */
    public function getSourceBreakdown(Carbon $from, Carbon $to): array
    {
        $rows = AnalyticsDaily::query()
            ->whereBetween('date', [$from->toDateString(), $to->toDateString()])
            ->whereNotNull('sources')
            ->get();

        $breakdown = [];

        foreach ($rows as $row) {
            $sources = $row->sources ?? [];
            foreach ($sources as $channel => $count) {
                $label = TrafficSource::tryFrom($channel)?->label() ?? ucfirst((string) $channel);
                $breakdown[$label] = ($breakdown[$label] ?? 0) + (int) $count;
            }
        }

        arsort($breakdown);

        return $breakdown;
    }

    /**
     * Daily timeline of views and sessions for chart rendering.
     *
     * Returns one entry per day in the range, even when a day has zero rows.
     *
     * @return Collection<int, array{date: string, views: int, sessions: int, bounce_rate: float}>
     */
    public function getTimeline(Carbon $from, Carbon $to): Collection
    {
        $rows = AnalyticsDaily::query()
            ->whereBetween('date', [$from->toDateString(), $to->toDateString()])
            ->get()
            ->groupBy('date');

        $timeline = collect();
        $cursor = $from->copy()->startOfDay();

        while ($cursor->lte($to)) {
            $key = $cursor->toDateString();
            $dayRows = $rows->get($key, collect());

            $views = $dayRows->sum('views');
            $sessions = $dayRows->sum('sessions');
            $bounces = $dayRows->sum('bounces');

            $timeline->push([
                'date' => $key,
                'views' => (int) $views,
                'sessions' => (int) $sessions,
                'bounce_rate' => $sessions > 0 ? round(($bounces / $sessions) * 100, 2) : 0.0,
            ]);

            $cursor->addDay();
        }

        return $timeline;
    }

    /**
     * Device split across all paths for a date range.
     *
     * Returns a label => views map ordered by volume, with unknown/empty buckets
     * folded into "Unknown" so the panel never renders a blank row.
     *
     * @return array<string, int>
     */
    public function getDeviceBreakdown(Carbon $from, Carbon $to): array
    {
        $rows = AnalyticsDaily::query()
            ->whereBetween('date', [$from->toDateString(), $to->toDateString()])
            ->whereNotNull('device_breakdown')
            ->get();

        $breakdown = [];

        foreach ($rows as $row) {
            foreach ($row->device_breakdown ?? [] as $device => $count) {
                $label = $device === '' ? 'unknown' : (string) $device;
                $label = ucfirst($label);
                $breakdown[$label] = ($breakdown[$label] ?? 0) + (int) $count;
            }
        }

        arsort($breakdown);

        return $breakdown;
    }

    /**
     * Quote submissions and booking starts per day, joined from their own tables.
     *
     * The report called for conversions to be read from the tables that already
     * record them rather than tracked a second time through the beacon, so these
     * counts are the rows themselves and cannot drift from the pipeline.
     *
     * @return Collection<int, array{date: string, quotes: int, bookings: int}>
     */
    public function getConversions(Carbon $from, Carbon $to): Collection
    {
        $quotes = Quote::query()
            ->whereBetween('created_at', [$from->copy()->startOfDay(), $to->copy()->endOfDay()])
            ->get(['created_at'])
            ->countBy(fn (Quote $quote): string => $quote->created_at->toDateString());

        $bookings = Booking::query()
            ->whereBetween('created_at', [$from->copy()->startOfDay(), $to->copy()->endOfDay()])
            ->get(['created_at'])
            ->countBy(fn (Booking $booking): string => $booking->created_at->toDateString());

        $series = collect();
        $cursor = $from->copy()->startOfDay();

        while ($cursor->lte($to)) {
            $key = $cursor->toDateString();

            $series->push([
                'date' => $key,
                'quotes' => (int) ($quotes[$key] ?? 0),
                'bookings' => (int) ($bookings[$key] ?? 0),
            ]);

            $cursor->addDay();
        }

        return $series;
    }
}
