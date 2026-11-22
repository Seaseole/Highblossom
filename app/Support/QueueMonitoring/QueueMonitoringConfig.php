<?php

declare(strict_types=1);

namespace App\Support\QueueMonitoring;

/**
 * Immutable queue monitoring settings.
 *
 * Read from config/queue-monitoring.php so thresholds and recipients are typed
 * in one place instead of loose config keys at every call site.
 */
final readonly class QueueMonitoringConfig
{
    /**
     * Create a new configuration instance.
     *
     * @param list<string> $alertEmails
     */
    public function __construct(
        public int $slowThresholdSeconds,
        public array $alertEmails,
    ) {}

    /**
     * Read the current configuration.
     */
    public static function fromConfig(): self
    {
        return new self(
            (int) config('queue-monitoring.slow_threshold_seconds', 60),
            array_values(array_filter((array) config('queue-monitoring.alert_emails', []))),
        );
    }
}
