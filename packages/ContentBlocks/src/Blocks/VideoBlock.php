<?php

declare(strict_types=1);

namespace Highblossom\ContentBlocks\Blocks;

use Highblossom\ContentBlocks\Services\AbstractBlock;
use Highblossom\ContentBlocks\Support\MediaUrl;

/**
 * Video block supporting YouTube, Vimeo, Dailymotion, Facebook, and local files.
 */
class VideoBlock extends AbstractBlock
{
    /**
     * Get the block type identifier.
     */
    public function getType(): string
    {
        return 'video';
    }

    /**
     * Get the validation rules for this block.
     */
    public function getValidationRules(): array
    {
        return [
            'src' => ['nullable', 'string', 'max:2048', $this->safeMediaUrlRule()],
            'type' => 'nullable|string',
            'poster' => ['nullable', 'string', 'max:2048', $this->safeMediaUrlRule()],
            'autoplay' => 'nullable|boolean',
            'controls' => 'nullable|boolean',
            'class' => 'nullable|string',
        ];
    }

    /**
     * Build a rule allowing only http(s), temp-upload, and relative media URLs.
     *
     * Rejects javascript:/data: and other schemes (including control-character
     * smuggling like "java\nscript:") before they can reach the page as a
     * playable source or poster URL.
     */
    protected function safeMediaUrlRule(): \Closure
    {
        return function (string $attribute, mixed $value, \Closure $fail): void {
            if (! is_string($value) || $value === '') {
                return;
            }

            if (preg_match('/[\x00-\x1F\x7F]/', $value) === 1) {
                $fail('The :attribute contains invalid characters.');

                return;
            }

            if (preg_match('/^([a-z][a-z0-9+.-]*):/i', $value, $matches) === 1
                && ! in_array(strtolower($matches[1]), ['http', 'https', 'temp'], true)) {
                $fail('The :attribute must be an http(s) URL or a relative path.');
            }
        };
    }

    /**
     * Get the default attributes for this block.
     */
    public function getDefaultAttributes(): array
    {
        return [
            'src' => '',
            'type' => '',
            'poster' => '',
            'autoplay' => false,
            'controls' => true,
            'class' => '',
        ];
    }

    /**
     * Get the attribute type casts.
     */
    protected function getAttributeCasts(): array
    {
        return [
            'src' => 'string',
            'type' => 'string',
            'poster' => 'string',
            'autoplay' => 'boolean',
            'controls' => 'boolean',
            'class' => 'string',
        ];
    }

    /**
     * Get data to pass to the view, with media references resolved to URLs.
     *
     * Resolution runs before detection so a bucket-hosted file is classified
     * from the URL it will actually be served from.
     */
    protected function getViewData(array $attributes): array
    {
        $src = MediaUrl::asset($attributes['src'] ?? '') ?? '';
        $poster = MediaUrl::asset($attributes['poster'] ?? '') ?? '';
        $sourceType = $this->detectSourceType($src);

        return array_merge($attributes, [
            'src' => $src,
            'poster' => $poster,
            'source_type' => $sourceType,
            'video_id' => $this->extractVideoId($src),
            'embed_url' => $this->getEmbedUrl($src),
            'full_url' => $this->getFullUrl($src),
            'thumbnail_url' => $this->getThumbnailUrl($src),
            'watch_url' => $this->getWatchUrl($src),
            'player_kind' => $this->getPlayerKind($sourceType, $attributes['type'] ?? ''),
        ]);
    }

    /**
     * Detect the source type from the src string.
     */
    protected function detectSourceType(string $src): string
    {
        if (empty($src)) {
            return 'unknown';
        }

        // Adaptive streaming manifests first: a manifest on our own storage
        // must not be mistaken for a progressive local file.
        if ($this->isHlsUrl($src)) {
            return 'hls';
        }

        if ($this->isDashUrl($src)) {
            return 'dash';
        }

        if ($this->isLocalFilePath($src)) {
            return 'local_file';
        }

        if ($this->isYouTubeUrl($src)) {
            return 'youtube';
        }

        if ($this->isVimeoUrl($src)) {
            return 'vimeo';
        }

        if ($this->isDailymotionUrl($src)) {
            return 'dailymotion';
        }

        if ($this->isFacebookUrl($src)) {
            return 'facebook';
        }

        if ($this->isDirectVideoUrl($src)) {
            return 'direct_url';
        }

        return 'unknown';
    }

    /**
     * Extract video ID for embeddable platforms.
     */
    protected function extractVideoId(string $src): ?string
    {
        $type = $this->detectSourceType($src);

        return match ($type) {
            'youtube' => $this->extractYouTubeId($src),
            'vimeo' => $this->extractVimeoId($src),
            'dailymotion' => $this->extractDailymotionId($src),
            'facebook' => $src,
            default => null,
        };
    }

    /**
     * Get embed URL for iframe-based platforms.
     */
    protected function getEmbedUrl(string $src): ?string
    {
        $type = $this->detectSourceType($src);
        $videoId = $this->extractVideoId($src);

        if ($videoId === null) {
            return null;
        }

        return match ($type) {
            'youtube' => "https://www.youtube.com/embed/{$videoId}?feature=oembed",
            'vimeo' => "https://player.vimeo.com/video/{$videoId}",
            'dailymotion' => "https://www.dailymotion.com/embed/video/{$videoId}",
            'facebook' => 'https://www.facebook.com/plugins/video.php?href='.urlencode($src).'&show_text=0',
            default => null,
        };
    }

    /**
     * Get full URL for local file paths.
     */
    protected function getFullUrl(string $src): string
    {
        return MediaUrl::asset($src) ?? '';
    }

    /**
     * Get the platform thumbnail shown behind the click-to-play facade.
     *
     * Only YouTube is facaded: it is the one provider whose embed can stall a
     * first paint, and its thumbnail CDN needs no consent cookies.
     */
    protected function getThumbnailUrl(string $src): ?string
    {
        if ($this->detectSourceType($src) !== 'youtube') {
            return null;
        }

        $videoId = $this->extractYouTubeId($src);

        return $videoId === null ? null : "https://i.ytimg.com/vi/{$videoId}/hqdefault.jpg";
    }

    /**
     * Get the canonical watch URL, used as the no-JavaScript fallback link.
     */
    protected function getWatchUrl(string $src): ?string
    {
        if ($this->detectSourceType($src) !== 'youtube') {
            return null;
        }

        $videoId = $this->extractYouTubeId($src);

        return $videoId === null ? null : "https://www.youtube.com/watch?v={$videoId}";
    }

    /**
     * Check if src is a local file path.
     */
    protected function isLocalFilePath(string $src): bool
    {
        // Check for relative paths
        if (str_starts_with($src, '/') ||
            str_starts_with($src, 'storage/') ||
            str_starts_with($src, 'videos/') ||
            str_starts_with($src, 'uploads/')) {
            return true;
        }

        // Check for absolute URLs from the current app's storage
        if (str_contains($src, '/storage/')) {
            return true;
        }

        // Check if it's a URL from the current domain
        if (str_starts_with($src, 'http://') || str_starts_with($src, 'https://')) {
            $host = parse_url($src, PHP_URL_HOST);

            return $host === request()->getHost();
        }

        return false;
    }

    /**
     * Check if src is a YouTube URL.
     */
    protected function isYouTubeUrl(string $src): bool
    {
        return str_contains($src, 'youtube.com') || str_contains($src, 'youtu.be');
    }

    /**
     * Extract YouTube video ID.
     */
    protected function extractYouTubeId(string $src): ?string
    {
        if (preg_match('/youtube\.com\/watch\?v=([^&\s]+)/', $src, $matches)) {
            return $matches[1];
        }

        if (preg_match('/youtu\.be\/([^&\s?]+)/', $src, $matches)) {
            return $matches[1];
        }

        if (preg_match('/youtube\.com\/embed\/([^&\s?]+)/', $src, $matches)) {
            return $matches[1];
        }

        return null;
    }

    /**
     * Check if src is a Vimeo URL.
     */
    protected function isVimeoUrl(string $src): bool
    {
        return str_contains($src, 'vimeo.com');
    }

    /**
     * Extract Vimeo video ID.
     */
    protected function extractVimeoId(string $src): ?string
    {
        if (preg_match('/vimeo\.com\/(\d+)/', $src, $matches)) {
            return $matches[1];
        }

        return null;
    }

    /**
     * Check if src is a Dailymotion URL.
     */
    protected function isDailymotionUrl(string $src): bool
    {
        return str_contains($src, 'dailymotion.com') || str_contains($src, 'dai.ly');
    }

    /**
     * Extract Dailymotion video ID.
     */
    protected function extractDailymotionId(string $src): ?string
    {
        if (preg_match('/dailymotion\.com\/video\/([a-zA-Z0-9]+)/', $src, $matches)) {
            return $matches[1];
        }

        if (preg_match('/dai\.ly\/([a-zA-Z0-9]+)/', $src, $matches)) {
            return $matches[1];
        }

        return null;
    }

    /**
     * Check if src is a Facebook video URL.
     * Supports: Reels (/reel/), share links (/share/r/, fb.watch),
     * watch URLs, video.php, photo.php, profile videos, and legacy formats.
     */
    protected function isFacebookUrl(string $src): bool
    {
        $lowerSrc = strtolower($src);

        // Modern Reels format: facebook.com/reel/123456789012345
        if (preg_match('/facebook\.com\/reel\/\d+/', $src)) {
            return true;
        }

        // Share links: facebook.com/share/r/xxxxx
        if (preg_match('/facebook\.com\/share\/r\//', $src)) {
            return true;
        }

        // Short URL format: fb.watch/xxxxx
        if (str_contains($lowerSrc, 'fb.watch/')) {
            return true;
        }

        // Standard watch URL: facebook.com/watch?v=123456789012345
        if (preg_match('/facebook\.com\/watch\?v=\d+/', $src)) {
            return true;
        }

        // Watch URL with path: facebook.com/watch/123456789012345
        if (preg_match('/facebook\.com\/watch\/\d+/', $src)) {
            return true;
        }

        // Legacy video.php: facebook.com/video.php?v=123456789012345
        if (preg_match('/facebook\.com\/video\.php\?v=\d+/', $src)) {
            return true;
        }

        // Legacy photo.php with video: facebook.com/photo.php?v=123456789012345
        if (preg_match('/facebook\.com\/photo\.php\?v=\d+/', $src)) {
            return true;
        }

        // Profile videos: facebook.com/username/videos/123456789012345
        if (preg_match('/facebook\.com\/[^\/]+\/videos\/\d+/', $src)) {
            return true;
        }

        // Old VB format: facebook.com/username/videos/vb.123456789012345/987654321098765
        if (preg_match('/facebook\.com\/[^\/]+\/videos\/vb\.\d+\/\d+/', $src)) {
            return true;
        }

        return false;
    }

    /**
     * Map the detected source to the player runtime's media kind.
     *
     * An explicit MIME hint wins over the extension so extensionless manifest
     * URLs still pick the right engine.
     */
    protected function getPlayerKind(string $sourceType, string $mime): string
    {
        $mime = strtolower(trim($mime));

        if (in_array($mime, ['application/vnd.apple.mpegurl', 'application/x-mpegurl'], true)) {
            return 'hls';
        }

        if ($mime === 'application/dash+xml') {
            return 'dash';
        }

        return match ($sourceType) {
            'hls' => 'hls',
            'dash' => 'dash',
            default => 'file',
        };
    }

    /**
     * Check if src is an HLS manifest URL.
     */
    protected function isHlsUrl(string $src): bool
    {
        return preg_match('/\.m3u8(\?.*)?$/i', $src) === 1;
    }

    /**
     * Check if src is a DASH manifest URL.
     */
    protected function isDashUrl(string $src): bool
    {
        return preg_match('/\.mpd(\?.*)?$/i', $src) === 1;
    }

    /**
     * Check if src is a direct video file URL.
     */
    protected function isDirectVideoUrl(string $src): bool
    {
        $extensions = ['.mp4', '.webm', '.mov', '.ogg', '.ogv', '.m4v', '.mkv'];
        $lowerSrc = strtolower($src);

        foreach ($extensions as $ext) {
            if (str_ends_with($lowerSrc, $ext)) {
                return true;
            }
        }

        return preg_match('/\.(mp4|webm|mov|ogg|ogv|m4v|mkv)(\?.*)?$/i', $src) === 1;
    }
}
