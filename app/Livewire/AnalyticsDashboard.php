<?php

declare(strict_types=1);

namespace App\Livewire;

use App\Services\AnalyticsService;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;
use Livewire\Attributes\Computed;
use Livewire\Component;

/**
 * Admin analytics dashboard rendering visitor metrics from pre-aggregated data.
 *
 * Reads exclusively from the `analytics_daily` table via AnalyticsService.
 * All numbers are real counts — no percentages without their two absolutes,
 * following the day-desk semantics contract from DESIGN.md.
 *
 * The range is a filter, not a claim: `from`/`to` are public because the date
 * fields bind to them, so every read re-checks them here rather than trusting
 * what arrived from the browser. They used to be `#[Locked]`, which meant the
 * two date inputs silently did nothing — a control that looks live and is not
 * is worse than no control at all.
 */
final class AnalyticsDashboard extends Component
{
    /** The longest window a reader may ask for, in days. */
    private const MAX_DAYS = 366;

    /** The windows the preset row offers, in days. */
    private const PRESETS = [7, 30, 90];

    public string $from;

    public string $to;

    /** Which preset the current range matches, or `custom` for a hand-picked pair. */
    public string $preset = '30';

    /**
     * Set default date range (last 30 days) on mount.
     */
    public function mount(): void
    {
        abort_unless(Gate::allows('view analytics'), 403);

        $this->applyDays(30);
    }

    /**
     * Jump to one of the offered windows, counted back from today.
     *
     * The dates are computed here rather than sent from the browser, so a
     * preset can never mean a different window than the label says.
     */
    public function setRange(string $preset): void
    {
        $days = (int) $preset;

        if (! in_array($days, self::PRESETS, true)) {
            return;
        }

        $this->applyDays($days);
    }

    /**
     * Apply a hand-picked pair of dates.
     */
    public function applyRange(): void
    {
        $this->normaliseRange();
    }

    /**
     * Headline aggregate metrics for the selected period.
     *
     * @return array{views: int, unique_visitors: int, sessions: int, bounces: int, bounce_rate: float}
     */
    #[Computed]
    public function overview(): array
    {
        return app(AnalyticsService::class)->getOverview(
            Carbon::parse($this->from),
            Carbon::parse($this->to)
        );
    }

    /**
     * The same figures over the window of equal length immediately before.
     *
     * A count with nothing to compare it to is a number, not a finding: this is
     * what lets the readout say whether the period was busier or quieter than
     * the one before it.
     *
     * @return array{views: int, unique_visitors: int, sessions: int, bounces: int, bounce_rate: float}
     */
    #[Computed]
    public function previous(): array
    {
        $to = Carbon::parse($this->from)->subDay();
        $from = $to->copy()->subDays($this->days() - 1);

        return app(AnalyticsService::class)->getOverview($from, $to);
    }

    /**
     * Top pages by view count.
     */
    #[Computed]
    public function topPages(): Collection
    {
        return app(AnalyticsService::class)->getTopPages(
            10,
            Carbon::parse($this->from),
            Carbon::parse($this->to)
        );
    }

    /**
     * Traffic source breakdown.
     *
     * @return array<string, int>
     */
    #[Computed]
    public function sources(): array
    {
        return app(AnalyticsService::class)->getSourceBreakdown(
            Carbon::parse($this->from),
            Carbon::parse($this->to)
        );
    }

    /**
     * Daily timeline for chart rendering.
     */
    #[Computed]
    public function timeline(): Collection
    {
        return app(AnalyticsService::class)->getTimeline(
            Carbon::parse($this->from),
            Carbon::parse($this->to)
        );
    }

    /**
     * Device split across the selected period.
     *
     * @return array<string, int>
     */
    #[Computed]
    public function devices(): array
    {
        return app(AnalyticsService::class)->getDeviceBreakdown(
            Carbon::parse($this->from),
            Carbon::parse($this->to)
        );
    }

    /**
     * Quote submissions and booking starts per day for the conversion panel.
     */
    #[Computed]
    public function conversions(): Collection
    {
        return app(AnalyticsService::class)->getConversions(
            Carbon::parse($this->from),
            Carbon::parse($this->to)
        );
    }

    /**
     * The plot: one column per day, sized against the busiest day in the range.
     *
     * The axis is built here rather than in the template, because a chart whose
     * scale and whose labels are computed in two places is a chart that can
     * disagree with itself. `tick` marks the days that carry a date under the
     * baseline: every fifth day, the first and the last, so a 30-day window does
     * not print thirty numbers nobody can read.
     *
     * @return array{days: array<int, array<string, mixed>>, peak: int, peak_label: string|null, total: int}
     */
    #[Computed]
    public function plot(): array
    {
        $timeline = $this->timeline;
        $peak = (int) $timeline->max('views');
        $last = $timeline->count() - 1;
        // Roughly eight dates under the baseline however long the window is: a
        // 30-day plot does not print thirty numbers nobody can read, and a
        // seven-day plot does not hide four of its seven days.
        $step = max(1, (int) ceil($timeline->count() / 8));
        $weekday = $timeline->count() <= 7;
        $days = [];

        foreach ($timeline->values() as $index => $day) {
            $moment = Carbon::parse($day['date']);

            $days[] = [
                'date' => $day['date'],
                'value' => $day['views'],
                'position' => $peak > 0 ? round($day['views'] / $peak * 100, 2) : 0.0,
                // A week is read by its days, a month by its dates.
                'label' => $weekday ? $moment->format('D') : $moment->format('j'),
                'full' => $moment->format('j M'),
                'tick' => $index % $step === 0 || $index === $last,
                'is_peak' => $peak > 0 && $day['views'] === $peak,
            ];
        }

        $peakLabel = null;

        if ($peak > 0) {
            $busiest = $timeline->firstWhere('views', $peak);
            $peakLabel = $busiest === null ? null : Carbon::parse($busiest['date'])->format('j M');
        }

        return [
            'days' => $days,
            'peak' => $peak,
            'peak_label' => $peakLabel,
            'total' => (int) $timeline->sum('views'),
        ];
    }

    /**
     * Quotes and bookings recorded in the range, and what they are worth per visit.
     *
     * @return array{quotes: int, bookings: int, days: Collection<int, array{date: string, quotes: int, bookings: int}>, per_hundred: float|null}
     */
    #[Computed]
    public function outcome(): array
    {
        $conversions = $this->conversions;
        $quotes = (int) $conversions->sum('quotes');
        $bookings = (int) $conversions->sum('bookings');
        $views = $this->overview['views'];

        return [
            'quotes' => $quotes,
            'bookings' => $bookings,
            'days' => $conversions->filter(
                static fn (array $day): bool => $day['quotes'] > 0 || $day['bookings'] > 0
            )->values(),
            // Only stated when there is a denominator: a rate over no visits is
            // not a small number, it is no number at all.
            'per_hundred' => $views > 0 ? round(($quotes + $bookings) / $views * 100, 2) : null,
        ];
    }

    /**
     * Whether the range holds anything to draw at all.
     */
    #[Computed]
    public function hasTraffic(): bool
    {
        return $this->overview['views'] > 0;
    }

    /**
     * How many days the range covers, inclusive.
     */
    public function days(): int
    {
        return (int) Carbon::parse($this->from)->diffInDays(Carbon::parse($this->to)) + 1;
    }

    /**
     * The range in words, for the line under the page title.
     */
    #[Computed]
    public function rangeLabel(): string
    {
        $from = Carbon::parse($this->from);
        $to = Carbon::parse($this->to);

        if ($from->isSameDay($to)) {
            return $from->format('j M Y');
        }

        return $from->format('j M').' – '.$to->format('j M Y');
    }

    /**
     * Render the dashboard view.
     */
    public function render(): View
    {
        abort_unless(Gate::allows('view analytics'), 403);

        return view('livewire.analytics-dashboard');
    }

    /**
     * Point the range at the last `$days` days, today included.
     */
    private function applyDays(int $days): void
    {
        $this->to = Carbon::now()->toDateString();
        $this->from = Carbon::now()->subDays($days - 1)->toDateString();
        $this->preset = (string) $days;
    }

    /**
     * Keep a hand-picked pair inside the range the page can honestly draw.
     *
     * Anything unparseable falls back to the preset the reader was last on, so a
     * cleared date field cannot empty the page; a backwards pair is read in the
     * order the dates imply; and a window longer than a year is trimmed from the
     * start rather than refused.
     */
    private function normaliseRange(): void
    {
        try {
            $from = Carbon::parse($this->from)->startOfDay();
            $to = Carbon::parse($this->to)->startOfDay();
        } catch (\Throwable) {
            $this->applyDays($this->preset === 'custom' ? 30 : (int) $this->preset);

            return;
        }

        if ($to->lessThan($from)) {
            [$from, $to] = [$to, $from];
        }

        if ($from->diffInDays($to) + 1 > self::MAX_DAYS) {
            $from = $to->copy()->subDays(self::MAX_DAYS - 1);
        }

        $this->from = $from->toDateString();
        $this->to = $to->toDateString();
        $this->preset = in_array($this->days(), self::PRESETS, true) ? (string) $this->days() : 'custom';
    }
}
