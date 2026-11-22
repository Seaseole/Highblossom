<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Notifications\SlowQueueJobNotification;
use App\Support\QueueMonitoring\QueueMonitoringConfig;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Notification;

#[Signature('app:send-slow-queue-test-notification {jobName : The name of the slow job} {duration : Duration in seconds} {queue? : Queue name} {connection? : Connection name}')]
#[Description('Send a test SlowQueueJobNotification')]
class SendSlowQueueTestNotification extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $jobName = $this->argument('jobName');
        $duration = (float) $this->argument('duration');
        $queueName = $this->argument('queue') ?: 'default';
        $connectionName = $this->argument('connection') ?: 'redis';
        $config = QueueMonitoringConfig::fromConfig();

        if ($config->alertEmails === []) {
            $this->warn('No alert recipients configured (QUEUE_ALERT_EMAILS); nothing sent.');

            return self::SUCCESS;
        }

        $this->info('Sending test SlowQueueJobNotification...');
        $this->line("Job Name: {$jobName}");
        $this->line("Queue: {$queueName}");
        $this->line("Connection: {$connectionName}");
        $this->line("Duration: {$duration} seconds");

        Notification::route('mail', $config->alertEmails)
            ->notifyNow(new SlowQueueJobNotification($jobName, $duration, $queueName, $connectionName, $config->slowThresholdSeconds));

        $this->info('✓ Test notification sent successfully to '.implode(', ', $config->alertEmails));

        return self::SUCCESS;
    }
}
