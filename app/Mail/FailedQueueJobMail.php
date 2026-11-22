<?php

declare(strict_types=1);

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

/**
 * Mailable sent when a queue job fails.
 *
 * Alerts developers immediately so a broken worker or a recurring exception
 * is noticed without watching the failed-jobs table.
 */
final class FailedQueueJobMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @param array<string, mixed> $diagnostics
     */
    public function __construct(
        public readonly string $jobName,
        public readonly string $queueName,
        public readonly string $connectionName,
        public readonly string $exceptionClass,
        public readonly string $exceptionMessage,
        public readonly array $diagnostics = [],
    ) {}

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build(): self
    {
        return $this->subject('Queue Job Failed')
            ->view('emails.failed-queue-job');
    }
}
