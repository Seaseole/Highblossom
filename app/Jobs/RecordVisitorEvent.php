<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Models\VisitorEvent;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

/**
 * Persist a single visitor page-view event asynchronously.
 *
 * Dispatched by the track endpoint so the HTTP response is never blocked
 * by a database write. The uniqueness constraint prevents double-fires
 * from the same session hitting the same path within the same second.
 */
class RecordVisitorEvent implements ShouldBeUnique, ShouldQueue
{
    use Queueable;

    /**
     * The number of seconds the job can run before timing out.
     */
    public int $timeout = 30;

    /**
     * The number of times the job may be attempted.
     */
    public int $tries = 3;

    /**
     * The number of seconds to keep the job unique.
     */
    public int $uniqueFor = 60;

    /**
     * Create a new job instance.
     *
     * @param string      $visitorHash  Salted SHA-256 of IP + UA.
     * @param string      $sessionToken Client-side session identifier.
     * @param string      $path         Request path without query string.
     * @param string|null $referrer     Full referrer URL when available.
     * @param string      $source       Traffic source classification.
     * @param string|null $utmSource    UTM source parameter.
     * @param string|null $utmMedium    UTM medium parameter.
     * @param string|null $utmCampaign  UTM campaign parameter.
     * @param string      $deviceType   Parsed device category.
     * @param string|null $browser      Parsed browser name.
     * @param string|null $os           Parsed operating system.
     * @param string|null $countryCode  ISO 3166-1 alpha-2 country code.
     * @param string      $timestamp    ISO 8601 timestamp of the event.
     */
    public function __construct(
        public readonly string $visitorHash,
        public readonly string $sessionToken,
        public readonly string $path,
        public readonly ?string $referrer,
        public readonly string $source,
        public readonly ?string $utmSource,
        public readonly ?string $utmMedium,
        public readonly ?string $utmCampaign,
        public readonly string $deviceType,
        public readonly ?string $browser,
        public readonly ?string $os,
        public readonly ?string $countryCode,
        public readonly string $timestamp,
    ) {}

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        VisitorEvent::create([
            'visitor_hash' => $this->visitorHash,
            'session_token' => $this->sessionToken,
            'path' => $this->path,
            'referrer' => $this->referrer,
            'source' => $this->source,
            'utm_source' => $this->utmSource,
            'utm_medium' => $this->utmMedium,
            'utm_campaign' => $this->utmCampaign,
            'device_type' => $this->deviceType,
            'browser' => $this->browser,
            'os' => $this->os,
            'country_code' => $this->countryCode,
            'timestamp' => $this->timestamp,
        ]);
    }

    /**
     * The unique ID for the job.
     *
     * Prevents duplicate inserts when the beacon fires twice for the
     * same session + path within the uniqueness window.
     */
    public function uniqueId(): string
    {
        return hash('sha256', $this->sessionToken.'|'.$this->path.'|'.$this->timestamp);
    }
}
