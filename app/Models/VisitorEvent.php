<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\TrafficSource;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['visitor_hash', 'session_token', 'path', 'referrer', 'source', 'utm_source', 'utm_medium', 'utm_campaign', 'device_type', 'browser', 'os', 'country_code', 'timestamp'])]
/**
 * One immutable row per page-view beacon from the public site.
 * Maps to the `visitor_events` database table.
 *
 * No PII is stored. The visitor hash is a salted SHA-256 that rotates daily,
 * and the session token is a client-side sessionStorage value. Rows are pruned
 * after the configured retention window once rolled up into AnalyticsDaily.
 */
final class VisitorEvent extends Model
{
    /**
     * Events are append-only; no updated_at column exists.
     *
     * @var bool
     */
    public $timestamps = false;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'source' => TrafficSource::class,
            'timestamp' => 'datetime',
        ];
    }

    /**
     * Restrict to events within a date range.
     *
     * @param Builder<self> $query
     */
    public function scopeInPeriod(Builder $query, Carbon $from, Carbon $to): Builder
    {
        return $query->whereBetween('timestamp', [$from, $to]);
    }

    /**
     * Restrict to events for a specific path.
     *
     * @param Builder<self> $query
     */
    public function scopeForPath(Builder $query, string $path): Builder
    {
        return $query->where('path', $path);
    }
}
