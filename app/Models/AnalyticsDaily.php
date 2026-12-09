<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['date', 'path', 'views', 'unique_visitors', 'sessions', 'bounces', 'avg_duration_seconds', 'sources', 'device_breakdown'])]
/**
 * Pre-aggregated daily analytics for a single path.
 * Maps to the `analytics_daily` database table.
 *
 * Populated by the `analytics:rollup` command. The admin dashboard reads
 * exclusively from this table so queries stay fast regardless of raw event volume.
 */
final class AnalyticsDaily extends Model
{
    /**
     * The table name is singular; Eloquent would otherwise pluralise it to
     * `analytics_dailies`, which does not exist.
     *
     * @var string
     */
    protected $table = 'analytics_daily';

    /**
     * Get the attributes that should be cast.
     *
     * `date` is deliberately left uncast: Eloquent's date cast serialises to
     * `Y-m-d H:i:s`, and SQLite compares that string as text, so a rollup row
     * written as `2026-12-05 00:00:00` would never match a `Y-m-d` range filter.
     * Keeping it a plain `Y-m-d` string keeps the dashboard queries dialect-safe.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'sources' => 'array',
            'device_breakdown' => 'array',
        ];
    }

    /**
     * Bounce rate as a percentage (0–100).
     *
     * A bounce is a session with exactly one page-view. Returns 0 when there
     * are no sessions to avoid division by zero.
     */
    public function bounceRate(): float
    {
        if ($this->sessions === 0) {
            return 0.0;
        }

        return round(($this->bounces / $this->sessions) * 100, 2);
    }
}
