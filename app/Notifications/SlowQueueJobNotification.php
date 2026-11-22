<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Mail\SlowQueueJobMail;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

/**
 * Notification sent when a queue job runs longer than the configured threshold.
 *
 * Alerts developers about slow-running queue jobs that may indicate
 * performance issues or need optimization.
 */
final class SlowQueueJobNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new notification instance.
     *
     * @param array<string, mixed> $diagnostics
     */
    public function __construct(
        private readonly string $jobName,
        private readonly float $durationSeconds,
        private readonly string $queueName,
        private readonly string $connectionName,
        private readonly int $thresholdSeconds,
        private readonly array $diagnostics = [],
    ) {}

    /**
     * Get the notification's delivery channels.
     *
     * @param mixed $notifiable
     *
     * @return array<int, string>
     */
    public function via($notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param mixed $notifiable
     */
    public function toMail($notifiable): SlowQueueJobMail
    {
        return (new SlowQueueJobMail(
            $this->jobName,
            $this->durationSeconds,
            $this->queueName,
            $this->connectionName,
            $this->thresholdSeconds,
            $this->diagnostics,
        ))->to($notifiable->routeNotificationFor('mail', $this) ?? $notifiable->email);
    }
}
