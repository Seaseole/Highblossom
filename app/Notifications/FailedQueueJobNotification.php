<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Mail\FailedQueueJobMail;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

/**
 * Notification sent when a queue job fails.
 *
 * Alerts developers immediately so a broken worker or a recurring exception
 * is noticed without watching the failed-jobs table.
 */
final class FailedQueueJobNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new notification instance.
     *
     * @param array<string, mixed> $diagnostics
     */
    public function __construct(
        private readonly string $jobName,
        private readonly string $queueName,
        private readonly string $connectionName,
        private readonly string $exceptionClass,
        private readonly string $exceptionMessage,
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
    public function toMail($notifiable): FailedQueueJobMail
    {
        return (new FailedQueueJobMail(
            $this->jobName,
            $this->queueName,
            $this->connectionName,
            $this->exceptionClass,
            $this->exceptionMessage,
            $this->diagnostics,
        ))->to($notifiable->routeNotificationFor('mail', $this) ?? $notifiable->email);
    }
}
