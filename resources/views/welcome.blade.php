<x-layouts::site title="Highblossom | Auto Glass For Drivers, Fleets And Machinery In Gaborone">
    {{-- Page scoped motion for the two new sections. Nothing here touches the
         shared design tokens, and noscript keeps both sections fully readable. --}}
    <style>
        [data-home-reveal] {
            opacity: 0;
            transform: translateY(32px);
            transition:
                opacity 700ms cubic-bezier(0.22, 1, 0.36, 1),
                transform 700ms cubic-bezier(0.22, 1, 0.36, 1);
        }

        [data-home-reveal].is-revealed {
            opacity: 1;
            transform: none;
        }

        .hb-tagline {
            max-width: 680px;
        }

        .hb-tagline-word {
            display: inline-block;
            opacity: 0.3;
            transition: opacity 600ms cubic-bezier(0.22, 1, 0.36, 1);
        }

        .hb-tagline-word.is-on {
            opacity: 1;
        }

        @media (prefers-reduced-motion: reduce) {
            [data-home-reveal],
            .hb-tagline-word {
                opacity: 1;
                transform: none;
                transition: none;
            }
        }
    </style>
    <noscript>
        <style>
            [data-home-reveal],
            .hb-tagline-word {
                opacity: 1 !important;
                transform: none !important;
            }
        </style>
    </noscript>

    <!-- Hero Section - Cinematic Dark -->
    <header id="page-hero" class="relative flex min-h-[100dvh] w-full flex-col overflow-hidden bg-site">
        <style>
            @media (prefers-reduced-motion: reduce) {
                .animate-fade-up,
                .animate-pulse {
                    animation: none !important;
                    transition: none !important;
                }
            }
        </style>
        {{--
            The hero itself is a style switch. Each layout is opt-in from the admin and only
            actually opt-in once its material exists; SiteService resolves that, so this branch
            never has to guess which hero a visitor is about to see — and the classic block is
            the floor every other branch stands on.
        --}}
        @switch($heroStyle)
            @case(\App\Enums\HeroStyle::Split)
                <x-hero.split
                    :tagline="$homeTagline"
                    :photo="$heroPhoto"
                    :photo-alt="$heroPhotoAlt"
                    :years="$homeYearsExperience"
                    :brand="$companyName"
                    :button="$heroButton"
                    :whatsapp="$contact?->whatsappHref()"
                    :stats="$heroStats"
                />
                @break

            @case(\App\Enums\HeroStyle::Typography)
                <x-hero.typography
                    :tagline="$homeTagline"
                    :photo="$heroPhoto"
                    :photo-alt="$heroPhotoAlt"
                    :years="$homeYearsExperience"
                    :brand="$companyName"
                    :button="$heroButton"
                    :whatsapp="$contact?->whatsappHref()"
                    :stats="$heroStats"
                />
                @break

            @case(\App\Enums\HeroStyle::Cinematic)
                <x-hero.cinematic
                    :slides="$heroSlides"
                    :stats="$heroStats"
                    :autoplay="$heroAutoplay"
                    :button="$heroButton"
                    :whatsapp="$contact?->whatsappHref()"
                    :brand="$companyName"
                />
                @break

            @case(\App\Enums\HeroStyle::Editorial)
                <x-hero.editorial
                    :tagline="$homeTagline"
                    :photo="$heroPhoto"
                    :photo-alt="$heroPhotoAlt"
                    :years="$homeYearsExperience"
                    :brand="$companyName"
                    :button="$heroButton"
                    :whatsapp="$contact?->whatsappHref()"
                    :stats="$heroStats"
                />
                @break

            @case(\App\Enums\HeroStyle::Interactive)
                <x-hero.interactive
                    :tagline="$homeTagline"
                    :photo="$heroPhoto"
                    :photo-alt="$heroPhotoAlt"
                    :years="$homeYearsExperience"
                    :brand="$companyName"
                    :button="$heroButton"
                    :whatsapp="$contact?->whatsappHref()"
                />
                @break

            @default
                <x-hero.static :hero-image="$heroImage" :tagline="$homeTagline" :years="$homeYearsExperience" />
        @endswitch

        <div
            x-data="{
                activeCard: null,
                steps: [
                    {
                        title: 'Free Quote',
                        description: 'Request instant quote online or call',
                        details:
                            'Get a free, no-obligation quote within minutes. Simply provide your vehicle details and glass type, or call our team directly for immediate assistance.',
                        icon: `<svg class=\'w-5 h-5 text-site-link\' fill=\'none\' stroke=\'currentColor\' viewBox=\'0 0 24 24\'><path stroke-linecap=\'round\' stroke-linejoin=\'round\' stroke-width=\'2\' d=\'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z\'></path></svg>`,
                    },
                    {
                        title: 'Schedule',
                        description: 'Choose convenient appointment time',
                        details:
                            'Select a time that works for you. We offer flexible scheduling including same-day service for urgent repairs to get you back on the road.',
                        icon: `<svg class=\'w-5 h-5 text-site-link\' fill=\'none\' stroke=\'currentColor\' viewBox=\'0 0 24 24\'><path stroke-linecap=\'round\' stroke-linejoin=\'round\' stroke-width=\'2\' d=\'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z\'></path></svg>`,
                    },
                    {
                        title: 'Mobile Service',
                        description: 'We come to your location',
                        details:
                            'Our mobile technicians come to your home or office. Fully equipped vehicles for on-site glass replacement and high-precision calibration.',
                        icon: `<svg class=\'w-5 h-5 text-site-link\' fill=\'none\' stroke=\'currentColor\' viewBox=\'0 0 24 24\'><path stroke-linecap=\'round\' stroke-linejoin=\'round\' stroke-width=\'2\' d=\'M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z\'></path><path stroke-linecap=\'round\' stroke-linejoin=\'round\' stroke-width=\'2\' d=\'M15 11a3 3 0 11-6 0 3 3 0 016 0z\'></path></svg>`,
                    },
                    {
                        title: 'Quality Check',
                        description: 'Final inspection and warranty',
                        details:
                            'Every installation passes rigorous safety and quality inspections. Backed by our lifetime workmanship warranty for complete peace of mind.',
                        icon: `<svg class=\'w-5 h-5 text-site-link\' fill=\'none\' stroke=\'currentColor\' viewBox=\'0 0 24 24\'><path stroke-linecap=\'round\' stroke-linejoin=\'round\' stroke-width=\'2\' d=\'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z\'></path></svg>`,
                    },
                ],
            }"
            class="relative z-10 w-full border-t border-site-line bg-site/50 py-6 backdrop-blur-sm md:py-6"
        >
            <div class="mx-auto max-w-[1400px] px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 items-start gap-4 md:grid-cols-2 md:gap-6 lg:grid-cols-4">
                    <template x-for="(step, index) in steps" :key="index">
                        <button
                            type="button"
                            @click="activeCard = index"
                            class="glass-card group animate-fade-up cursor-pointer rounded-xl p-4 transition-[transform,box-shadow] duration-300 hover:scale-[1.03] hover:shadow-[#DC2626]/20 focus:outline-none focus-visible:ring-2 focus-visible:ring-site-accent/60 active:scale-[0.97] md:p-6"
                            :style="`animation-delay: ${index * 100}ms`"
                        >
                            <div class="flex items-start justify-between">
                                <div
                                    class="mb-3 flex h-10 w-10 items-center justify-center rounded-lg bg-site-accent-soft transition-colors group-hover:bg-site-accent/20"
                                    x-html="step.icon"
                                ></div>
                                <svg class="h-4 w-4 text-site-muted opacity-50 transition-opacity group-hover:opacity-100" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                </svg>
                            </div>
                            <h3 class="mb-1 text-sm font-semibold text-site-text md:text-base" x-text="step.title"></h3>
                            <p
                                class="line-clamp-1 text-xs leading-relaxed text-site-muted md:text-sm"
                                x-text="step.description"
                            ></p>
                        </button>
                    </template>
                </div>
            </div>

            {{-- Modal Overlay --}}
            <template x-teleport="body">
                <div
                    x-show="activeCard !== null"
                    x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0"
                    x-transition:enter-end="opacity-100"
                    x-transition:leave="transition ease-in duration-200"
                    x-transition:leave-start="opacity-100"
                    x-transition:leave-end="opacity-0"
                    class="fixed inset-0 z-[100] flex items-center justify-center bg-[#0A0A0F]/80 p-4 backdrop-blur-md"
                >
                    <div
                        x-show="activeCard !== null"
                        @click.away="activeCard = null"
                        @keydown.escape.window="activeCard = null"
                        x-transition:enter="transition cubic-bezier(0.32, 0.72, 0, 1) duration-500"
                        x-transition:enter-start="opacity-0 scale-95 translateY(20px)"
                        x-transition:enter-end="opacity-100 scale-100 translateY(0)"
                        x-transition:leave="transition ease-in duration-200"
                        x-transition:leave-start="opacity-100 scale-100"
                        x-transition:leave-end="opacity-0 scale-95"
                        role="dialog"
                        aria-modal="true"
                        aria-labelledby="modal-title"
                        aria-describedby="modal-desc"
                        x-ref="dialog"
                        tabindex="-1"
                        x-effect="activeCard !== null && $nextTick(() =&gt; $refs.dialog.focus())"
                        class="glass-card w-full max-w-lg overflow-hidden rounded-2xl border border-site-line-strong shadow-2xl shadow-black/50"
                    >
                        <div class="p-8">
                            <div class="mb-6 flex items-start justify-between">
                                <div
                                    class="flex h-14 w-14 items-center justify-center rounded-2xl bg-site-accent-soft"
                                    x-html="
                                        activeCard !== null ? steps[activeCard].icon.replace('w-5 h-5', 'w-7 h-7') : ''
                                    "
                                ></div>
                                <button
                                    @click="activeCard = null"
                                    aria-label="Close"
                                    type="button"
                                    class="rounded-full p-2 text-site-muted transition-colors hover:bg-site-fill hover:text-site-text focus:outline-none focus-visible:ring-2 focus-visible:ring-site-accent/60"
                                >
                                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                </button>
                            </div>

                            <h2
                                id="modal-title"
                                class="font-headline mb-2 text-2xl font-bold text-site-text"
                                x-text="activeCard !== null ? steps[activeCard].title : ''"
                            ></h2>
                            <p
                                id="modal-desc"
                                class="mb-6 font-medium text-site-link"
                                x-text="activeCard !== null ? steps[activeCard].description : ''"
                            ></p>

                            <div class="space-y-4">
                                <p
                                    class="text-lg leading-relaxed text-site-muted"
                                    x-text="activeCard !== null ? steps[activeCard].details : ''"
                                ></p>
                            </div>

                            <div class="mt-8 flex gap-4">
                                <button
                                    @click="activeCard = null"
                                    class="flex-1 rounded-xl bg-site-accent py-4 font-bold text-site-accent-ink transition-[background-color,transform] hover:bg-site-accent-hover active:scale-[0.98]"
                                >
                                    Got it
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </template>
        </div>
    </header>

    {{-- Proof strip: real counters where records back them, admin fact tiles elsewhere. --}}
    <x-site.fact-tiles :stats="$homeStats" :tiles="$factTiles" />

    {{-- Three audiences, three entry points, three sets of proof. High on the
         page so the answer to "who is this for" is visible, not implied. --}}
    <x-site.audience-cards />

    <!-- Services Preview Section -->
    <section id="services" class="bg-site py-24 lg:py-32">
        <div class="mx-auto max-w-[1400px] px-6 lg:px-8">
            {{-- Section Header --}}
            <div class="mb-16 flex flex-col items-start justify-between gap-6 lg:flex-row lg:items-end">
                <div>
                    <div class="mb-3 text-sm font-semibold tracking-wider text-site-link uppercase">
                        {{ __('site.home.services_section_label') }}
                    </div>
                    <h2 class="font-headline text-4xl font-bold tracking-tight text-site-text md:text-5xl">
                        {{ __('site.home.services_title') }}
                    </h2>
                </div>
                <a
                    href="{{ route('services') }}"
                    wire:navigate
                    class="btn-glass px-8 py-4 text-lg"
                >
                    <span>{{ __('site.home.services_view_all') }}</span>
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M17 8l4 4m0 0l-4 4m4-4H3"
                        ></path>
                    </svg>
                </a>
            </div>

            {{-- Services grid: photo tiles driven by the services table. Hides
                 itself when no service is active. --}}
            @if ($featuredServices->isNotEmpty())
                <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($featuredServices as $service)
                        <x-site.service-tile :service="$service" />
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    {{-- Repeated CTA #1 — same component as the one after the process steps. --}}
    <x-site.cta-band :heading="$homeCtaHeading" :text="$homeCtaText" />

    {{-- Urgency band — sits between services and the process steps. --}}
    @if ($homeUrgencyEnabled)
        <x-site.urgency-band :text="$homeUrgencyText" />
    @endif

    {{-- Recent Work: the whole section, header included, hides with no featured shots. --}}
    @if ($featuredGalleryImages->isNotEmpty())
        <section id="gallery" class="bg-site-surface py-24 lg:py-32">
            <div class="mx-auto max-w-[1400px] px-6 lg:px-8">
                {{-- Section Header --}}
                <div class="mb-12 flex flex-col items-start justify-between gap-6 lg:flex-row lg:items-end">
                    <div>
                        <div class="mb-3 text-sm font-semibold tracking-wider text-site-link uppercase">
                            {{ __('site.home.gallery_section_label') }}
                        </div>
                        <h2 class="font-headline text-4xl font-bold tracking-tight text-site-text md:text-5xl">
                            {{ __('site.home.gallery_title') }}
                        </h2>
                    </div>
                    <a
                        href="{{ route('gallery') }}"
                        wire:navigate
                        class="btn-glass min-h-[44px] px-6 py-3 text-base sm:px-8 sm:py-4 sm:text-lg"
                    >
                        <span>{{ __('site.home.gallery_view_full') }}</span>
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M17 8l4 4m0 0l-4 4m4-4H3"
                            ></path>
                        </svg>
                    </a>
                </div>

                {{-- Photo cards linking through to the gallery. Uniform grid so
                     any count from one to six lays out cleanly. --}}
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($featuredGalleryImages as $image)
                        <a
                            href="{{ route('gallery') }}"
                            wire:navigate
                            class="group relative block overflow-hidden rounded-2xl focus:outline-none focus-visible:ring-2 focus-visible:ring-site-accent focus-visible:ring-offset-2 focus-visible:ring-offset-site-surface"
                            aria-label="{{ __('site.home.gallery_view_full') }} — {{ $image->title }}"
                        >
                            <img
                                alt="{{ $image->title }}"
                                class="aspect-[4/3] w-full object-cover transition-transform duration-700 group-hover:scale-[1.05]"
                                src="{{ $image->image_url }}"
                                width="800"
                                height="600"
                                loading="lazy"
                                decoding="async"
                            />
                            <div class="absolute inset-0 bg-gradient-to-t from-site via-site/25 to-transparent"></div>
                            <div class="absolute right-0 bottom-0 left-0 p-6">
                                @if (filled($image->category?->name))
                                    <div class="mb-3 inline-flex items-center gap-2 rounded-full border border-site-line-strong bg-site-fill-hover px-3 py-1">
                                        <span class="text-xs font-semibold text-site-text uppercase">{{ str_replace('_', ' ', $image->category->name) }}</span>
                                    </div>
                                @endif
                                <h3 class="font-headline text-lg font-bold text-site-text">{{ $image->title }}</h3>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Warranty: the guarantee that used to be a single line inside step three. --}}
    <x-site.warranty-band
        :heading="$homeWarrantyHeading"
        :text="$homeWarrantyText"
        :highlights="$warrantyHighlights"
    />

    <!-- Process / Why Choose Us Section -->
    @if ($processSteps->isNotEmpty())
        <section id="process" class="bg-site py-24 lg:py-32">
            <div class="mx-auto max-w-[1400px] px-6 lg:px-8">
                <div class="mx-auto mb-16 max-w-2xl text-center">
                    <div class="mb-3 text-sm font-semibold tracking-wider text-site-link uppercase">
                        {{ __('site.home.why_choose_label') }}
                    </div>
                    <h2 class="font-headline text-4xl font-bold tracking-tight text-site-text md:text-5xl">
                        {{ __('site.home.why_choose_title') }}
                    </h2>
                </div>

                <div class="grid grid-cols-1 gap-8 md:grid-cols-3">
                    @foreach ($processSteps as $index => $step)
                        <div class="glass-card rounded-2xl p-8 text-center">
                            <div class="mx-auto mb-6 flex h-16 w-16 items-center justify-center rounded-full bg-site-accent-soft text-2xl font-bold text-site-link">
                                {{ $index + 1 }}
                            </div>
                            <h3 class="font-headline mb-3 text-xl font-bold text-site-text">{{ $step['title'] }}</h3>
                            <p class="text-sm leading-relaxed text-site-muted">{{ $step['text'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- Repeated CTA #2 — after the process steps. --}}
        <x-site.cta-band :heading="$homeCtaHeading" :text="$homeCtaText" />
    @endif

    {{-- The tagline moment sits in the mid page argument, separate from the hero. --}}
    <x-site.tagline-reveal />

    {{-- Partner logos only render when at least one real logo exists. --}}
    <x-site.partner-strip :partners="$partners" />

    {{-- Testimonials: hidden in full until a published review exists. --}}
    @if ($hasTestimonials)
        <section class="bg-site-surface py-24 lg:py-32">
            <div class="mx-auto max-w-[1400px] px-6 lg:px-8">
                {{-- Section Header --}}
                <div class="mb-12">
                    <div class="mb-3 text-sm font-semibold tracking-wider text-site-link uppercase">
                        {{ __('site.home.testimonials_label') }}
                    </div>
                    <h2 class="font-headline text-4xl font-bold tracking-tight text-site-text md:text-5xl">
                        {{ __('site.home.testimonials_title') }}
                    </h2>
                </div>

                <div class="grid gap-8 lg:grid-cols-3">
                    {{-- Quote wall --}}
                    <div class="grid gap-6 md:grid-cols-2 lg:col-span-2">
                        @foreach ($otherTestimonials as $testimonial)
                            <x-site.testimonial-card :testimonial="$testimonial" />
                        @endforeach

                        @if ($otherTestimonials->isEmpty() && $featuredTestimonial)
                            <div class="md:col-span-2">
                                <x-site.testimonial-card :testimonial="$featuredTestimonial" :featured="true" />
                            </div>
                        @endif
                    </div>

                    {{-- Featured quote --}}
                    @if ($featuredTestimonial && $otherTestimonials->isNotEmpty())
                        <div class="space-y-6">
                            <x-site.testimonial-card :testimonial="$featuredTestimonial" :featured="true" />
                        </div>
                    @endif
                </div>
            </div>
        </section>
    @endif

    {{-- Where we fit: service area, mobile coverage and the workshop address. --}}
    <x-site.service-area :area="$homeServiceArea" :coverage="$homeMobileCoverage" />

    {{-- Questions come from settings; the section and its FAQPage data hide together. --}}
    <x-site.faq :faqs="$faqs" />


    <!-- Final CTA Section -->
    <section class="bg-gradient-to-b from-site-surface to-site py-24 lg:py-32">
        <div class="mx-auto max-w-[1400px] px-6 lg:px-8">
            <div class="glass-card relative overflow-hidden rounded-3xl p-8 text-center sm:p-12 lg:p-16">
                {{-- Background Glow --}}
                <div class="absolute top-1/2 left-1/2 h-[600px] w-[600px] -translate-x-1/2 -translate-y-1/2 rounded-full bg-site-accent-soft blur-[100px]" aria-hidden="true"></div>

                <div class="relative z-10">
                    @if (filled($homeFinalCtaHeading))
                        <h2 class="font-headline mb-6 text-4xl font-bold tracking-tight text-site-text md:text-5xl lg:text-6xl">
                            {{ $homeFinalCtaHeading }}
                        </h2>
                    @endif

                    @if (filled($homeFinalCtaText))
                        <p class="mx-auto mb-10 max-w-2xl text-lg text-site-muted">
                            {{ $homeFinalCtaText }}
                        </p>
                    @endif

                    <x-site.contact-buttons
                        :quote-label="__('site.home.cta_band_quote')"
                        size="lg"
                        class="mb-6"
                    />

                    <p class="text-sm text-site-muted">
                        {{ __('site.home.hero_proof_line') }}
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Quick Info Section -->
    <section class="border-t border-site-line bg-site py-12">
        <div class="mx-auto max-w-[1400px] px-6 lg:px-8">
            <div class="flex flex-col items-center justify-between gap-6 md:flex-row">
                <div class="flex items-center gap-4">
                    <div class="flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-full bg-site-accent-soft">
                        <svg class="h-5 w-5 text-site-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"
                            ></path>
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"
                            ></path>
                        </svg>
                    </div>
                    <div>
                        @if (filled($contact->address))
                            <div class="text-sm font-semibold text-site-text">{{ $contact->address }}</div>
                        @endif

                        @if ($contact->openingHours()->isNotEmpty())
                            <div class="text-xs text-site-muted">
                                {{ $contact->openingHours()->implode(' | ') }}
                            </div>
                        @endif
                    </div>
                </div>

                @if ($contact->hasPhone())
                    <div class="flex items-center gap-4">
                        <div class="flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-full bg-site-accent-soft">
                            <svg class="h-5 w-5 text-site-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"
                                ></path>
                            </svg>
                        </div>
                        <div>
                            <a
                                href="{{ $contact->telHref($contact->primaryPhone) }}"
                                class="text-sm font-semibold text-site-text transition-colors hover:text-site-link focus:outline-none focus-visible:ring-2 focus-visible:ring-site-accent/60"
                            >{{ $contact->primaryPhone }}</a>
                            <div class="text-xs text-site-muted">{{ __('site.home.quick_info_call_hint') }}</div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </section>

    {{-- Soft Blur In Animation Script --}}
    <script>
        (function () {
            const phrases = @json(__('site.home.hero_headline_animated'));
            const container = document.getElementById('hero-headline-container');

            if (!container || !phrases || phrases.length === 0) return;

            // Respect reduced motion: keep the server-rendered headline static.
            if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

            // Animation parameters from soft-blur-in spec
            const ENTER_DURATION = 648; // scaled from 900ms * 0.72
            const ENTER_STAGGER = 18; // scaled from 25ms * 0.72
            const EXIT_DURATION = 432; // scaled from 600ms * 0.72
            const EXIT_STAGGER = 11; // scaled from 15ms * 0.72
            const HOLD_MS = 550;
            const GAP_MS = 320;
            const MICRO_DELAY_MS = 0;
            const Y_TRAVEL_MULTIPLIER = 0.58;
            const INITIAL_DELAY_MS = Math.random() * 400;

            const ENTER_EASING = 'cubic-bezier(0.22, 1, 0.36, 1)';
            const EXIT_EASING = 'cubic-bezier(0.64, 0, 0.78, 0)';

            let currentIndex = 0;
            let activeAnimations = [];
            let activeTimeout = null;
            let isRunning = true;

            function createPhrase(text) {
                // A span, not an h1: the hero already owns the page's single h1 (#hero-heading,
                // which also labels this container). Injecting a heading per rotating phrase
                // would ship two or three h1s and reshuffle the document outline every cycle.
                // Tailwind's preflight makes headings inherit size and weight, so this renders
                // identically to the h1 it replaces.
                const title = document.createElement('span');
                title.className = 'text-animation-title';
                title.style.cssText =
                    'display: inline-block; transform-style: preserve-3d; backface-visibility: hidden; will-change: transform, opacity, filter; width: 100%;';

                // Animate per character, but keep each word in one unbreakable
                // inline block. Without the word wrapper the browser wraps at
                // any character boundary and splits words across lines.
                const units = [];

                text.split(/(\s+)/).forEach((chunk) => {
                    if (chunk === '') return;

                    if (/^\s+$/.test(chunk)) {
                        title.appendChild(document.createTextNode(chunk));
                        return;
                    }

                    const word = document.createElement('span');
                    word.style.cssText = 'display: inline-block; white-space: nowrap;';

                    Array.from(chunk).forEach((char) => {
                        const unit = document.createElement('span');
                        unit.className = 'text-animation-unit';
                        unit.textContent = char;
                        unit.style.cssText =
                            'display: inline-block; backface-visibility: hidden; will-change: transform, opacity, filter; white-space: pre; transform-origin: 50% 55%;';
                        word.appendChild(unit);
                        units.push(unit);
                    });

                    title.appendChild(word);
                });

                return { title, units };
            }

            function applyEnterFrom(element) {
                const yStart = 16 * Y_TRAVEL_MULTIPLIER;
                element.style.opacity = '0';
                element.style.transform = `translate3d(0, ${yStart}px, 0)`;
                element.style.filter = 'blur(12px)';
            }

            function applyEnterTo(element) {
                element.style.opacity = '1';
                element.style.transform = 'translate3d(0, 0, 0)';
                element.style.filter = 'blur(0px)';
            }

            function applyExitFrom(element) {
                element.style.opacity = '1';
                element.style.transform = 'translate3d(0, 0, 0)';
                element.style.filter = 'blur(0px)';
            }

            function applyExitTo(element) {
                const yEnd = -16 * Y_TRAVEL_MULTIPLIER;
                element.style.opacity = '0';
                element.style.transform = `translate3d(0, ${yEnd}px, 0)`;
                element.style.filter = 'blur(12px)';
            }

            async function enterAnimation(elements) {
                const promises = elements.map((element, index) => {
                    const delay = index * ENTER_STAGGER;
                    const yStart = 16 * Y_TRAVEL_MULTIPLIER;
                    const keyframes = [
                        {
                            opacity: 0,
                            transform: `translate3d(0, ${yStart}px, 0)`,
                            filter: 'blur(12px)',
                        },
                        {
                            opacity: 1,
                            transform: 'translate3d(0, 0, 0)',
                            filter: 'blur(0px)',
                        },
                    ];

                    const animation = element.animate(keyframes, {
                        delay: delay,
                        duration: ENTER_DURATION,
                        easing: ENTER_EASING,
                        fill: 'forwards',
                    });

                    activeAnimations.push(animation);
                    return animation.finished;
                });

                await Promise.all(promises);
                activeAnimations = [];
            }

            async function exitAnimation(elements) {
                const promises = elements.map((element, index) => {
                    const delay = index * EXIT_STAGGER;
                    const yEnd = -16 * Y_TRAVEL_MULTIPLIER;
                    const keyframes = [
                        {
                            opacity: 1,
                            transform: 'translate3d(0, 0, 0)',
                            filter: 'blur(0px)',
                        },
                        {
                            opacity: 0,
                            transform: `translate3d(0, ${yEnd}px, 0)`,
                            filter: 'blur(12px)',
                        },
                    ];

                    const animation = element.animate(keyframes, {
                        delay: delay,
                        duration: EXIT_DURATION,
                        easing: EXIT_EASING,
                        fill: 'forwards',
                    });

                    activeAnimations.push(animation);
                    return animation.finished;
                });

                await Promise.all(promises);
                activeAnimations = [];
            }

            function sleep(ms) {
                return new Promise((resolve) => {
                    activeTimeout = setTimeout(resolve, ms);
                });
            }

            async function runAnimationLoop() {
                if (!isRunning) return;

                // Initial delay
                await sleep(INITIAL_DELAY_MS);

                // Create and animate first phrase, replacing the static seed
                let { title, units } = createPhrase(phrases[currentIndex]);
                units.forEach((unit) => applyEnterFrom(unit));
                container.querySelector('[data-hero-seed]')?.remove();
                container.appendChild(title);
                await enterAnimation(units);

                // Loop
                while (isRunning) {
                    await sleep(HOLD_MS);

                    if (!isRunning) break;

                    // Exit current phrase
                    await exitAnimation(units);

                    if (!isRunning) break;

                    // Prepare next phrase
                    currentIndex = (currentIndex + 1) % phrases.length;
                    const nextPhrase = createPhrase(phrases[currentIndex]);
                    nextPhrase.units.forEach((unit) => applyEnterFrom(unit));

                    await sleep(MICRO_DELAY_MS);

                    if (!isRunning) break;

                    // Replace and enter next phrase
                    container.replaceChild(nextPhrase.title, title);
                    title = nextPhrase.title;
                    units = nextPhrase.units;
                    await enterAnimation(units);

                    await sleep(GAP_MS);
                }
            }

            function cleanup() {
                isRunning = false;
                activeAnimations.forEach((animation) => {
                    animation.cancel();
                });
                activeAnimations = [];
                if (activeTimeout) {
                    clearTimeout(activeTimeout);
                    activeTimeout = null;
                }
            }

            // Start animation when DOM is ready
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', runAnimationLoop);
            } else {
                runAnimationLoop();
            }

            // This IIFE re-runs on every view of the home page, so the teardown itself is
            // bound once per document and always disposes the newest copy. pagehide alone
            // is not enough: wire:navigate never fires it.
            window.__heroAnimationCleanup = cleanup;

            if (! window.__heroTeardownBound) {
                window.__heroTeardownBound = true;
                window.addEventListener('beforeunload', () => window.__heroAnimationCleanup?.());
                window.addEventListener('pagehide', () => window.__heroAnimationCleanup?.());
                document.addEventListener('livewire:navigate', () => window.__heroAnimationCleanup?.());
            }
        })();
    </script>
    {{-- Mobile Sticky Conversion Bar: Call and WhatsApp always within reach. --}}
    @if ($contact->hasWhatsapp() || $contact->hasPhone())
        <div class="h-[88px] md:hidden" aria-hidden="true"></div>
        <div
            id="mobile-sticky-bar"
            class="pointer-events-none fixed bottom-0 left-1/2 z-40 w-full max-w-md -translate-x-1/2 px-3 pb-[max(0.75rem,env(safe-area-inset-bottom))] md:hidden"
            aria-hidden="true"
        >
            <div
                id="mobile-sticky-inner"
                class="flex translate-y-3 items-center gap-2 rounded-full border border-site-line-strong bg-site-glass p-1.5 opacity-0 shadow-2xl shadow-black/50 backdrop-blur-xl transition-[transform,opacity] duration-300 ease-out"
            >
                @if ($contact->hasPhone())
                    <a
                        href="{{ $contact->telHref($contact->primaryPhone) }}"
                        class="flex min-h-[44px] flex-1 items-center justify-center gap-2 rounded-full bg-site-accent px-4 py-3 text-sm font-bold text-white shadow-lg shadow-[#DC2626]/30 transition-[background-color,transform] hover:bg-site-accent-hover active:scale-[0.98] focus:outline-none focus-visible:ring-2 focus-visible:ring-white/70"
                    >
                        <svg class="h-5 w-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                        </svg>
                        <span>{{ __('site.home.sticky_call') }}</span>
                    </a>
                @endif

                @if ($contact->hasWhatsapp())
                    <a
                        href="{{ $contact->whatsappHref() }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="flex min-h-[44px] flex-1 items-center justify-center gap-2 rounded-full border border-emerald-400/25 bg-site-fill px-4 py-3 text-sm font-bold text-site-text transition-[border-color,background-color,transform] hover:border-emerald-400/50 hover:bg-emerald-400/10 active:scale-[0.98] focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-400/70"
                    >
                        <svg class="h-5 w-5 flex-shrink-0 text-[#25D366]" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.182-.008-.391-.011-.6-.011-.207 0-.544.079-.829.396-.286.319-1.095 1.068-1.095 2.617 0 1.55 1.095 3.05 1.248 3.26.153.21 2.153 3.3 5.223 4.63.73.315 1.3.483 1.743.618.753.225 1.438.193 1.983.117.604-.09 1.84-.752 2.103-1.479.262-.727.262-1.349.183-1.479-.079-.13-.296-.203-.594-.351m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.398 0 .16 5.237.157 11.716c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.504 0 11.79-5.286 11.793-11.793a11.821 11.821 0 00-3.48-8.413z"/>
                        </svg>
                        <span>{{ __('site.home.sticky_whatsapp') }}</span>
                    </a>
                @endif
            </div>
        </div>
    @endif

    <script>
        (function () {
            'use strict';

            const bar = document.getElementById('mobile-sticky-bar');
            const inner = document.getElementById('mobile-sticky-inner');
            const hero = document.getElementById('page-hero');
            if (!bar || !inner) return;

            const HIDDEN = ['pointer-events-none', 'opacity-0', 'translate-y-3'];
            const SHOWN = ['pointer-events-auto', 'opacity-100', 'translate-y-0'];

            if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                inner.classList.remove('duration-300', 'ease-out', 'translate-y-3');
            }

            let heroVisible = true;
            let lastY = window.scrollY;
            let ticking = false;
            let visible = false;

            function setState(show) {
                if (show === visible) return;
                visible = show;
                inner.classList.remove(...(show ? HIDDEN : SHOWN));
                inner.classList.add(...(show ? SHOWN : HIDDEN));
                bar.setAttribute('aria-hidden', show ? 'false' : 'true');
            }

            function evaluate() {
                ticking = false;
                const y = window.scrollY;
                const doc = document.documentElement;
                const nearBottom = y + window.innerHeight >= doc.scrollHeight - 120;

                if (nearBottom) {
                    lastY = y;
                    setState(true);
                    return;
                }
                if (heroVisible) {
                    lastY = y;
                    setState(false);
                    return;
                }

                const delta = y - lastY;
                if (Math.abs(delta) < 6) return;
                lastY = y;
                setState(delta < 0);
            }

            function onScroll() {
                if (!ticking) {
                    ticking = true;
                    requestAnimationFrame(evaluate);
                }
            }

            let heroObserver = null;

            if (hero && 'IntersectionObserver' in window) {
                heroObserver = new IntersectionObserver(
                    (entries) => {
                        heroVisible = entries[0].isIntersecting;
                        evaluate();
                    },
                    { threshold: 0 }
                );
                heroObserver.observe(hero);
            } else {
                heroVisible = false;
            }

            window.addEventListener('scroll', onScroll, { passive: true });
            window.addEventListener('resize', onScroll, { passive: true });
            evaluate();

            // Re-runs on every view of the home page, so one document-level teardown is
            // bound and handed the newest disposer each time. pagehide never fires on a
            // wire:navigate, so the observer and listeners would otherwise leak per visit.
            window.__stickyBarCleanup = function cleanup() {
                window.removeEventListener('scroll', onScroll);
                window.removeEventListener('resize', onScroll);
                heroObserver?.disconnect();
            };

            if (! window.__stickyBarTeardownBound) {
                window.__stickyBarTeardownBound = true;
                window.addEventListener('pagehide', () => window.__stickyBarCleanup?.());
                document.addEventListener('livewire:navigate', () => window.__stickyBarCleanup?.());
            }
        })();
    </script>

    {{-- Section entrances and the word by word tagline reveal. Both are bound
         once per page view and disposed of on wire:navigate, like the other
         homepage scripts. --}}
    <script>
        (function () {
            'use strict';

            const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            const tagline = document.getElementById('tagline');
            const words = tagline ? Array.from(tagline.querySelectorAll('[data-tagline-word]')) : [];
            const reveals = Array.from(document.querySelectorAll('[data-home-reveal]'));
            let revealObserver = null;
            let onScroll = null;

            // Each section rises once as it enters the viewport, never replaying.
            if (reveals.length) {
                if (reduce || !('IntersectionObserver' in window)) {
                    reveals.forEach((element) => element.classList.add('is-revealed'));
                } else {
                    revealObserver = new IntersectionObserver(
                        (entries) => {
                            entries.forEach((entry) => {
                                if (!entry.isIntersecting) return;
                                entry.target.classList.add('is-revealed');
                                revealObserver.unobserve(entry.target);
                            });
                        },
                        { threshold: 0.08, rootMargin: '0px 0px -40px 0px' }
                    );
                    reveals.forEach((element) => revealObserver.observe(element));
                }
            }

            // Words wake in reading order as the section crosses the trigger line.
            // Scroll work is throttled through requestAnimationFrame, never per frame.
            if (words.length) {
                if (reduce) {
                    words.forEach((word) => word.classList.add('is-on'));
                } else {
                    let ticking = false;
                    let lastCount = -1;

                    const update = () => {
                        ticking = false;
                        const rect = tagline.getBoundingClientRect();
                        const trigger = window.innerHeight * 0.78;
                        const span = Math.max(rect.height, 1);
                        const progress = Math.min(1, Math.max(0, (trigger - rect.top) / span));
                        const count = Math.round(progress * words.length);
                        if (count === lastCount) return;
                        for (let i = Math.max(lastCount + 1, 0); i < count && i < words.length; i += 1) {
                            words[i].classList.add('is-on');
                        }
                        lastCount = count;
                    };

                    onScroll = () => {
                        if (!ticking) {
                            ticking = true;
                            requestAnimationFrame(update);
                        }
                    };

                    window.addEventListener('scroll', onScroll, { passive: true });
                    window.addEventListener('resize', onScroll, { passive: true });
                    update();
                }
            }

            window.__homeVisualCleanup = function cleanup() {
                revealObserver?.disconnect();
                if (onScroll) {
                    window.removeEventListener('scroll', onScroll);
                    window.removeEventListener('resize', onScroll);
                }
            };

            if (!window.__homeVisualTeardownBound) {
                window.__homeVisualTeardownBound = true;
                window.addEventListener('pagehide', () => window.__homeVisualCleanup?.());
                document.addEventListener('livewire:navigate', () => window.__homeVisualCleanup?.());
            }
        })();
    </script>
</x-layouts::site>
