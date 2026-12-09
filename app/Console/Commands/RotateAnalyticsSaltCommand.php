<?php

declare(strict_types=1);

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

/**
 * Rotate the salt used to hash visitor IPs + user-agents.
 *
 * The analytics beacon hashes IP+UA with a daily-rotating salt so that a
 * visitor's hash on Monday cannot be correlated with their hash on Tuesday.
 * This command generates a fresh random salt and stores it in the cache
 * under the key the TrackVisitorEventController reads from.
 */
final class RotateAnalyticsSaltCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'analytics:rotate-salt';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate a new visitor-hash salt so analytics IDs cannot be correlated across days';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $salt = Str::random(64);

        // Store without expiration — the next rotation overwrites it.
        Cache::forever('analytics_visitor_salt', $salt);

        $this->info('Analytics visitor salt rotated.');

        return self::SUCCESS;
    }
}
