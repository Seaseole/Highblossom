<?php

declare(strict_types=1);

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

/**
 * Mailable sent when a queue job runs longer than the configured threshold.
 *
 * Alerts developers about slow-running queue jobs that may indicate
 * performance issues or need optimization.
 */
final class SlowQueueJobMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @param array<string, mixed> $diagnostics
     */
    public function __construct(
        public readonly string $jobName,
        public readonly float $durationSeconds,
        public readonly string $queueName,
        public readonly string $connectionName,
        public readonly int $thresholdSeconds,
        public readonly array $diagnostics = [],
    ) {}

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build(): self
    {
        return $this->subject('Slow Queue Job Detected')
            ->view('emails.slow-queue-job');
    }
}
