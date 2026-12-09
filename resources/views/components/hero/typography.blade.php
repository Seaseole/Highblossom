@props([
    'tagline' => null,
    'photo' => null,
    'photoAlt' => null,
    'years' => null,
    'brand' => null,
    'button' => ['label' => '', 'url' => ''],
    'whatsapp' => null,
    'stats' => [],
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
    Typography hero: the words are the artwork.

    The headline is set at display size — grotesk for the lead, the high-contrast serif for the
    last word — and the photograph is an inset plate laid over the type rather than a background
    behind it. That is the whole trick of this layout: the picture proves the claim without ever
    carrying the words, so the contrast of the copy is decided by the page, not by the photograph.

    The type is allowed to run under the plate. On a phone the plate drops below the headline and
    becomes a band, because overlapping type at 360px wide means neither the type nor the picture
    survives.
--}}
<section class="hb-type" aria-labelledby="hero-heading">
    <style>
        .hb-type {
            --type-ease: cubic-bezier(.22, 1, .36, 1);
            position: relative;
            width: 100%;
            padding-block: clamp(1.5rem, 4vw, 2.5rem) clamp(2rem, 5vw, 3rem);
            overflow: hidden;
            background: var(--color-site);
        }

        /* A hairline grid, barely there: it gives the empty page a scale without drawing
           anything a reader has to decode. */
        .hb-type::before {
            content: "";
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(to right, var(--color-site-line) 1px, transparent 1px),
                linear-gradient(to bottom, var(--color-site-line) 1px, transparent 1px);
            background-size: 96px 96px;
            mask-image: radial-gradient(120% 80% at 50% 30%, #000 0%, transparent 72%);
            -webkit-mask-image: radial-gradient(120% 80% at 50% 30%, #000 0%, transparent 72%);
            opacity: .5;
            pointer-events: none;
        }

        .hb-type__shell {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 1400px;
            margin-inline: auto;
            padding-inline: clamp(1rem, 4vw, 2rem);
        }

        /* --- the masthead row --------------------------------------------- */

        .hb-type__meta {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: .75rem 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid var(--color-site-line);
        }

        .hb-type__brand {
            font-family: var(--font-headline);
            font-size: var(--text-ui-sm);
            font-weight: 700;
            letter-spacing: .16em;
            text-transform: uppercase;
            color: var(--color-site-text);
        }

        .hb-type__tags {
            display: none;
            gap: 1.5rem;
            font-size: var(--text-ui-xs);
            font-weight: 500;
            letter-spacing: .02em;
            color: var(--color-site-muted);
        }

        @media (min-width: 768px) {
            .hb-type__tags {
                display: flex;
            }
        }

        .hb-type__stamp {
            font-family: "JetBrains Mono", ui-monospace, monospace;
            font-size: 11px;
            letter-spacing: .1em;
            text-transform: uppercase;
            color: var(--color-site-muted);
            font-variant-numeric: tabular-nums;
        }

        /* --- the type ------------------------------------------------------ */

        .hb-type__stage {
            position: relative;
            margin-top: clamp(1.75rem, 4vw, 3rem);
        }

        .hb-type__title {
            position: relative;
            z-index: 1;
            margin: 0;
            font-size: clamp(2.5rem, 8.3vw, 7.4rem);
            line-height: .9;
            letter-spacing: -.045em;
            color: var(--color-site-text);
            text-wrap: balance;
        }

        .hb-type__lead {
            display: block;
            font-family: var(--font-headline);
            font-weight: 800;
            text-transform: uppercase;
        }

        .hb-type__accent {
            display: block;
            margin-top: .06em;
            font-family: var(--font-display);
            font-style: italic;
            font-weight: 400;
            letter-spacing: -.02em;
            text-transform: none;
            color: var(--color-site-text);
        }

        /* The accent word is the one place a second colour is allowed, and it is the brand's. */
        .hb-type__accent::after {
            content: "";
            display: inline-block;
            width: .18em;
            height: .18em;
            margin-left: .12em;
            border-radius: 9999px;
            background: var(--color-site-accent);
            vertical-align: baseline;
        }

        /* --- the plate ----------------------------------------------------- */

        .hb-type__plate {
            position: relative;
            margin-top: 1.5rem;
            overflow: hidden;
            border-radius: 18px;
            background: #0b0d10;
            box-shadow: 0 30px 60px -34px rgba(10, 10, 15, .55);
        }

        .hb-type__plate img {
            display: block;
            width: 100%;
            height: 100%;
            aspect-ratio: 16 / 9;
            object-fit: cover;
            object-position: center;
        }

        @media (min-width: 900px) {
            /* Laid over the end of the type, dropped a little so the last line still reads
               underneath it — the overlap is the composition, not an accident. */
            .hb-type__plate {
                position: absolute;
                z-index: 2;
                right: 0;
                bottom: -1.5rem;
                width: clamp(17rem, 34%, 26rem);
                margin: 0;
                border-radius: 20px;
                transform: rotate(-1.6deg);
                transition: transform 600ms var(--type-ease);
            }

            .hb-type__plate:hover {
                transform: rotate(0deg) translateY(-4px);
            }

            .hb-type__plate img {
                aspect-ratio: 4 / 3;
            }

            .hb-type__title {
                padding-right: clamp(2rem, 30%, 26rem);
            }
        }

        /* --- the foot ------------------------------------------------------ */

        .hb-type__foot {
            display: flex;
            flex-wrap: wrap;
            align-items: flex-end;
            justify-content: space-between;
            gap: 1.25rem 2rem;
            margin-top: clamp(1.1rem, 2.2vw, 1.7rem);
        }

        .hb-type__copy {
            display: grid;
            gap: .5rem;
            max-width: 33rem;
        }

        .hb-type__lede {
            max-width: 33rem;
            font-size: var(--text-ui-md);
            line-height: 1.6;
            color: var(--color-site-muted);
            text-wrap: pretty;
        }

        .hb-type__note {
            font-size: var(--text-ui-sm);
            line-height: 1.5;
            color: var(--color-site-muted);
            opacity: .82;
            text-wrap: pretty;
        }

        .hb-type__actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: .75rem;
        }

        .hb-type__cta {
            display: inline-flex;
            align-items: center;
            gap: .7rem;
            padding: .85rem 1.35rem;
            border-radius: 9999px;
            background: var(--color-site-text);
            color: var(--color-site);
            font-size: var(--text-ui-md);
            font-weight: 600;
            transition: transform 200ms var(--type-ease), opacity 200ms var(--type-ease);
        }

        .hb-type__cta:hover {
            transform: translateY(-1px);
            opacity: .92;
        }

        .hb-type__cta:active {
            transform: scale(.985);
        }

        .hb-type__cta svg {
            transition: transform 200ms var(--type-ease);
        }

        .hb-type__cta:hover svg {
            transform: translateX(3px);
        }

        .hb-type__link {
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            padding: .85rem .35rem;
            font-size: var(--text-ui-md);
            font-weight: 500;
            color: var(--color-site-text);
            border-bottom: 1px solid var(--color-site-line-strong);
            transition: border-color 200ms var(--type-ease);
        }

        .hb-type__link:hover {
            border-color: var(--color-site-text);
        }

        .hb-type__stats {
            display: flex;
            flex-wrap: wrap;
            gap: 1.5rem 2.5rem;
            margin-top: clamp(1.1rem, 2vw, 1.55rem);
            padding-top: 1rem;
            border-top: 1px solid var(--color-site-line);
        }

        .hb-type__stat-value {
            font-family: var(--font-headline);
            font-size: var(--text-ui-xl);
            font-weight: 700;
            font-variant-numeric: tabular-nums;
            color: var(--color-site-text);
        }

        .hb-type__stat-label {
            margin-top: .1rem;
            max-width: 11rem;
            font-size: 11px;
            line-height: 15px;
            font-weight: 600;
            letter-spacing: .1em;
            text-transform: uppercase;
            color: var(--color-site-muted);
        }

        .hb-type a:focus-visible {
            outline: 2px solid var(--color-site-accent);
            outline-offset: 3px;
            border-radius: 4px;
        }

        @media (prefers-reduced-motion: reduce) {
            .hb-type__plate,
            .hb-type__cta,
            .hb-type__cta svg {
                transition: none;
            }

            .hb-type__plate:hover {
                transform: rotate(-1.6deg);
            }
        }
    </style>

    <div class="hb-type__shell">
        <div class="hb-type__meta">
            <span class="hb-type__brand">{{ $brand ?: 'Highblossom' }}</span>

            <span class="hb-type__tags">
                <span>{{ __('site.home.hero_tag_windscreen') }}</span>
                <span>{{ __('site.home.hero_tag_mobile') }}</span>
                <span>{{ __('site.home.hero_tag_calibration') }}</span>
            </span>

            <span class="hb-type__stamp">
                {{ filled($years) ? __('site.home.hero_years_badge', ['years' => $years]) : __('site.home.hero_trust_badge') }}
            </span>
        </div>

        <div class="hb-type__stage">
            <h1 id="hero-heading" class="hb-type__title">
                <span class="hb-type__lead">{{ $lead }}</span>
                @if (filled($last))
                    <span class="hb-type__accent">{{ $last }}</span>
                @endif
            </h1>

            @if (filled($photo))
                <div class="hb-type__plate">
                    <img
                        src="{{ $photo }}"
                        alt="{{ $photoAlt ?: $headline }}"
                        width="900"
                        height="675"
                        fetchpriority="high"
                        loading="eager"
                        decoding="async"
                    />
                </div>
            @endif
        </div>

        <div class="hb-type__foot">
            {{-- The lede carries the service description, as it does in every other layout;
                 the audience line stays beneath it as a quieter second beat. Displaying only
                 the audience line made this the one hero that never said what is being sold. --}}
            <div class="hb-type__copy">
                <p class="hb-type__lede">{{ __('site.home.hero_subheadline') }}</p>
                <p class="hb-type__note">{{ __('site.home.hero_audience_line') }}</p>
            </div>

            <div class="hb-type__actions">
                <a href="{{ $url }}" wire:navigate class="hb-type__cta">
                    <span>{{ $label }}</span>
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                    </svg>
                </a>

                @if (filled($whatsapp))
                    <a href="{{ $whatsapp }}" target="_blank" rel="noopener noreferrer" class="hb-type__link">
                        <span>{{ __('site.home.hero_whatsapp_cta') }}</span>
                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 17L17 7M17 7H8m9 0v9" />
                        </svg>
                    </a>
                @endif
            </div>
        </div>

        @if ($stats !== [])
            <div class="hb-type__stats">
                @foreach ($stats as $stat)
                    <div>
                        <p class="hb-type__stat-value">{{ $stat['value'] }}{{ $stat['suffix'] }}</p>
                        <p class="hb-type__stat-label">{{ $stat['label'] }}</p>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>
