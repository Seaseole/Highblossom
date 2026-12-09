@props([
    'heroImage' => null,
    'tagline' => null,
    'years' => null,
])

{{--
    The hero the homepage has always opened with: one photograph, the animated headline, the
    trust copy. This is also the fallback every other hero degrades to — a style whose material
    is missing never reaches its own component — so it is the block that has to keep working
    exactly as it did.

    The headline animation lives in welcome.blade.php and reads #hero-headline-container,
    [data-hero-seed] and #hero-heading. Those names are contracts, not styling.
--}}

{{-- Background: one photograph, three passes of scrim, and the grain that stops a photograph
     from looking like a gradient. The copy below sits on the scrim, never on the picture. --}}
<div class="hb-classic__bg absolute inset-0 z-0">
    @if (filled($heroImage))
        <img
            alt=""
            aria-hidden="true"
            class="hb-classic__photo h-full w-full object-cover"
            src="{{ $heroImage }}"
            width="1920"
            height="1080"
            fetchpriority="high"
            loading="eager"
            decoding="async"
        />
    @endif
    <div class="absolute inset-0 bg-gradient-to-b from-site via-site/55 to-site"></div>
    <div class="hb-classic__vignette absolute inset-0" aria-hidden="true"></div>
    <div class="grain-overlay pointer-events-none absolute inset-0" aria-hidden="true"></div>
</div>

{{-- Hero Content --}}
<div class="hb-classic relative z-10 mx-auto flex w-full max-w-[1400px] flex-grow items-center justify-center px-4 pt-16 pb-12 text-center sm:px-6 sm:pt-20 lg:px-8">
    <div class="mx-auto max-w-4xl">
        {{-- Trust Badge --}}
        <div class="animate-fade-up mb-6 flex flex-wrap items-center justify-center gap-2 sm:mb-7">
            <span class="inline-flex items-center gap-2 rounded-full border border-site-line-strong bg-site-fill px-3.5 py-2 backdrop-blur-sm">
                <span class="hb-classic__pulse relative h-1.5 w-1.5 rounded-full bg-site-accent" aria-hidden="true"></span>
                <span class="text-xs font-medium text-site-text sm:text-sm">{{ __('site.home.hero_trust_badge') }}</span>
            </span>
            @if (filled($years))
                <span class="inline-flex items-center gap-2 rounded-full border border-site-accent/25 bg-site-accent-soft px-3.5 py-2 backdrop-blur-sm">
                    <span class="text-xs font-bold text-site-text sm:text-sm">
                        {{ __('site.home.hero_years_badge', ['years' => $years]) }}
                    </span>
                </span>
            @endif
        </div>

        {{-- Animated Headline - Focus Blur Resolve --}}
        <h1 id="hero-heading" class="sr-only">{{ $tagline ?: __('site.home.hero_headline_fallback') }}</h1>
        <div
            id="hero-headline-container"
            aria-labelledby="hero-heading"
            class="hb-classic__title font-headline mx-auto mb-5 text-3xl leading-[1.14] font-bold tracking-tight break-words hyphens-auto text-site-text sm:mb-6 sm:text-4xl sm:leading-[1.08] md:text-5xl lg:text-6xl"
            style="perspective: 900px; min-height: 2.35em"
        ><span data-hero-seed>{{ $tagline ?: __('site.home.hero_headline_animated')[0] }}</span></div>

        {{-- Subhead --}}
        <p
            class="animate-fade-up mx-auto mb-4 max-w-[680px] text-base leading-relaxed text-site-muted sm:text-lg md:text-xl"
            style="animation-delay: 200ms"
        >
            {{ __('site.home.hero_subheadline') }}
        </p>

        {{-- The three audiences are named above the fold, not left for a later
             section to imply. This line stays static while the headline animates. --}}
        <p
            class="animate-fade-up mx-auto mb-8 max-w-[680px] text-sm font-medium text-site-text sm:text-base"
            style="animation-delay: 250ms"
        >
            {{ __('site.home.hero_audience_line') }}
        </p>

        {{-- One primary action. Call and WhatsApp stay as plain urgent text links
             so they never compete with the quote button. --}}
        <div
            class="animate-fade-up flex flex-col items-center justify-center gap-3"
            style="animation-delay: 300ms"
        >
            <a href="{{ route('quote') }}" wire:navigate class="btn-premium-md glow-red-subtle">
                <span>{{ __('site.home.hero_get_quote') }}</span>
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M17 8l4 4m0 0l-4 4m4-4H3"
                    ></path>
                </svg>
            </a>

            <p class="mt-1 flex items-center justify-center gap-2 text-sm text-site-muted">
                <svg class="h-4 w-4 flex-shrink-0 text-site-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <span>{{ __('site.home.hero_proof_line') }}</span>
            </p>

            @if ($contact->hasPhone() || $contact->hasWhatsapp())
                <p class="text-sm text-site-muted">
                    {{ __('site.home.hero_urgent_prefix') }}
                    @if ($contact->hasPhone())
                        <a
                            href="{{ $contact->telHref($contact->primaryPhone) }}"
                            class="font-semibold text-site-link underline underline-offset-4 transition-colors hover:text-site-text focus:outline-none focus-visible:ring-2 focus-visible:ring-site-accent/60"
                        >{{ __('site.home.hero_urgent_call') }}</a>
                    @endif
                    @if ($contact->hasPhone() && $contact->hasWhatsapp())
                        <span> or </span>
                    @endif
                    @if ($contact->hasWhatsapp())
                        <a
                            href="{{ $contact->whatsappHref() }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="font-semibold text-site-link underline underline-offset-4 transition-colors hover:text-site-text focus:outline-none focus-visible:ring-2 focus-visible:ring-site-accent/60"
                        >{{ __('site.home.hero_urgent_whatsapp') }}</a>
                    @endif
                </p>
            @endif
        </div>
    </div>
</div>

<style>
    /* Scoped to the classic hero only. The photograph is washed to 40% and then covered twice:
       once to fade it into the page at top and bottom, once to pull the corners down, so the
       centred copy always has the same ground under it whatever photograph the admin sets. */
    .hb-classic__photo {
        opacity: .55;
        transform: scale(1.04);
    }

    /* Light mode needs a light wash for the dark copy to sit on; the wash is a band rather than a
       blanket, so the photograph still reads at the edges of the frame and only the middle — where
       the words are — is lifted. */
    .hb-classic__vignette {
        background:
            radial-gradient(78% 58% at 50% 47%, color-mix(in srgb, var(--color-site) 88%, transparent) 0%, transparent 72%),
            linear-gradient(to right, rgba(10, 10, 15, .22), transparent 32%, transparent 68%, rgba(10, 10, 15, .22));
    }

    .dark .hb-classic__vignette {
        background:
            radial-gradient(78% 58% at 50% 47%, rgba(10, 10, 15, .7) 0%, transparent 74%),
            linear-gradient(to right, rgba(0, 0, 0, .45), transparent 30%, transparent 70%, rgba(0, 0, 0, .45));
    }

    .hb-classic__pulse::after {
        content: "";
        position: absolute;
        inset: 0;
        border-radius: inherit;
        background: inherit;
        animation: hb-classic-ping 2.6s cubic-bezier(.22, 1, .36, 1) infinite;
    }

    @keyframes hb-classic-ping {
        0% { transform: scale(1); opacity: .55; }
        70%, 100% { transform: scale(2.8); opacity: 0; }
    }

    @media (prefers-reduced-motion: reduce) {
        .hb-classic__pulse::after {
            animation: none;
        }

        .hb-classic__photo {
            transform: none;
        }
    }
</style>
