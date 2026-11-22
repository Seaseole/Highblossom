<?php

declare(strict_types=1);

namespace App\Providers;

use App\Notifications\FailedQueueJobNotification;
use App\Notifications\SlowQueueJobNotification;
use App\Support\QueueMonitoring\QueueMonitoringConfig;
use Carbon\CarbonInterval;
use Illuminate\Queue\Events\JobFailed;
use Illuminate\Queue\Jobs\Job;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\ServiceProvider;

/**
 * Queue monitoring service provider.
 *
 * Watches job runtime and failures in one place: slow jobs are logged and
 * alerted with enough diagnostics to find the payload, failed jobs are
 * alerted immediately. Thresholds and recipients come from
 * config/queue-monitoring.php.
 */
final class QueueMonitoringServiceProvider extends ServiceProvider
{
    /**
     * Register the queue watchers.
     */
    public function boot(): void
    {
        Queue::whenJobRunsLongerThan(
            CarbonInterval::seconds(QueueMonitoringConfig::fromConfig()->slowThresholdSeconds),
            function (Job $job, float $duration): void {
                $this->alertSlowJob($job, $duration);
            }
        );

        Queue::failing(function (JobFailed $event): void {
            $this->alertFailedJob($event);
        });
    }

    /**
     * Log and alert on a job that exceeded the slow threshold.
     *
     * @param float $duration Milliseconds, as reported by the worker.
     */
    private function alertSlowJob(Job $job, float $duration): void
    {
        $config = QueueMonitoringConfig::fromConfig();
        $durationSeconds = round($duration / 1000, 2);
        $diagnostics = $this->diagnostics($job);

        Log::warning('Slow queue job detected', [
            'job' => $job->resolveName(),
            'queue' => $job->getQueue(),
            'connection' => $job->getConnectionName(),
            'duration_ms' => $duration,
            'duration_seconds' => $durationSeconds,
            'threshold_seconds' => $config->slowThresholdSeconds,
            ...$diagnostics,
        ]);

        if ($config->alertEmails !== []) {
            // notifyNow: an alert must not queue behind the worker it reports on.
            Notification::route('mail', $config->alertEmails)->notifyNow(new SlowQueueJobNotification(
                $job->resolveName(),
                $durationSeconds,
                $job->getQueue(),
                $job->getConnectionName(),
                $config->slowThresholdSeconds,
                $diagnostics,
            ));
        }
    }

    /**
     * Log and alert on a failed job.
     */
    private function alertFailedJob(JobFailed $event): void
    {
        $config = QueueMonitoringConfig::fromConfig();

        /** @var Job $job */
        $job = $event->job;
        $diagnostics = $this->diagnostics($job);

        Log::error('Queue job failed', [
            'job' => $job->resolveName(),
            'queue' => $job->getQueue(),
            'connection' => $event->connectionName,
            'exception' => $event->exception::class,
            'message' => $event->exception->getMessage(),
            ...$diagnostics,
        ]);

        if ($config->alertEmails !== []) {
            // notifyNow: a broken queue would otherwise swallow its own alert.
            Notification::route('mail', $config->alertEmails)->notifyNow(new FailedQueueJobNotification(
                $job->resolveName(),
                $job->getQueue(),
                $event->connectionName,
                $event->exception::class,
                $event->exception->getMessage(),
                $diagnostics,
            ));
        }
    }

    /**
     * Troubleshooting context shared by both alert types.
     *
     * @return array<string, mixed>
     */
    private function diagnostics(Job $job): array
    {
        return [
            'job_id' => $job->getJobId(),
            'uuid' => $job->payload()['uuid'] ?? null,
            'attempts' => $job->attempts(),
            'max_tries' => $job->maxTries(),
            'timeout_seconds' => $job->timeout(),
        ];
    }
}
