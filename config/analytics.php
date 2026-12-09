<?php

declare(strict_types=1);

return [

    /*
    |--------------------------------------------------------------------------
    | Analytics Collection
    |--------------------------------------------------------------------------
    |
    | Master switch for the visitor analytics pipeline. When disabled, the
    | beacon script is still loaded but sends no requests, and the rollup
    | command exits early.
    |
    */

    'enabled' => (bool) env('ANALYTICS_ENABLED', true),

    /*
    |--------------------------------------------------------------------------
    | Raw Event Retention
    |--------------------------------------------------------------------------
    |
    | Visitor events older than this many days are deleted during the daily
    | rollup. The aggregated `analytics_daily` rows are kept indefinitely.
    |
    */

    'retention_days' => (int) env('ANALYTICS_RETENTION_DAYS', 90),

    /*
    |--------------------------------------------------------------------------
    | Session Window
    |--------------------------------------------------------------------------
    |
    | Two page-views from the same session token that are more than this many
    | minutes apart are treated as separate sessions for bounce-rate purposes.
    |
    */

    'session_window_minutes' => (int) env('ANALYTICS_SESSION_WINDOW', 30),

    /*
    |--------------------------------------------------------------------------
    | Hash Salt Rotation
    |--------------------------------------------------------------------------
    |
    | The visitor hash salt rotates on this interval so visitors cannot be
    | correlated across days. The rotation command runs at midnight; the
    | value here is informational for documentation.
    |
    */

    'hash_salt_rotation_hours' => (int) env('ANALYTICS_SALT_ROTATION_HOURS', 24),

    /*
    |--------------------------------------------------------------------------
    | API Throttle
    |--------------------------------------------------------------------------
    |
    | Rate limit applied to the `/api/analytics/track` endpoint. Format
    | matches Laravel's throttle middleware: "requests,minutes".
    |
    */

    'throttle' => env('ANALYTICS_THROTTLE', '60,1'),

];
