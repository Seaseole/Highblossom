{{-- Video.js player container for file/HLS/DASH sources. The bootstrap in
     resources/js/video-player.js mounts the lazy runtime on facade click
     (or eagerly for muted autoplay); without JS the noscript fallback keeps
     the source reachable. All dynamic values are attribute-escaped. --}}
<div
    class="hb-player {{ $playerClass }}"
    data-hb-player
    data-hb-src="{{ $playerSrc }}"
    data-hb-kind="{{ $playerKind }}"
    @if ($playerPoster) data-hb-poster="{{ $playerPoster }}" @endif
    @if ($playerAutoplay) data-hb-autoplay data-hb-player-eager @endif
>
    <div class="hb-player-facade" data-hb-player-facade>
        @if ($playerPoster)
            <img class="hb-player-poster" src="{{ $playerPoster }}" alt="" loading="lazy" />
        @endif
        <button type="button" class="hb-player-play" data-hb-player-play aria-label="{{ __('Play video') }}">
            <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M8 5.5v13l11-6.5z" /></svg>
        </button>
    </div>
    <noscript>
        @if ($playerKind === 'file')
            <video class="hb-player-fallback" controls playsinline @if ($playerPoster) poster="{{ $playerPoster }}" @endif>
                <source src="{{ $playerSrc }}" @if ($playerMime) type="{{ $playerMime }}" @endif />
                {{ __('Your browser does not support the video tag.') }}
            </video>
        @else
            <a class="hb-player-fallback-link" href="{{ $playerSrc }}">{{ __('Open video') }}</a>
        @endif
    </noscript>
</div>