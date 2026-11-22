<?php

declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| Queue monitoring
|--------------------------------------------------------------------------
|
| Settings for the slow-job and failed-job watchers registered by
| App\Providers\QueueMonitoringServiceProvider. Alerts are sent immediately
| (never queued) so they still arrive when the queue itself is unhealthy.
|
*/

return [

    /*
    |--------------------------------------------------------------------------
    | Slow job threshold
    |--------------------------------------------------------------------------
    |
    | A job running longer than this many seconds is logged as a warning and
    | alerted on. Raise it if legitimately long jobs (imports, video renders)
    | should not trigger alerts.
    |
    */

    'slow_threshold_seconds' => (int) env('QUEUE_SLOW_JOB_THRESHOLD', 60),

    /*
    |--------------------------------------------------------------------------
    | Alert recipients
    |--------------------------------------------------------------------------
    |
    | Comma-separated list of addresses notified about slow and failed jobs.
    | Leave empty to log only.
    |
    */

    'alert_emails' => array_values(array_filter(array_map(
        'trim',
        explode(',', (string) env('QUEUE_ALERT_EMAILS', 'eugeneseasole@gmail.com')),
    ))),

];
