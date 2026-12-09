<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Enums\DeviceType;
use App\Enums\TrafficSource;
use App\Jobs\RecordVisitorEvent;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

/**
 * Receive a page-view beacon from the public site and queue it for storage.
 *
 * Unauthenticated and throttled at the route level. The visitor hash is a
 * salted SHA-256 of IP + user-agent; the salt rotates daily so hashes cannot
 * be correlated across days. No PII is ever persisted.
 */
final class TrackVisitorEventController
{
    /**
     * Handle the incoming analytics beacon.
     */
    public function __invoke(Request $request): JsonResponse
    {
        if (! config('analytics.enabled', true)) {
            return response()->json(null, 204);
        }

        $validated = $request->validate([
            'path' => ['required', 'string', 'max:512'],
            'referrer' => ['nullable', 'string', 'max:512'],
            'session_token' => ['nullable', 'string', 'max:64'],
            'utm_source' => ['nullable', 'string', 'max:255'],
            'utm_medium' => ['nullable', 'string', 'max:255'],
            'utm_campaign' => ['nullable', 'string', 'max:255'],
        ]);

        $ip = $request->ip() ?? '0.0.0.0';
        $ua = $request->userAgent() ?? '';
        // Same key the `analytics:rotate-salt` command writes, so a scheduled rotation
        // takes effect immediately instead of waiting for this TTL to expire.
        $salt = Cache::remember('analytics_visitor_salt', now()->addHours(
            (int) config('analytics.hash_salt_rotation_hours', 24)
        ), fn (): string => bin2hex(random_bytes(32)));

        $visitorHash = hash('sha256', $ip.'|'.$ua.'|'.$salt);
        $sessionToken = $validated['session_token'] ?? hash('sha256', $visitorHash.'|'.now()->format('Y-m-d-H'));

        $source = $this->resolveSource($validated['referrer'] ?? null, $validated['utm_source'] ?? null);
        $device = $this->parseDevice($ua);

        RecordVisitorEvent::dispatch(
            visitorHash: $visitorHash,
            sessionToken: $sessionToken,
            path: $validated['path'],
            referrer: $validated['referrer'] ?? null,
            source: $source->value,
            utmSource: $validated['utm_source'] ?? null,
            utmMedium: $validated['utm_medium'] ?? null,
            utmCampaign: $validated['utm_campaign'] ?? null,
            deviceType: $device->value,
            browser: $this->parseBrowser($ua),
            os: $this->parseOs($ua),
            countryCode: null,
            timestamp: now()->toDateTimeString(),
        );

        return response()->json(null, 204);
    }

    /**
     * Classify the traffic source from referrer and UTM parameters.
     */
    private function resolveSource(?string $referrer, ?string $utmSource): TrafficSource
    {
        if ($utmSource !== null && $utmSource !== '') {
            return match (true) {
                str_contains(strtolower($utmSource), 'facebook') || str_contains(strtolower($utmSource), 'instagram') || str_contains(strtolower($utmSource), 'twitter') || str_contains(strtolower($utmSource), 'tiktok') => TrafficSource::SOCIAL,
                str_contains(strtolower($utmSource), 'google') || str_contains(strtolower($utmSource), 'bing') => TrafficSource::PAID,
                str_contains(strtolower($utmSource), 'mail') || str_contains(strtolower($utmSource), 'newsletter') => TrafficSource::EMAIL,
                default => TrafficSource::PAID,
            };
        }

        if ($referrer === null || $referrer === '') {
            return TrafficSource::DIRECT;
        }

        $host = strtolower((string) parse_url($referrer, PHP_URL_HOST));

        if ($host === '') {
            return TrafficSource::DIRECT;
        }

        // Same-domain referrers are direct navigation.
        $appHost = strtolower((string) parse_url(config('app.url', ''), PHP_URL_HOST));
        if ($host === $appHost) {
            return TrafficSource::DIRECT;
        }

        $searchEngines = ['google.', 'bing.', 'yahoo.', 'duckduckgo.', 'baidu.', 'yandex.'];
        foreach ($searchEngines as $engine) {
            if (str_contains($host, $engine)) {
                return TrafficSource::ORGANIC;
            }
        }

        $socialDomains = ['facebook.com', 'instagram.com', 'twitter.com', 'x.com', 'tiktok.com', 'linkedin.com', 'pinterest.com', 'youtube.com', 'reddit.com'];
        foreach ($socialDomains as $social) {
            if (str_contains($host, $social)) {
                return TrafficSource::SOCIAL;
            }
        }

        return TrafficSource::REFERRAL;
    }

    /**
     * Parse device type from user agent.
     */
    private function parseDevice(string $ua): DeviceType
    {
        if ($ua === '') {
            return DeviceType::UNKNOWN;
        }

        $lower = strtolower($ua);

        if (preg_match('/bot|crawl|spider|slurp|mediapartners/i', $ua)) {
            return DeviceType::BOT;
        }

        if (str_contains($lower, 'mobile') || str_contains($lower, 'android') || str_contains($lower, 'iphone')) {
            return DeviceType::MOBILE;
        }

        if (str_contains($lower, 'tablet') || str_contains($lower, 'ipad')) {
            return DeviceType::TABLET;
        }

        return DeviceType::DESKTOP;
    }

    /**
     * Extract browser name from user agent (best-effort, no external library).
     */
    private function parseBrowser(string $ua): ?string
    {
        if ($ua === '') {
            return null;
        }

        $browsers = [
            'Edg' => 'Edge',
            'OPR' => 'Opera',
            'Chrome' => 'Chrome',
            'Firefox' => 'Firefox',
            'Safari' => 'Safari',
        ];

        foreach ($browsers as $needle => $name) {
            if (str_contains($ua, $needle)) {
                return $name;
            }
        }

        return 'Other';
    }

    /**
     * Extract OS name from user agent (best-effort, no external library).
     */
    private function parseOs(string $ua): ?string
    {
        if ($ua === '') {
            return null;
        }

        $osPatterns = [
            'Windows NT 10' => 'Windows 10+',
            'Windows NT 6' => 'Windows',
            'Macintosh' => 'macOS',
            'iPhone' => 'iOS',
            'iPad' => 'iPadOS',
            'Android' => 'Android',
            'Linux' => 'Linux',
        ];

        foreach ($osPatterns as $needle => $name) {
            if (str_contains($ua, $needle)) {
                return $name;
            }
        }

        return 'Other';
    }
}
