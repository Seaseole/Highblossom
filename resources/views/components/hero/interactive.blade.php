@props([
    'tagline' => null,
    'photo' => null,
    'photoAlt' => null,
    'years' => null,
    'brand' => null,
    'button' => ['label' => '', 'url' => ''],
    'whatsapp' => null,
])

@php
    $headline = trim((string) (filled($tagline) ? $tagline : __('site.home.hero_headline_fallback')));
    $words = preg_split('/\s+/', $headline) ?: [$headline];
    $last = count($words) > 1 ? (string) array_pop($words) : null;
    $lead = implode(' ', $words);

    $label = filled($button['label'] ?? '') ? $button['label'] : __('site.home.hero_get_quote');
    $url = filled($button['url'] ?? '') ? $button['url'] : route('quote');
@endphp

{{--
    Interactive hero: the panel answers the pointer.

    Three things move, and each one is tied to the same input. A spotlight follows the cursor,
    the panel tilts a degree or two toward it, and the three capability chips drift against the
    tilt so they read as sitting above the surface. Nothing here carries information that only
    exists on hover: the chips are always painted, the headline never moves, and a visitor on a
    touch screen, with reduced motion set, or with no JavaScript at all gets the finished panel.

    The photograph is a wash behind the panel, not a plate inside it — at 7% it gives the surface
    a subject without ever competing with the copy, which stays on `--color-site` ink.
--}}
<section
    class="hb-live"
    x-data="heroInteractive"
    @pointermove="move($event)"
    @pointerleave="reset()"
    aria-labelledby="hero-heading"
>
    <style>
        .hb-live {
            --live-ease: cubic-bezier(.22, 1, .36, 1);
            --live-mx: 50%;
            --live-my: 30%;
            --live-rx: 0deg;
            --live-ry: 0deg;
            position: relative;
            width: 100%;
            padding-block: clamp(1.25rem, 3vw, 2rem);
        }

        .hb-live__shell {
            width: 100%;
            max-width: 1400px;
            margin-inline: auto;
            padding-inline: clamp(1rem, 4vw, 2rem);
        }

        .hb-live__panel {
            position: relative;
            display: flex;
            flex-direction: column;
            gap: clamp(1.5rem, 3vw, 2.25rem);
            min-height: clamp(23rem, 56dvh, 33rem);
            padding: clamp(1.25rem, 3vw, 2.25rem);
            overflow: hidden;
            border: 1px solid var(--color-site-line-strong);
            border-radius: clamp(20px, 2.4vw, 30px);
            background:
                radial-gradient(120% 90% at 82% 8%, var(--color-site-accent-soft), transparent 58%),
                linear-gradient(158deg, var(--color-site-raised) 0%, var(--color-site) 62%);
            box-shadow: var(--shadow-site-raised);
            isolation: isolate;
            transform: perspective(1400px) rotateX(var(--live-rx)) rotateY(var(--live-ry));
            transform-style: preserve-3d;
            transition: transform 500ms var(--live-ease), box-shadow 500ms var(--live-ease);
            will-change: transform;
        }

        .hb-live__panel.is-tilting {
            transition: transform 120ms linear, box-shadow 500ms var(--live-ease);
        }

        /* The photograph, washed right down. It is a texture here, so it is never the thing the
           copy has to be legible against. */
        .hb-live__wash {
            position: absolute;
            inset: 0;
            z-index: -2;
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            opacity: .07;
            filter: saturate(.35) blur(1px);
        }

        /* The spotlight: a soft accent disc pinned to the pointer. */
        .hb-live__spot {
            position: absolute;
            inset: 0;
            z-index: -1;
            pointer-events: none;
            background: radial-gradient(
                340px circle at var(--live-mx) var(--live-my),
                var(--color-site-accent-soft),
                transparent 68%
            );
            opacity: 0;
            transition: opacity 400ms var(--live-ease);
        }

        .hb-live__panel.is-live .hb-live__spot {
            opacity: 1;
        }

        /* A rule grid, drawn faintly, to give the empty right side a scale. */
        .hb-live__grid {
            position: absolute;
            inset: 0;
            z-index: -1;
            pointer-events: none;
            background-image:
                linear-gradient(to right, var(--color-site-line) 1px, transparent 1px),
                linear-gradient(to bottom, var(--color-site-line) 1px, transparent 1px);
            background-size: 72px 72px;
            mask-image: radial-gradient(80% 70% at 78% 40%, #000, transparent 78%);
            -webkit-mask-image: radial-gradient(80% 70% at 78% 40%, #000, transparent 78%);
            opacity: .8;
        }

        .hb-live__top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
        }

        .hb-live__brand {
            font-family: var(--font-headline);
            font-size: var(--text-ui-md);
            font-weight: 700;
            letter-spacing: .01em;
            color: var(--color-site-text);
        }

        .hb-live__status {
            display: inline-flex;
            align-items: center;
            gap: .45rem;
            padding: .3rem .7rem;
            border: 1px solid var(--color-site-line-strong);
            border-radius: 9999px;
            background: var(--color-site-fill);
            font-size: 11px;
            font-weight: 600;
            letter-spacing: .1em;
            text-transform: uppercase;
            color: var(--color-site-muted);
        }

        .hb-live__status i {
            position: relative;
            width: .4rem;
            height: .4rem;
            border-radius: 9999px;
            background: #22c55e;
        }

        .hb-live__status i::after {
            content: "";
            position: absolute;
            inset: 0;
            border-radius: inherit;
            background: inherit;
            animation: hb-live-ping 2.2s var(--live-ease) infinite;
        }

        @keyframes hb-live-ping {
            0% { transform: scale(1); opacity: .55; }
            70%, 100% { transform: scale(3); opacity: 0; }
        }

        .hb-live__body {
            position: relative;
            z-index: 1;
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            margin-top: auto;
            max-width: 34rem;
            transform: translateZ(28px);
        }

        .hb-live__title {
            font-family: var(--font-headline);
            font-size: clamp(2.2rem, 5vw, 3.9rem);
            line-height: 1.03;
            font-weight: 700;
            letter-spacing: -.035em;
            color: var(--color-site-text);
            text-wrap: balance;
        }

        .hb-live__title span {
            display: block;
        }

        .hb-live__title em {
            display: block;
            font-style: normal;
            color: var(--color-site-accent);
        }

        /* The service description leads, the audience line follows it quietly — the same
           order every other layout uses, so the panel is not the one hero that never says
           what is being sold. */
        .hb-live__sub {
            margin-top: 1.15rem;
            max-width: 30rem;
            font-size: var(--text-ui-md);
            line-height: 1.6;
            color: var(--color-site-muted);
            text-wrap: pretty;
        }

        .hb-live__lede {
            margin-top: .5rem;
            max-width: 28rem;
            font-size: var(--text-ui-sm);
            line-height: 1.5;
            color: var(--color-site-muted);
            opacity: .85;
            text-wrap: pretty;
        }

        .hb-live__actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: .75rem;
            margin-top: clamp(1.25rem, 2.5vw, 1.75rem);
        }

        .hb-live__cta {
            display: inline-flex;
            align-items: center;
            gap: .6rem;
            padding: .8rem 1.35rem;
            border-radius: 9999px;
            background: var(--color-site-accent);
            color: var(--color-site-accent-ink);
            font-size: var(--text-ui-md);
            font-weight: 600;
            box-shadow: 0 14px 28px -16px var(--color-site-accent);
            transition: transform 200ms var(--live-ease), background-color 200ms var(--live-ease);
        }

        .hb-live__cta:hover {
            background: var(--color-site-accent-hover);
            transform: translateY(-1px);
        }

        .hb-live__cta:active {
            transform: scale(.985);
        }

        .hb-live__ghost {
            display: inline-flex;
            align-items: center;
            gap: .6rem;
            padding: .55rem 1.15rem .55rem .55rem;
            border: 1px solid var(--color-site-line-strong);
            border-radius: 9999px;
            background: var(--color-site-fill);
            font-size: var(--text-ui-md);
            font-weight: 500;
            color: var(--color-site-text);
            transition: background-color 200ms var(--live-ease), border-color 200ms var(--live-ease);
        }

        .hb-live__ghost:hover {
            border-color: var(--color-site-text);
            background: var(--color-site-fill-hover);
        }

        .hb-live__play {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 1.85rem;
            height: 1.85rem;
            border-radius: 9999px;
            background: var(--color-site-text);
            color: var(--color-site);
        }

        /* --- chips and orbit ----------------------------------------------- */

        .hb-live__orbit {
            position: absolute;
            z-index: 0;
            top: 54%;
            right: -8%;
            width: min(42rem, 56%);
            aspect-ratio: 1;
            translate: 0 -50%;
            pointer-events: none;
            opacity: .9;
            transform: translateZ(12px);
        }

        .hb-live__orbit svg {
            width: 100%;
            height: 100%;
            overflow: visible;
        }

        .hb-live__orbit circle {
            fill: none;
            stroke: var(--color-site-line-strong);
        }

        .hb-live__orbit .hb-live__node {
            fill: var(--color-site-accent);
            stroke: none;
        }

        .hb-live__orbit .hb-live__node-halo {
            fill: var(--color-site-accent);
            stroke: none;
            opacity: .18;
            transform-origin: 256px 106px;
            animation: hb-live-breathe 3.6s var(--live-ease) infinite;
        }

        @keyframes hb-live-breathe {
            0%, 100% { opacity: .14; transform: scale(1); }
            50% { opacity: .3; transform: scale(1.35); }
        }

        .hb-live__chips {
            position: absolute;
            z-index: 2;
            top: 50%;
            right: clamp(1rem, 3vw, 2.25rem);
            display: none;
            flex-direction: column;
            gap: .7rem;
            width: min(15rem, 34%);
            translate: 0 -46%;
            transform: translateZ(48px);
        }

        @media (min-width: 1024px) {
            .hb-live__chips {
                display: flex;
            }
        }

        .hb-live__chip {
            display: flex;
            align-items: center;
            gap: .65rem;
            padding: .6rem .8rem;
            border: 1px solid var(--color-site-line-strong);
            border-radius: 12px;
            background: color-mix(in srgb, var(--color-site-surface) 82%, transparent);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            font-size: var(--text-ui-xs);
            line-height: 1.35;
            font-weight: 500;
            color: var(--color-site-text);
            box-shadow: var(--shadow-site);
            transition: transform 300ms var(--live-ease), border-color 300ms var(--live-ease);
        }

        .hb-live__chip:nth-child(2) {
            margin-left: 1.75rem;
        }

        .hb-live__chip:nth-child(3) {
            margin-left: .75rem;
        }

        .hb-live__chip:hover {
            border-color: var(--color-site-accent);
            transform: translateX(-4px);
        }

        .hb-live__chip i {
            display: inline-flex;
            flex-shrink: 0;
            align-items: center;
            justify-content: center;
            width: 1.75rem;
            height: 1.75rem;
            border-radius: 9px;
            background: var(--color-site-accent-soft);
            color: var(--color-site-accent);
        }

        /* Phones get the chips as a row under the buttons: same content, no floating. */
        .hb-live__row {
            display: flex;
            flex-wrap: wrap;
            gap: .5rem;
            margin-top: 1.25rem;
        }

        @media (min-width: 1024px) {
            .hb-live__row {
                display: none;
            }
        }

        .hb-live__row span {
            padding: .4rem .75rem;
            border: 1px solid var(--color-site-line-strong);
            border-radius: 9999px;
            background: var(--color-site-fill);
            font-size: var(--text-ui-xs);
            font-weight: 500;
            color: var(--color-site-text);
        }

        .hb-live a:focus-visible {
            outline: 2px solid var(--color-site-accent);
            outline-offset: 3px;
        }

        @media (prefers-reduced-motion: reduce) {
            .hb-live__panel,
            .hb-live__panel.is-tilting {
                transform: none;
                transition: none;
            }

            .hb-live__spot {
                transition: none;
            }

            .hb-live__status i::after,
            .hb-live__orbit .hb-live__node-halo {
                animation: none;
            }

            .hb-live__chip,
            .hb-live__cta,
            .hb-live__ghost {
                transition: none;
            }
        }
    </style>

    <div class="hb-live__shell">
        <div class="hb-live__panel" x-ref="panel" :class="{ 'is-live': live, 'is-tilting': tilting }">
            @if (filled($photo))
                <img
                    src="{{ $photo }}"
                    alt=""
                    aria-hidden="true"
                    width="1600"
                    height="900"
                    loading="lazy"
                    decoding="async"
                    class="hb-live__wash"
                />
            @endif

            <div class="hb-live__spot" aria-hidden="true"></div>
            <div class="hb-live__grid" aria-hidden="true"></div>

            <div class="hb-live__top">
                <span class="hb-live__brand">{{ $brand ?: 'Highblossom' }}</span>

                <span class="hb-live__status">
                    <i aria-hidden="true"></i>
                    {{ __('site.home.hero_live_status') }}
                </span>
            </div>

            <div class="hb-live__body">
                <h1 id="hero-heading" class="hb-live__title">
                    <span>{{ $lead }}</span>
                    @if (filled($last))
                        <em>{{ $last }}</em>
                    @endif
                </h1>

                <p class="hb-live__sub">{{ __('site.home.hero_subheadline') }}</p>

                <p class="hb-live__lede">{{ __('site.home.hero_audience_line') }}</p>

                <div class="hb-live__actions">
                    <a href="{{ $url }}" wire:navigate class="hb-live__cta">
                        <span>{{ $label }}</span>
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                        </svg>
                    </a>

                    @if (filled($whatsapp))
                        <a href="{{ $whatsapp }}" target="_blank" rel="noopener noreferrer" class="hb-live__ghost">
                            <span class="hb-live__play" aria-hidden="true">
                                <svg class="h-3 w-3" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M8 5.5v13l11-6.5-11-6.5Z" />
                                </svg>
                            </span>
                            <span>{{ __('site.home.hero_watch') }}</span>
                        </a>
                    @endif
                </div>

                <div class="hb-live__row">
                    @foreach (__('site.home.hero_chips') as $chip)
                        <span>{{ $chip }}</span>
                    @endforeach
                </div>
            </div>

            {{-- Three rings, drawn once, bleeding off the right edge the way a diagram does. The one
                 node is pinned where the middle ring meets the chip column: a fixed dot is the only
                 kind that can never rotate itself off the edge of the panel. --}}
            <div class="hb-live__orbit" aria-hidden="true">
                <svg viewBox="0 0 400 400" fill="none">
                    <circle cx="200" cy="200" r="196" stroke-width="1" />
                    <circle cx="200" cy="200" r="140" stroke-width="1" stroke-dasharray="2 6" />
                    <circle cx="200" cy="200" r="88" stroke-width="1" />

                    <circle class="hb-live__node-halo" cx="256" cy="106" r="13" />
                    <circle class="hb-live__node" cx="256" cy="106" r="4" />
                </svg>
            </div>

            <ul class="hb-live__chips">
                @foreach (__('site.home.hero_chips') as $index => $chip)
                    <li class="hb-live__chip">
                        <i aria-hidden="true">
                            @switch($index)
                                @case(0)
                                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.6-4A11.9 11.9 0 0 1 12 3a11.9 11.9 0 0 1-8.6 3A12 12 0 0 0 3 9c0 5.6 3.8 10.3 9 11.6 5.2-1.3 9-6 9-11.6 0-1-.1-2-.4-3Z" />
                                    </svg>
                                @break

                                @case(1)
                                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7h11v10H3zM14 10h4l3 3v4h-7zM7 20a2 2 0 1 0 0-4 2 2 0 0 0 0 4Zm10 0a2 2 0 1 0 0-4 2 2 0 0 0 0 4Z" />
                                    </svg>
                                @break

                                @default
                                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v3m0 12v3M3 12h3m12 0h3M12 16a4 4 0 1 0 0-8 4 4 0 0 0 0 8Z" />
                                    </svg>
                            @endswitch
                        </i>
                        <span>{{ $chip }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</section>
