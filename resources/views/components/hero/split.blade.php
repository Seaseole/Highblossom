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
    $headline = filled($tagline) ? $tagline : __('site.home.hero_headline_fallback');
    $label = filled($button['label'] ?? '') ? $button['label'] : __('site.home.hero_get_quote');
    $url = filled($button['url'] ?? '') ? $button['url'] : route('quote');
@endphp

{{--
    Split hero: the message on one side, the photograph on the other.

    The balance is the whole idea, so the two columns are measured rather than guessed — the copy
    column takes 5 of 12 tracks on a wide screen and the plate takes the rest, and the plate is
    the only thing that changes height. Below `lg` the plate moves under the copy and keeps a 4:5
    crop, because a 16:9 strip under a headline reads as decoration instead of evidence.

    Everything readable sits on `--color-site`, never on the photograph: the only text on the
    plate is the caption chip, which carries its own scrim.
--}}
<section class="hb-split" aria-labelledby="hero-heading">
    <style>
        .hb-split {
            --split-ease: cubic-bezier(.22, 1, .36, 1);
            --split-pad: clamp(1.25rem, 4vw, 2rem);
            position: relative;
            width: 100%;
            padding-block: clamp(1.5rem, 4vw, 3rem);
            overflow: hidden;
        }

        /* The glow is the only decoration, and it sits behind both columns so it never competes
           with the copy's contrast. */
        .hb-split::before {
            content: "";
            position: absolute;
            inset: -20% 40% 40% -20%;
            z-index: 0;
            background: radial-gradient(closest-side, var(--color-site-accent-soft), transparent 70%);
            pointer-events: none;
        }

        .hb-split__shell {
            position: relative;
            z-index: 1;
            display: grid;
            gap: clamp(2rem, 4vw, 3.5rem);
            align-items: center;
            width: 100%;
            max-width: 1400px;
            margin-inline: auto;
            padding-inline: clamp(1rem, 4vw, 2rem);
        }

        @media (min-width: 1024px) {
            .hb-split__shell {
                grid-template-columns: minmax(0, 5fr) minmax(0, 7fr);
                gap: clamp(2.5rem, 5vw, 4.5rem);
            }
        }

        .hb-split__copy {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            max-width: 34rem;
        }

        .hb-split__eyebrow {
            display: inline-flex;
            align-items: center;
            gap: .6rem;
            padding: .4rem .85rem .4rem .6rem;
            border: 1px solid var(--color-site-line-strong);
            border-radius: 9999px;
            background: var(--color-site-fill);
            font-size: var(--text-ui-xs);
            line-height: var(--text-ui-xs--line-height);
            font-weight: 600;
            letter-spacing: .02em;
            color: var(--color-site-text);
        }

        .hb-split__dot {
            position: relative;
            width: .45rem;
            height: .45rem;
            border-radius: 9999px;
            background: var(--color-site-accent);
            box-shadow: 0 0 0 3px var(--color-site-accent-soft);
        }

        .hb-split__dot::after {
            content: "";
            position: absolute;
            inset: 0;
            border-radius: inherit;
            background: inherit;
            animation: hb-split-ping 2.4s var(--split-ease) infinite;
        }

        @keyframes hb-split-ping {
            0% { transform: scale(1); opacity: .5; }
            70%, 100% { transform: scale(2.6); opacity: 0; }
        }

        /* The headline is the largest thing on the page, so it gets its own tracking and a
           balance hint: two words on one line reads as a phrase, three lines reads as a stack. */
        .hb-split__title {
            margin-top: clamp(1rem, 2vw, 1.5rem);
            font-family: var(--font-headline);
            font-size: clamp(2.4rem, 5.2vw, 4.25rem);
            line-height: 1.02;
            font-weight: 700;
            letter-spacing: -.03em;
            text-wrap: balance;
            color: var(--color-site-text);
        }

        .hb-split__lede {
            margin-top: 1.15rem;
            max-width: 30rem;
            font-size: var(--text-ui-lg);
            line-height: 1.55;
            color: var(--color-site-muted);
            text-wrap: pretty;
        }

        .hb-split__audience {
            margin-top: .65rem;
            max-width: 30rem;
            font-size: var(--text-ui-sm);
            line-height: 1.5;
            font-weight: 500;
            color: var(--color-site-text);
        }

        .hb-split__actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: .75rem;
            margin-top: clamp(1.5rem, 3vw, 2rem);
        }

        .hb-split__cta {
            display: inline-flex;
            align-items: center;
            gap: .75rem;
            padding: .5rem .5rem .5rem 1.25rem;
            border-radius: 9999px;
            background: var(--color-site-accent);
            color: var(--color-site-accent-ink);
            font-size: var(--text-ui-md);
            font-weight: 600;
            box-shadow: 0 16px 30px -16px var(--color-site-accent);
            transition: transform 200ms var(--split-ease), background-color 200ms var(--split-ease), box-shadow 200ms var(--split-ease);
        }

        .hb-split__cta:hover {
            background: var(--color-site-accent-hover);
            transform: translateY(-1px);
            box-shadow: 0 20px 34px -16px var(--color-site-accent);
        }

        .hb-split__cta:active {
            transform: scale(.985);
        }

        .hb-split__cta-arrow {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 2.1rem;
            height: 2.1rem;
            border-radius: 9999px;
            background: rgba(255, 255, 255, .18);
            transition: transform 200ms var(--split-ease);
        }

        .hb-split__cta:hover .hb-split__cta-arrow {
            transform: translateX(2px);
        }

        .hb-split__ghost {
            display: inline-flex;
            align-items: center;
            gap: .55rem;
            min-height: 2.85rem;
            padding: .55rem 1.15rem;
            border: 1px solid var(--color-site-line-strong);
            border-radius: 9999px;
            background: transparent;
            font-size: var(--text-ui-md);
            font-weight: 500;
            color: var(--color-site-text);
            transition: background-color 200ms var(--split-ease), border-color 200ms var(--split-ease);
        }

        .hb-split__ghost:hover {
            border-color: var(--color-site-text);
            background: var(--color-site-fill);
        }

        /* Three facts, separated by rules rather than boxes: the row is a caption, not a card. */
        .hb-split__facts {
            display: flex;
            flex-wrap: wrap;
            gap: .75rem 1.5rem;
            margin-top: clamp(1.75rem, 3vw, 2.5rem);
            padding-top: 1.25rem;
            border-top: 1px solid var(--color-site-line);
            width: 100%;
        }

        .hb-split__fact {
            display: flex;
            align-items: baseline;
            gap: .45rem;
            font-size: var(--text-ui-sm);
            color: var(--color-site-muted);
        }

        .hb-split__fact strong {
            font-size: var(--text-ui-lg);
            font-weight: 600;
            font-variant-numeric: tabular-nums;
            color: var(--color-site-text);
        }

        /* --- the plate ---------------------------------------------------- */

        .hb-split__plate {
            position: relative;
            overflow: hidden;
            border-radius: clamp(20px, 2.2vw, 30px);
            background: #0b0d10;
            isolation: isolate;
            box-shadow: var(--shadow-site-raised);
        }

        @media (min-width: 1024px) {
            .hb-split__plate {
                min-height: clamp(24rem, 58dvh, 34rem);
            }
        }

        .hb-split__photo {
            display: block;
            width: 100%;
            height: 100%;
            aspect-ratio: 4 / 5;
            object-fit: cover;
            object-position: center;
            transform: scale(1.02);
            transition: transform 1200ms var(--split-ease);
        }

        @media (min-width: 1024px) {
            .hb-split__photo {
                position: absolute;
                inset: 0;
                aspect-ratio: auto;
            }
        }

        .hb-split__plate:hover .hb-split__photo {
            transform: scale(1.06);
        }

        /* No photograph: a drawn backdrop rather than an empty box. */
        .hb-split__fallback {
            position: relative;
            display: grid;
            place-items: center;
            aspect-ratio: 4 / 5;
            background:
                radial-gradient(120% 90% at 70% 10%, rgba(220, 38, 38, .35), transparent 60%),
                linear-gradient(160deg, #16181d, #0a0a0f 65%);
        }

        @media (min-width: 1024px) {
            .hb-split__fallback {
                aspect-ratio: auto;
                height: 100%;
                min-height: inherit;
            }
        }

        .hb-split__fallback-word {
            font-family: var(--font-headline);
            font-size: clamp(3rem, 9vw, 6rem);
            font-weight: 800;
            letter-spacing: -.05em;
            text-transform: uppercase;
            color: transparent;
            -webkit-text-stroke: 1px rgba(250, 250, 250, .35);
        }

        .hb-split__veil {
            position: absolute;
            inset: 0;
            z-index: 1;
            pointer-events: none;
            background:
                linear-gradient(to top, rgba(8, 9, 12, .82) 0%, rgba(8, 9, 12, .32) 32%, transparent 58%),
                linear-gradient(to bottom right, rgba(8, 9, 12, .28), transparent 45%);
        }

        /* The caption chip is the only text on the photograph, so it carries its own scrim. */
        .hb-split__caption {
            position: absolute;
            z-index: 2;
            left: clamp(.85rem, 1.6vw, 1.25rem);
            right: clamp(.85rem, 1.6vw, 1.25rem);
            bottom: clamp(.85rem, 1.6vw, 1.25rem);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            padding: .6rem .6rem .6rem .95rem;
            border: 1px solid rgba(250, 250, 250, .16);
            border-radius: 14px;
            background: rgba(10, 11, 14, .55);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            color: #fafafa;
        }

        .hb-split__caption-text {
            display: flex;
            flex-direction: column;
            gap: .1rem;
            min-width: 0;
        }

        .hb-split__caption-label {
            font-size: 11px;
            line-height: 14px;
            font-weight: 600;
            letter-spacing: .1em;
            text-transform: uppercase;
            color: rgba(250, 250, 250, .62);
        }

        .hb-split__caption-value {
            font-size: var(--text-ui-sm);
            line-height: 1.35;
            font-weight: 500;
            text-wrap: pretty;
        }

        .hb-split__caption-badge {
            display: inline-flex;
            flex-shrink: 0;
            align-items: center;
            justify-content: center;
            width: 2.25rem;
            height: 2.25rem;
            border-radius: 9999px;
            background: rgba(250, 250, 250, .12);
            color: #fafafa;
        }

        .hb-split a:focus-visible,
        .hb-split__plate:focus-visible {
            outline: 2px solid var(--color-site-accent);
            outline-offset: 3px;
        }

        @media (prefers-reduced-motion: reduce) {
            .hb-split__dot::after {
                animation: none;
            }

            .hb-split__photo,
            .hb-split__cta,
            .hb-split__ghost,
            .hb-split__cta-arrow {
                transition: none;
            }

            .hb-split__plate:hover .hb-split__photo {
                transform: none;
            }
        }
    </style>

    <div class="hb-split__shell">
        <div class="hb-split__copy">
            <p class="hb-split__eyebrow">
                <span class="hb-split__dot" aria-hidden="true"></span>
                {{ __('site.home.hero_trust_badge') }}
            </p>

            <h1 id="hero-heading" class="hb-split__title">{{ $headline }}</h1>

            <p class="hb-split__lede">{{ __('site.home.hero_subheadline') }}</p>

            <p class="hb-split__audience">{{ __('site.home.hero_audience_line') }}</p>

            <div class="hb-split__actions">
                <a href="{{ $url }}" wire:navigate class="hb-split__cta">
                    <span>{{ $label }}</span>
                    <span class="hb-split__cta-arrow" aria-hidden="true">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                        </svg>
                    </span>
                </a>

                @if (filled($whatsapp))
                    <a href="{{ $whatsapp }}" target="_blank" rel="noopener noreferrer" class="hb-split__ghost">
                        <svg class="h-4 w-4 text-[#25D366]" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5.1-1.3A10 10 0 1 0 12 2Zm5.3 14.2c-.2.6-1.2 1.2-1.7 1.2-.5.1-1 .1-1.7-.1a12 12 0 0 1-5.7-4.6c-.5-.7-.9-1.6-.9-2.4 0-.8.4-1.5.8-1.9.2-.2.4-.3.6-.3h.5c.2 0 .4 0 .5.4l.7 1.7c.1.2 0 .4-.1.5l-.4.5c-.1.2-.2.3 0 .5a8 8 0 0 0 3.6 3.1c.2.1.3 0 .5-.1l.5-.6c.2-.2.3-.2.5-.1l1.6.8c.2.1.3.2.3.4 0 .2 0 .5-.1.7Z" />
                        </svg>
                        <span>{{ __('site.home.hero_whatsapp_cta') }}</span>
                    </a>
                @endif
            </div>

            <div class="hb-split__facts">
                @if (filled($years))
                    <span class="hb-split__fact">
                        <strong>{{ $years }}</strong>
                        {{ __('site.home.hero_fact_years') }}
                    </span>
                @endif

                @foreach (array_slice($stats, 0, 2) as $stat)
                    <span class="hb-split__fact">
                        <strong>{{ $stat['value'] }}{{ $stat['suffix'] }}</strong>
                        {{ $stat['label'] }}
                    </span>
                @endforeach

                @if ($stats === [])
                    {{-- No counters configured: the two promises the rest of the page is built on,
                         printed as plain facts rather than invented numbers. --}}
                    <span class="hb-split__fact">
                        <strong>{{ __('site.home.hero_fact_guarantee_value') }}</strong>
                        {{ __('site.home.hero_fact_guarantee_label') }}
                    </span>
                    <span class="hb-split__fact">
                        <strong>{{ __('site.home.hero_fact_mobile_value') }}</strong>
                        {{ __('site.home.hero_fact_mobile_label') }}
                    </span>
                @endif
            </div>
        </div>

        <div class="hb-split__plate">
            @if (filled($photo))
                <img
                    src="{{ $photo }}"
                    alt="{{ $photoAlt ?: $headline }}"
                    width="1200"
                    height="1500"
                    fetchpriority="high"
                    loading="eager"
                    decoding="async"
                    class="hb-split__photo"
                />
            @else
                <div class="hb-split__fallback" aria-hidden="true">
                    <span class="hb-split__fallback-word">{{ $brand ?: 'Highblossom' }}</span>
                </div>
            @endif

            <div class="hb-split__veil" aria-hidden="true"></div>

            <div class="hb-split__caption">
                <span class="hb-split__caption-text">
                    <span class="hb-split__caption-label">{{ __('site.home.hero_carousel_label') }}</span>
                    <span class="hb-split__caption-value">{{ __('site.home.hero_proof_line') }}</span>
                </span>

                <span class="hb-split__caption-badge" aria-hidden="true">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </span>
            </div>
        </div>
    </div>
</section>
