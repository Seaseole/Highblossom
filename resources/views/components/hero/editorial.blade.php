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
    Editorial hero: a magazine spread rather than a billboard.

    A running head across the top, then a two-column spread — the story set in the display serif
    on the left, a portrait plate on the right — and a foot of three captioned facts under a rule.
    The serif is doing the work a photograph does in the other five layouts: it is the thing you
    notice first, and it is also the thing you read.

    The plate is 3:4 and never crops to fill a height, because a magazine plate has a shape and
    the page is built around it. Below `lg` the spread stacks and the plate becomes a full-width
    banner above the story, the way a print spread folds down to a phone.
--}}
<section class="hb-edit" aria-labelledby="hero-heading">
    <style>
        .hb-edit {
            --edit-ease: cubic-bezier(.22, 1, .36, 1);
            position: relative;
            width: 100%;
            padding-block: clamp(1.25rem, 3vw, 2rem) clamp(2rem, 4vw, 3rem);
            background: var(--color-site-surface);
            border-bottom: 1px solid var(--color-site-line);
        }

        .hb-edit__shell {
            width: 100%;
            max-width: 1400px;
            margin-inline: auto;
            padding-inline: clamp(1rem, 4vw, 2rem);
        }

        /* --- running head -------------------------------------------------- */

        .hb-edit__head {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: .75rem 1.5rem;
            padding-bottom: .9rem;
            border-bottom: 1px solid var(--color-site-text);
        }

        .hb-edit__brand {
            font-family: var(--font-headline);
            font-size: var(--text-ui-md);
            font-style: italic;
            font-weight: 600;
            letter-spacing: .01em;
            color: var(--color-site-text);
        }

        .hb-edit__tags {
            display: none;
            gap: 1.75rem;
            font-size: var(--text-ui-xs);
            font-weight: 500;
            color: var(--color-site-muted);
        }

        @media (min-width: 768px) {
            .hb-edit__tags {
                display: flex;
            }
        }

        .hb-edit__issue {
            font-family: "JetBrains Mono", ui-monospace, monospace;
            font-size: 11px;
            letter-spacing: .1em;
            text-transform: uppercase;
            color: var(--color-site-muted);
            font-variant-numeric: tabular-nums;
        }

        /* --- the spread ---------------------------------------------------- */

        .hb-edit__spread {
            display: grid;
            gap: clamp(1.75rem, 3vw, 3rem);
            align-items: center;
            padding-block: clamp(1.5rem, 3.5vw, 2.75rem);
        }

        @media (min-width: 1024px) {
            .hb-edit__spread {
                grid-template-columns: minmax(0, 6fr) minmax(0, 5fr);
                gap: clamp(2.5rem, 5vw, 4.5rem);
            }
        }

        .hb-edit__story {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            max-width: 34rem;
        }

        .hb-edit__kicker {
            display: inline-flex;
            align-items: center;
            gap: .6rem;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .18em;
            text-transform: uppercase;
            color: var(--color-site-accent);
        }

        .hb-edit__kicker::before {
            content: "";
            width: 1.75rem;
            height: 1px;
            background: currentColor;
        }

        .hb-edit__title {
            margin-top: 1rem;
            font-family: var(--font-display);
            font-size: clamp(2.75rem, 6.4vw, 5.25rem);
            line-height: .98;
            font-weight: 400;
            letter-spacing: -.02em;
            color: var(--color-site-text);
            text-wrap: balance;
        }

        .hb-edit__title em {
            display: block;
            font-style: italic;
        }

        .hb-edit__rule {
            width: 100%;
            max-width: 22rem;
            height: 1px;
            margin-top: clamp(1.25rem, 2.5vw, 1.75rem);
            background: var(--color-site-line-strong);
        }

        .hb-edit__lede {
            margin-top: clamp(1.25rem, 2.5vw, 1.75rem);
            max-width: 27rem;
            font-size: var(--text-ui-md);
            line-height: 1.7;
            color: var(--color-site-muted);
            text-wrap: pretty;
        }

        .hb-edit__audience {
            margin-top: .85rem;
            max-width: 27rem;
            font-size: var(--text-ui-sm);
            line-height: 1.6;
            font-weight: 500;
            color: var(--color-site-text);
        }

        .hb-edit__actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 1rem 1.5rem;
            margin-top: clamp(1.5rem, 3vw, 2rem);
        }

        /* A magazine CTA is a rule under a word, not a pill: it keeps the spread quiet. */
        .hb-edit__cta {
            display: inline-flex;
            align-items: center;
            gap: .6rem;
            padding-block: .6rem;
            border-bottom: 1px solid var(--color-site-text);
            font-size: var(--text-ui-md);
            font-weight: 600;
            letter-spacing: .01em;
            color: var(--color-site-text);
            transition: gap 220ms var(--edit-ease), border-color 220ms var(--edit-ease);
        }

        .hb-edit__cta:hover {
            gap: 1rem;
            border-color: var(--color-site-accent);
        }

        .hb-edit__ghost {
            font-size: var(--text-ui-sm);
            font-weight: 500;
            color: var(--color-site-muted);
            border-bottom: 1px solid var(--color-site-line-strong);
            padding-block: .35rem;
            transition: color 200ms var(--edit-ease), border-color 200ms var(--edit-ease);
        }

        .hb-edit__ghost:hover {
            color: var(--color-site-text);
            border-color: var(--color-site-text);
        }

        /* --- the plate ----------------------------------------------------- */

        .hb-edit__plate {
            position: relative;
        }

        .hb-edit__frame {
            position: relative;
            overflow: hidden;
            border-radius: 4px;
            background: #0b0d10;
        }

        .hb-edit__frame img {
            display: block;
            width: 100%;
            height: 100%;
            aspect-ratio: 3 / 4;
            object-fit: cover;
            object-position: center;
            transition: transform 900ms var(--edit-ease);
        }

        @media (min-width: 1024px) {
            /* A print plate has a shape, but the spread still has to land on one screen: past
               this height the caption under the plate falls below the fold and the foot of the
               page — the three facts — is never seen. */
            .hb-edit__frame img {
                aspect-ratio: auto;
                height: min(68dvh, 36rem);
            }
        }

        .hb-edit__frame:hover img {
            transform: scale(1.04);
        }

        /* No photograph: a ruled plate with the brand set in it, which still reads as a plate. */
        .hb-edit__fallback {
            display: grid;
            place-items: center;
            aspect-ratio: 3 / 4;
            background:
                repeating-linear-gradient(135deg, rgba(250, 250, 250, .06) 0 1px, transparent 1px 12px),
                linear-gradient(160deg, #1a1d22, #0a0a0f);
        }

        .hb-edit__fallback span {
            font-family: var(--font-display);
            font-size: clamp(2rem, 5vw, 3.25rem);
            font-style: italic;
            color: rgba(250, 250, 250, .8);
        }

        .hb-edit__caption {
            display: flex;
            align-items: baseline;
            justify-content: space-between;
            gap: 1rem;
            margin-top: .65rem;
            font-size: 11px;
            line-height: 15px;
            letter-spacing: .04em;
            color: var(--color-site-muted);
        }

        .hb-edit__caption b {
            font-weight: 600;
            letter-spacing: .1em;
            text-transform: uppercase;
            color: var(--color-site-text);
        }

        /* --- the foot ------------------------------------------------------ */

        .hb-edit__foot {
            display: grid;
            gap: 1.25rem 2rem;
            padding-top: 1.25rem;
            border-top: 1px solid var(--color-site-line-strong);
        }

        @media (min-width: 640px) {
            .hb-edit__foot {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }

        .hb-edit__fact {
            padding-left: 1rem;
            border-left: 1px solid var(--color-site-line);
        }

        @media (max-width: 639px) {
            .hb-edit__fact {
                padding-left: .85rem;
            }
        }

        .hb-edit__fact-value {
            font-family: var(--font-headline);
            font-size: var(--text-ui-xl);
            font-weight: 700;
            font-variant-numeric: tabular-nums;
            color: var(--color-site-text);
        }

        .hb-edit__fact-label {
            margin-top: .15rem;
            font-size: var(--text-ui-xs);
            line-height: 1.45;
            color: var(--color-site-muted);
        }

        .hb-edit a:focus-visible {
            outline: 2px solid var(--color-site-accent);
            outline-offset: 3px;
            border-radius: 3px;
        }

        @media (prefers-reduced-motion: reduce) {
            .hb-edit__frame img,
            .hb-edit__cta,
            .hb-edit__ghost {
                transition: none;
            }

            .hb-edit__frame:hover img {
                transform: none;
            }
        }
    </style>

    <div class="hb-edit__shell">
        <div class="hb-edit__head">
            <span class="hb-edit__brand">{{ $brand ?: 'Highblossom' }}</span>

            <span class="hb-edit__tags">
                <span>{{ __('site.home.hero_tag_windscreen') }}</span>
                <span>{{ __('site.home.hero_tag_mobile') }}</span>
                <span>{{ __('site.home.hero_tag_calibration') }}</span>
            </span>

            <span class="hb-edit__issue">
                {{ filled($years) ? __('site.home.hero_years_badge', ['years' => $years]) : __('site.home.hero_trust_badge') }}
            </span>
        </div>

        <div class="hb-edit__spread">
            <div class="hb-edit__story">
                <p class="hb-edit__kicker">{{ __('site.home.hero_editorial_kicker') }}</p>

                <h1 id="hero-heading" class="hb-edit__title">
                    {{ $lead }}
                    @if (filled($last))
                        <em>{{ $last }}</em>
                    @endif
                </h1>

                <div class="hb-edit__rule" aria-hidden="true"></div>

                <p class="hb-edit__lede">{{ __('site.home.hero_subheadline') }}</p>

                <p class="hb-edit__audience">{{ __('site.home.hero_audience_line') }}</p>

                <div class="hb-edit__actions">
                    <a href="{{ $url }}" wire:navigate class="hb-edit__cta">
                        <span>{{ $label }}</span>
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                        </svg>
                    </a>

                    @if (filled($whatsapp))
                        <a href="{{ $whatsapp }}" target="_blank" rel="noopener noreferrer" class="hb-edit__ghost">
                            {{ __('site.home.hero_whatsapp_cta') }}
                        </a>
                    @endif
                </div>
            </div>

            <figure class="hb-edit__plate">
                <div class="hb-edit__frame">
                    @if (filled($photo))
                        <img
                            src="{{ $photo }}"
                            alt="{{ $photoAlt ?: $headline }}"
                            width="900"
                            height="1200"
                            fetchpriority="high"
                            loading="eager"
                            decoding="async"
                        />
                    @else
                        <div class="hb-edit__fallback" aria-hidden="true">
                            <span>{{ $brand ?: 'Highblossom' }}</span>
                        </div>
                    @endif
                </div>

                <figcaption class="hb-edit__caption">
                    <b>{{ __('site.home.hero_editorial_caption') }}</b>
                    <span>{{ __('site.home.hero_proof_line') }}</span>
                </figcaption>
            </figure>
        </div>

        <div class="hb-edit__foot">
            @foreach (array_slice($stats, 0, 3) as $stat)
                <div class="hb-edit__fact">
                    <p class="hb-edit__fact-value">{{ $stat['value'] }}{{ $stat['suffix'] }}</p>
                    <p class="hb-edit__fact-label">{{ $stat['label'] }}</p>
                </div>
            @endforeach

            @if ($stats === [])
                <div class="hb-edit__fact">
                    <p class="hb-edit__fact-value">{{ __('site.home.hero_fact_guarantee_value') }}</p>
                    <p class="hb-edit__fact-label">{{ __('site.home.hero_fact_guarantee_label') }}</p>
                </div>
                <div class="hb-edit__fact">
                    <p class="hb-edit__fact-value">{{ __('site.home.hero_fact_reply_value') }}</p>
                    <p class="hb-edit__fact-label">{{ __('site.home.hero_fact_reply_label') }}</p>
                </div>
                <div class="hb-edit__fact">
                    <p class="hb-edit__fact-value">{{ __('site.home.hero_fact_mobile_value') }}</p>
                    <p class="hb-edit__fact-label">{{ __('site.home.hero_fact_mobile_label') }}</p>
                </div>
            @endif
        </div>
    </div>
</section>
