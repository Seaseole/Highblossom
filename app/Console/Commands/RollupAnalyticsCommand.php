<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Enums\TrafficSource;
use App\Models\AnalyticsDaily;
use App\Models\VisitorEvent;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Collection;

/**
 * Aggregate yesterday's raw visitor events into daily rollups and prune old rows.
 *
 * Runs once per day via the scheduler. The dashboard reads exclusively from
 * `analytics_daily`, so this command is the single bridge between raw beacons
 * and admin-facing numbers. Grouping is done in PHP to stay SQLite-compatible
 * per project conventions.
 *
 * Sessions are reconstructed here rather than at collection time: a session token
 * that goes quiet for longer than `analytics.session_window_minutes` starts a new
 * session, which is what makes bounce rate mean what the design report defined —
 * a session that entered on a page and never loaded another one.
 */
final class RollupAnalyticsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'analytics:rollup {--date= : ISO date to roll up (defaults to yesterday)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Aggregate visitor events into daily analytics and prune expired rows';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        if (! config('analytics.enabled', true)) {
            $this->info('Analytics disabled. Skipping rollup.');

            return self::SUCCESS;
        }

        $targetDate = $this->option('date')
            ? Carbon::parse((string) $this->option('date'))
            : Carbon::yesterday();

        $this->info("Rolling up visitor events for {$targetDate->toDateString()}...");

        $events = VisitorEvent::query()
            ->whereBetween('timestamp', [$targetDate->copy()->startOfDay(), $targetDate->copy()->endOfDay()])
            ->orderBy('timestamp')
            ->get();

        if ($events->isEmpty()) {
            $this->info('No events found for that date.');
        } else {
            $stats = $this->aggregate($events, (int) config('analytics.session_window_minutes', 30));

            foreach ($stats as $path => $pathStats) {
                AnalyticsDaily::updateOrCreate(
                    ['date' => $targetDate->toDateString(), 'path' => $path],
                    [
                        'views' => $pathStats['views'],
                        'unique_visitors' => count($pathStats['visitors']),
                        'sessions' => $pathStats['entry_sessions'],
                        'bounces' => $pathStats['bounces'],
                        'avg_duration_seconds' => $pathStats['duration_count'] > 0
                            ? (int) round($pathStats['duration'] / $pathStats['duration_count'])
                            : 0,
                        'sources' => $pathStats['sources'],
                        'device_breakdown' => $pathStats['devices'],
                    ]
                );
            }

            $this->info(sprintf(
                'Rolled up %d events across %d paths and %d sessions.',
                $events->count(),
                count($stats),
                array_sum(array_column($stats, 'entry_sessions')),
            ));
        }

        // Prune raw events older than the retention window.
        $retentionDays = (int) config('analytics.retention_days', 90);
        $cutoff = now()->subDays($retentionDays);
        $deleted = VisitorEvent::query()->where('timestamp', '<', $cutoff)->delete();

        $this->info("Pruned {$deleted} visitor events older than {$retentionDays} days.");

        return self::SUCCESS;
    }

    /**
     * Fold one day of events into per-path totals, reconstructing sessions on the way.
     *
     * `sessions` counts the sessions that *entered* on a path and `bounces` counts
     * the ones that loaded nothing else. Because every session enters exactly one
     * path, summing those two columns across paths gives the site-wide figures the
     * dashboard headline reports.
     *
     * @param Collection<int, VisitorEvent> $events
     *
     * @return array<string, array{views: int, visitors: array<string, true>, entry_sessions: int, bounces: int, duration: int, duration_count: int, sources: array<string, int>, devices: array<string, int>}>
     */
    private function aggregate(Collection $events, int $windowMinutes): array
    {
        $stats = [];

        foreach ($events as $event) {
            $path = $event->path;

            $stats[$path] ??= [
                'views' => 0,
                'visitors' => [],
                'entry_sessions' => 0,
                'bounces' => 0,
                'duration' => 0,
                'duration_count' => 0,
                'sources' => [],
                'devices' => [],
            ];

            $stats[$path]['views']++;
            $stats[$path]['visitors'][$event->visitor_hash] = true;

            $source = $event->source instanceof TrafficSource
                ? $event->source->value
                : (string) $event->source;
            $stats[$path]['sources'][$source] = ($stats[$path]['sources'][$source] ?? 0) + 1;

            $device = (string) $event->device_type;
            $stats[$path]['devices'][$device] = ($stats[$path]['devices'][$device] ?? 0) + 1;
        }

        foreach ($this->sessions($events, $windowMinutes) as $session) {
            $entryPath = $session->first()->path;

            if (! isset($stats[$entryPath])) {
                continue;
            }

            $stats[$entryPath]['entry_sessions']++;

            if ($session->count() === 1) {
                $stats[$entryPath]['bounces']++;

                continue;
            }

            $stats[$entryPath]['duration'] += $session->first()->timestamp->diffInSeconds($session->last()->timestamp, true);
            $stats[$entryPath]['duration_count']++;
        }

        return $stats;
    }

    /**
     * Split one day of events into sessions of consecutive page-views.
     *
     * A token is reused across sessions, so the boundary is the idle gap rather
     * than the token itself: anything longer than the configured window opens a
     * new session with its own entry page.
     *
     * @param Collection<int, VisitorEvent> $events
     *
     * @return array<int, Collection<int, VisitorEvent>>
     */
    private function sessions(Collection $events, int $windowMinutes): array
    {
        $sessions = [];

        foreach ($events->groupBy('session_token') as $tokenEvents) {
            $current = collect();
            $previous = null;

            foreach ($tokenEvents->sortBy('timestamp') as $event) {
                // Carbon 3 returns signed differences, so the gap has to be read
                // absolutely or every forward gap looks like a negative number.
                $isNewSession = $previous !== null
                    && $event->timestamp->diffInMinutes($previous, true) > $windowMinutes;

                if ($isNewSession && $current->isNotEmpty()) {
                    $sessions[] = $current;
                    $current = collect();
                }

                $current->push($event);
                $previous = $event->timestamp;
            }

            if ($current->isNotEmpty()) {
                $sessions[] = $current;
            }
        }

        return $sessions;
    }
}
