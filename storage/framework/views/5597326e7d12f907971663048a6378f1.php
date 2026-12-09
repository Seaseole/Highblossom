<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'slides' => [],
    'stats' => [],
    'autoplay' => true,
    'button' => ['label' => '', 'url' => ''],
    'whatsapp' => null,
    'brand' => null,
]));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter(([
    'slides' => [],
    'stats' => [],
    'autoplay' => true,
    'button' => ['label' => '', 'url' => ''],
    'whatsapp' => null,
    'brand' => null,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    use App\Support\HeroSlides;

    $count = count($slides);
    $sizes = HeroSlides::SIZES;
    $interval = HeroSlides::AUTOPLAY_MS;
    $crossfade = HeroSlides::CROSSFADE_MS;
    $first = $slides[0] ?? [];

    // The text a visitor reads is Alpine's job once the script boots, but it has to be in the
    // HTML before that: the h1, the label on the call to action and the tagline all render with
    // slide one's copy so the page is complete — and searchable — with JavaScript switched off.
    $firstHeadline = ($first['headline'] ?? '') !== '' ? $first['headline'] : HeroSlides::fallbackHeadline();
    $firstTagline = $first['tagline'] ?? '';
    $firstLabel = ($first['button_label'] ?? '') !== '' ? $first['button_label'] : $button['label'];
    $firstUrl = ($first['button_url'] ?? '') !== '' ? $first['button_url'] : $button['url'];
    $hasTagline = collect($slides)->contains(fn (array $slide): bool => filled($slide['tagline']));
?>


<section
    class="hb-hero"
    x-data="heroCinematic"
    data-hero-autoplay="<?php echo e($autoplay ? '1' : '0'); ?>"
    @keydown.left.prevent="previous()"
    @keydown.right.prevent="advance()"
    @mouseenter="hovered = true"
    @mouseleave="hovered = false"
    @focusin="focused = true"
    @focusout="focused = false"
    style="--hero-interval: <?php echo e($interval); ?>ms; --hero-crossfade: <?php echo e($crossfade); ?>ms"
    aria-roledescription="carousel"
    aria-label="<?php echo e(__('site.home.hero_carousel_label')); ?>"
    tabindex="0"
>
    <style>
        /*
         * Scoped to .hb-hero, and deliberately its own values: this is the one surface in the app
         * that paints over a photograph, so it is the one exception DESIGN.md grants (see
         * "Photographic hero surface"). Nothing here is global. The copy inside stays fixed light
         * on the scrim in both themes; the space around the card still follows light/dark.
         */
        .hb-hero {
            --hero-radius: 28px;
            --hero-ease: cubic-bezier(.22, 1, .36, 1);
            --hero-on: #fafafa;
            --hero-on-muted: rgba(250, 250, 250, .74);
            --hero-line: rgba(250, 250, 250, .18);
            --hero-pad: clamp(1.25rem, 4vw, 3rem);
            --hero-word-size: clamp(4rem, 16.5vw, 18rem);

            position: relative;
            width: 100%;
        }

        /* Approximates Geist's metrics with a font that is always present, so the display word
           does not resize the card when the webfont swaps in. */
        @font-face {
            font-family: "Geist Hero Fallback";
            font-weight: 800;
            src: local("Arial");
            size-adjust: 94%;
            ascent-override: 92%;
            descent-override: 24%;
        }

        .hb-hero-card {
            position: relative;
            display: flex;
            flex-direction: column;
            min-height: 100dvh;
            overflow: hidden;
            border-radius: 0;
            background-color: #0a0a0f;
            isolation: isolate;
        }

        .hb-hero-layers,
        .hb-hero-scrim {
            position: absolute;
            inset: 0;
        }

        .hb-hero-layers {
            z-index: 0;
        }

        /* One scrim for the whole card rather than one per slide, so its alpha never doubles up
           while two slides are mid-crossfade — and so the copy's contrast ratio is a constant
           instead of a function of whichever photograph is passing underneath. The second layer
           is a left-hand wash: the copy column keeps a floor even against a snowfield. */
        .hb-hero-scrim {
            z-index: 1;
            pointer-events: none;
            background:
                linear-gradient(to top, rgba(10, 10, 15, .9) 0%, rgba(10, 10, 15, .6) 32%, rgba(10, 10, 15, .14) 64%, transparent 82%),
                linear-gradient(to bottom, rgba(10, 10, 15, .55) 0%, transparent 22%),
                linear-gradient(to right, rgba(10, 10, 15, .55) 0%, rgba(10, 10, 15, .18) 42%, transparent 68%),
                radial-gradient(125% 95% at 50% 0%, transparent 52%, rgba(10, 10, 15, .34) 100%);
        }

        .hb-hero-slide {
            position: absolute;
            inset: 0;
            display: grid;
            /* One row and one column, both `1fr`: that makes the cell the height of the card, so a
               layer asking for `height: 100%` gets the card rather than the photograph's own
               aspect ratio. Without it the photo sizes the row and spills past the bottom. */
            grid-template: 1fr / 1fr;
            opacity: 0;
            z-index: 0;
            pointer-events: none;
            /* Leaving, not entering: a slide that stops being active keeps `opacity: 1` for the
               whole crossfade and then drops in no time at all. It sits underneath the incoming
               slide, so the new photograph fades in over a fully painted old one. Fading both at
               once (1→0 under 0→1) let the card's dark tint through at the halfway point, which
               read as a flicker on every change. */
            transition: opacity 0s linear var(--hero-crossfade);
            background-color: var(--hero-tint, #0a0a0f);
        }

        .hb-hero-slide.is-active {
            opacity: 1;
            z-index: 1;
            transition: opacity var(--hero-crossfade) linear;
        }

        /* Every layer takes the same grid cell, which is what locks the cutout onto its own
           photograph at any width and any zoom: there is no per-layer geometry to agree about. */
        .hb-hero-slide > * {
            grid-area: 1 / 1;
        }

        .hb-hero-photo,
        .hb-hero-subject {
            /* Pinned rather than stretched: a percentage height on a grid item falls back to the
               image's own aspect ratio, which lets a tall photograph spill past the card and puts
               the cutout out of register with the picture behind it. Both layers take the same
               box instead, so they can only ever crop identically. */
            position: absolute;
            inset: 0;
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
        }

        .hb-hero-photo {
            z-index: 0;
        }

        .hb-hero-subject {
            z-index: 2;
        }

        .hb-hero-word {
            z-index: 1;
            /* Behind the subject, on the right: the copy owns the left third, so a word centred
               across the whole card would be read through the headline instead of behind the
               photograph's subject. */
            place-self: center end;
            padding-right: clamp(0rem, 5vw, 5rem);
            max-width: 100%;
            overflow: hidden;
            font-family: "Geist", "Geist Hero Fallback", ui-sans-serif, system-ui, sans-serif;
            font-weight: 800;
            font-size: var(--hero-word-size);
            line-height: .82;
            letter-spacing: -.045em;
            text-transform: uppercase;
            white-space: nowrap;
            text-align: center;
            user-select: none;
            color: transparent;
            background-image: linear-gradient(158deg, rgba(255, 255, 255, .46) 0%, rgba(255, 255, 255, .18) 46%, rgba(220, 38, 38, .3) 100%);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        @supports not (background-clip: text) {
            .hb-hero-word {
                color: rgba(250, 250, 250, .18);
                -webkit-text-fill-color: currentColor;
                background-image: none;
            }
        }

        /* --- chrome row ----------------------------------------------------- */

        .hb-hero-chrome {
            position: relative;
            z-index: 2;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            padding: calc(var(--hero-pad) + 4.5rem) var(--hero-pad) 0;
        }

        .hb-hero-brand {
            display: inline-flex;
            align-items: center;
            gap: .55rem;
            font-family: var(--font-headline);
            font-size: var(--text-ui-md);
            font-weight: 700;
            letter-spacing: -.01em;
            color: var(--hero-on);
        }

        .hb-hero-brand::before {
            content: "";
            width: .45rem;
            height: .45rem;
            border-radius: 9999px;
            background: #dc2626;
            box-shadow: 0 0 0 4px rgba(220, 38, 38, .22);
        }

        .hb-hero-meta {
            display: flex;
            align-items: center;
            gap: .5rem;
        }

        .hb-hero-counter {
            display: inline-flex;
            align-items: baseline;
            gap: .1rem;
            padding: .35rem .7rem;
            border: 1px solid var(--hero-line);
            border-radius: 9999px;
            background: rgba(10, 10, 15, .55);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            font-family: "JetBrains Mono", ui-monospace, monospace;
            font-size: 11px;
            letter-spacing: .08em;
            font-variant-numeric: tabular-nums;
            color: var(--hero-on);
        }

        .hb-hero-counter span[aria-hidden] {
            color: var(--hero-on-muted);
        }

        .hb-hero-meta-link {
            display: inline-flex;
            align-items: center;
            gap: .35rem;
            padding: .4rem .8rem;
            border-radius: 9999px;
            background: rgba(10, 10, 15, .55);
            border: 1px solid var(--hero-line);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            font-size: var(--text-ui-xs);
            font-weight: 600;
            color: var(--hero-on);
            transition: background-color 180ms var(--hero-ease);
        }

        .hb-hero-meta-link:hover {
            background: rgba(10, 10, 15, .75);
            border-color: rgba(250, 250, 250, .34);
        }

        /* --- body ----------------------------------------------------------- */

        .hb-hero-body {
            position: relative;
            z-index: 2;
            display: flex;
            flex-direction: column;
            gap: clamp(1.5rem, 3vw, 2.5rem);
            margin-top: auto;
            padding: var(--hero-pad);
        }

        .hb-hero-copy {
            max-width: 34rem;
        }

        .hb-hero-headline {
            font-family: var(--font-headline);
            font-size: clamp(1.9rem, 3.4vw, 2.9rem);
            line-height: 1.06;
            font-weight: 700;
            letter-spacing: -.025em;
            text-wrap: balance;
            color: var(--hero-on);
        }

        .hb-hero-tagline {
            margin-top: .8rem;
            max-width: 30rem;
            font-size: var(--text-ui-md);
            line-height: 1.6;
            color: var(--hero-on-muted);
            text-wrap: pretty;
        }

        /* Both hero variants name the three audiences above the fold. */
        /* The service description sits between the headline and the audience line. It is the
           same static copy the other layouts carry; only the slide's headline, tagline and
           button change as the carousel moves. */
        .hb-hero-sub {
            margin-top: .9rem;
            max-width: 32rem;
            font-size: 15px;
            line-height: 22px;
            color: var(--hero-on-muted);
            text-wrap: pretty;
        }

        .hb-hero-audience {
            margin-top: .55rem;
            max-width: 34rem;
            font-size: 13px;
            line-height: 19px;
            color: var(--hero-on-muted);
            opacity: .78;
            text-wrap: pretty;
        }

        .hb-hero-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: .75rem;
            margin-top: 1.5rem;
        }

        .hb-hero-cta {
            display: inline-flex;
            align-items: center;
            gap: .75rem;
            padding: .5rem .5rem .5rem 1.25rem;
            border-radius: 9999px;
            background-color: #ffffff;
            color: #0a0a0f;
            font-size: var(--text-ui-md);
            font-weight: 600;
            box-shadow: 0 18px 34px -18px rgba(10, 10, 15, .75);
            transition: transform 180ms var(--hero-ease), box-shadow 180ms var(--hero-ease);
        }

        .hb-hero-cta:hover {
            transform: translateY(-1px);
            box-shadow: 0 22px 40px -18px rgba(10, 10, 15, .85);
        }

        .hb-hero-cta:active {
            transform: scale(.98);
        }

        .hb-hero-cta-arrow {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 2.25rem;
            height: 2.25rem;
            border-radius: 9999px;
            background-color: #dc2626;
            color: #ffffff;
            transition: transform 180ms var(--hero-ease);
        }

        .hb-hero-cta:hover .hb-hero-cta-arrow {
            transform: translateX(2px);
        }

        .hb-hero-secondary {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            padding: .75rem 1.125rem;
            border: 1px solid var(--hero-line);
            border-radius: 9999px;
            background-color: rgba(250, 250, 250, .08);
            color: var(--hero-on);
            font-size: var(--text-ui-md);
            font-weight: 500;
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            transition: background-color 180ms var(--hero-ease);
        }

        .hb-hero-secondary:hover {
            background-color: rgba(250, 250, 250, .16);
        }

        .hb-hero-foot {
            display: flex;
            flex-wrap: wrap;
            align-items: flex-end;
            gap: 1.5rem;
        }

        .hb-hero-stats {
            display: flex;
            flex-wrap: wrap;
            gap: clamp(1.25rem, 3vw, 2.75rem);
        }

        .hb-hero-stat-value {
            font-family: var(--font-headline);
            font-size: var(--text-ui-2xl);
            line-height: var(--text-ui-2xl--line-height);
            font-weight: 700;
            font-variant-numeric: tabular-nums;
            color: var(--hero-on);
        }

        .hb-hero-stat-label {
            margin-top: .15rem;
            max-width: 12rem;
            font-size: var(--text-ui-xs);
            line-height: var(--text-ui-xs--line-height);
            font-weight: 500;
            letter-spacing: .08em;
            text-transform: uppercase;
            color: var(--hero-on-muted);
        }

        .hb-hero-side {
            display: flex;
            align-items: center;
            gap: .75rem;
            margin-left: auto;
        }

        .hb-hero-nav {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 2.5rem;
            height: 2.5rem;
            border: 1px solid var(--hero-line);
            border-radius: 9999px;
            background-color: rgba(250, 250, 250, .06);
            color: var(--hero-on);
            transition: background-color 180ms var(--hero-ease), transform 180ms var(--hero-ease);
        }

        .hb-hero-nav:hover {
            background-color: rgba(250, 250, 250, .16);
        }

        .hb-hero-nav:active {
            transform: scale(.96);
        }

        .hb-hero-preview {
            position: relative;
            display: flex;
            align-items: center;
            gap: .75rem;
            padding: .5rem .875rem .5rem .5rem;
            border: 1px solid var(--hero-line);
            border-radius: 14px;
            background-color: rgba(10, 10, 15, .55);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            color: var(--hero-on);
            font-size: var(--text-ui-xs);
            line-height: var(--text-ui-xs--line-height);
            font-weight: 500;
            font-variant-numeric: tabular-nums;
            text-align: left;
            transition: background-color 180ms var(--hero-ease), border-color 180ms var(--hero-ease);
        }

        .hb-hero-preview:hover {
            border-color: rgba(250, 250, 250, .3);
            background-color: rgba(10, 10, 15, .72);
        }

        .hb-hero-preview img {
            width: 2.75rem;
            height: 2rem;
            border-radius: 8px;
            object-fit: cover;
        }

        /* The autoplay tick. It is a CSS animation rather than a timer on purpose: when the fill
           finishes, the slide changes, so the bar and the interval cannot drift apart — and
           pausing it with animation-play-state pauses the carousel with the same one flag. It
           sits on the card, not inside the preview, because a hidden element runs no animation
           and the phones would then never advance. */
        .hb-hero-progress {
            position: absolute;
            inset: auto 0 0 0;
            z-index: 3;
            height: 2px;
            transform-origin: left;
            transform: scaleX(0);
            background-color: #dc2626;
            pointer-events: none;
        }

        .hb-hero-progress.is-running {
            animation: hb-hero-fill var(--hero-interval) linear forwards;
        }

        .hb-hero-progress.is-paused {
            animation-play-state: paused;
        }

        @keyframes hb-hero-fill {
            from {
                transform: scaleX(0);
            }

            to {
                transform: scaleX(1);
            }
        }

        .hb-hero-copy.is-entering {
            animation: hb-hero-copy var(--hero-crossfade) var(--hero-ease) both;
        }

        @keyframes hb-hero-copy {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: none;
            }
        }

        .hb-hero-dots {
            display: none;
            align-items: center;
            gap: .5rem;
        }

        .hb-hero-dot {
            width: .5rem;
            height: .5rem;
            border-radius: 9999px;
            background-color: rgba(250, 250, 250, .3);
            transition: background-color 180ms var(--hero-ease), width 180ms var(--hero-ease);
        }

        .hb-hero-dot.is-on {
            width: 1.5rem;
            background-color: #dc2626;
        }

        /* The preview card is a desktop object; a phone gets dots and the two arrows. */
        @media (max-width: 767px) {
            .hb-hero-preview {
                display: none;
            }

            .hb-hero-dots {
                display: flex;
            }

            .hb-hero-chrome {
                padding-bottom: 0;
            }

            .hb-hero-meta-link {
                display: none;
            }
        }

        .hb-hero:focus-visible,
        .hb-hero-cta:focus-visible,
        .hb-hero-secondary:focus-visible,
        .hb-hero-nav:focus-visible,
        .hb-hero-preview:focus-visible,
        .hb-hero-dot:focus-visible,
        .hb-hero-meta-link:focus-visible {
            outline: 2px solid #f87171;
            outline-offset: 2px;
        }

        @media (prefers-reduced-motion: reduce) {
            /* Both states: `.hb-hero-slide.is-active` outranks the bare selector, so naming only
               the leaving state would leave the entering fade running under reduced motion. */
            .hb-hero-slide,
            .hb-hero-slide.is-active {
                transition: none;
            }

            /* No fill, so no tick, so the carousel simply holds still. Reduced motion stops the
               autoplay rather than slowing it down. */
            .hb-hero-progress.is-running {
                animation: none;
            }

            .hb-hero-copy.is-entering {
                animation: none;
            }

            .hb-hero-cta,
            .hb-hero-cta-arrow,
            .hb-hero-secondary,
            .hb-hero-nav,
            .hb-hero-dot,
            .hb-hero-meta-link {
                transition: none;
            }
        }
    </style>

    <div
        class="hb-hero-card"
        @pointerdown="touchFrom = $event.clientX"
        @pointerup="swipe($event)"
    >
        <div class="hb-hero-layers">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $slides; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $slide): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <?php
                    // Slide one is the largest paint, so it is the only one fetched with the HTML.
                    // The rest wait for the page to go idle: six photographs on the first screen
                    // would be the hero competing with itself, and autoplay has seconds to spare.
                    $eager = $index === 0;
                ?>
                <div
                    data-hero-slide
                    
                    class="<?php echo \Illuminate\Support\Arr::toCssClasses(['hb-hero-slide', 'is-active' => $index === 0]); ?>"
                    role="group"
                    aria-roledescription="slide"
                    aria-label="<?php echo e(__('site.home.hero_slide_of', ['current' => $index + 1, 'total' => $count])); ?>"
                    aria-hidden="<?php echo e($index === 0 ? 'false' : 'true'); ?>"
                    data-label="<?php echo e(__('site.home.hero_slide_of', ['current' => $index + 1, 'total' => $count])); ?>"
                    data-headline="<?php echo e(($slide['headline'] ?? '') !== '' ? $slide['headline'] : \App\Support\HeroSlides::fallbackHeadline()); ?>"
                    data-tagline="<?php echo e($slide['tagline']); ?>"
                    data-button-label="<?php echo e(($slide['button_label'] ?? '') !== '' ? $slide['button_label'] : $button['label']); ?>"
                    data-button-url="<?php echo e(($slide['button_url'] ?? '') !== '' ? $slide['button_url'] : $button['url']); ?>"
                    data-thumb="<?php echo e($slide['thumb_src']); ?>"
                    <?php if(! empty($slide['dominant'])): ?>
                        style="--hero-tint: <?php echo e($slide['dominant']); ?>"
                    <?php endif; ?>
                >
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(filled($slide['word'])): ?>
                        <span class="hb-hero-word" aria-hidden="true"><?php echo e($slide['word']); ?></span>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <img
                        <?php if($eager): ?>
                            src="<?php echo e($slide['background_src']); ?>"
                            srcset="<?php echo e($slide['background_srcset']); ?>"
                            fetchpriority="high"
                            loading="eager"
                        <?php else: ?>
                            data-hero-src="<?php echo e($slide['background_src']); ?>"
                            data-hero-srcset="<?php echo e($slide['background_srcset']); ?>"
                            loading="lazy"
                            aria-hidden="true"
                        <?php endif; ?>
                        sizes="<?php echo e($sizes); ?>"
                        width="<?php echo e($slide['width']); ?>"
                        height="<?php echo e($slide['height']); ?>"
                        alt="<?php echo e($slide['alt']); ?>"
                        class="hb-hero-photo"
                        decoding="async"
                    />

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(filled($slide['cutout_src'])): ?>
                        <img
                            <?php if($eager): ?>
                                src="<?php echo e($slide['cutout_src']); ?>"
                                srcset="<?php echo e($slide['cutout_srcset']); ?>"
                                fetchpriority="high"
                            <?php else: ?>
                                data-hero-src="<?php echo e($slide['cutout_src']); ?>"
                                data-hero-srcset="<?php echo e($slide['cutout_srcset']); ?>"
                                loading="lazy"
                            <?php endif; ?>
                            sizes="<?php echo e($sizes); ?>"
                            width="<?php echo e($slide['width']); ?>"
                            height="<?php echo e($slide['height']); ?>"
                            alt=""
                            aria-hidden="true"
                            class="hb-hero-subject"
                            decoding="async"
                        />
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        </div>

        <div class="hb-hero-scrim" aria-hidden="true"></div>

        
        <div class="hb-hero-chrome">
            <div class="hb-hero-meta ml-auto">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($count > 1): ?>
                    <span class="hb-hero-counter">
                        <span x-text="padded(index + 1)">01</span><span aria-hidden="true">/</span><span><?php echo e(str_pad((string) $count, 2, '0', STR_PAD_LEFT)); ?></span>
                    </span>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <a href="<?php echo e(route('gallery')); ?>" wire:navigate class="hb-hero-meta-link">
                    <span><?php echo e(__('site.home.gallery_view_full')); ?></span>
                    <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 17L17 7M17 7H8m9 0v9" />
                    </svg>
                </a>
            </div>
        </div>

        <div class="hb-hero-body">
            <div class="hb-hero-copy" x-ref="copy">
                <h1 id="hero-heading" class="hb-hero-headline" x-text="current.headline"><?php echo e($firstHeadline); ?></h1>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($hasTagline): ?>
                    <p class="hb-hero-tagline" x-text="current.tagline" :hidden="! current.tagline"><?php echo e($firstTagline); ?></p>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <p class="hb-hero-sub"><?php echo e(__('site.home.hero_subheadline')); ?></p>

                <p class="hb-hero-audience"><?php echo e(__('site.home.hero_audience_line')); ?></p>

                <div class="hb-hero-actions">
                    <a href="<?php echo e($firstUrl); ?>" class="hb-hero-cta" :href="current.buttonUrl" wire:navigate>
                        <span x-text="current.buttonLabel"><?php echo e($firstLabel); ?></span>
                        <span class="hb-hero-cta-arrow" aria-hidden="true">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                            </svg>
                        </span>
                    </a>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(filled($whatsapp)): ?>
                        <a href="<?php echo e($whatsapp); ?>" class="hb-hero-secondary" target="_blank" rel="noopener noreferrer">
                            <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5.1-1.3A10 10 0 1 0 12 2Zm5.3 14.2c-.2.6-1.2 1.2-1.7 1.2-.5.1-1 .1-1.7-.1a12 12 0 0 1-5.7-4.6c-.5-.7-.9-1.6-.9-2.4 0-.8.4-1.5.8-1.9.2-.2.4-.3.6-.3h.5c.2 0 .4 0 .5.4l.7 1.7c.1.2 0 .4-.1.5l-.4.5c-.1.2-.2.3 0 .5a8 8 0 0 0 3.6 3.1c.2.1.3 0 .5-.1l.5-.6c.2-.2.3-.2.5-.1l1.6.8c.2.1.3.2.3.4 0 .2 0 .5-.1.7Z" />
                            </svg>
                            <span><?php echo e(__('site.home.hero_whatsapp_cta')); ?></span>
                        </a>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>

            <div class="hb-hero-foot">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($stats !== []): ?>
                    <ul class="hb-hero-stats" data-hero-stats>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $stats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <li>
                                <p class="hb-hero-stat-value">
                                    <span
                                        data-hero-count
                                        <?php if(! is_null($stat['count_to'])): ?>
                                            data-count-to="<?php echo e($stat['count_to']); ?>"
                                            data-decimals="<?php echo e($stat['decimals']); ?>"
                                            data-grouped="<?php echo e($stat['grouped'] ? '1' : '0'); ?>"
                                        <?php endif; ?>
                                    ><?php echo e($stat['value']); ?></span><span><?php echo e($stat['suffix']); ?></span>
                                </p>
                                <p class="hb-hero-stat-label"><?php echo e($stat['label']); ?></p>
                            </li>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </ul>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($count > 1): ?>
                    <div class="hb-hero-side">
                        <button type="button" class="hb-hero-nav" @click="previous()" aria-label="<?php echo e(__('site.home.hero_previous_slide')); ?>">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                            </svg>
                        </button>

                        <div class="hb-hero-dots">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $slides; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $slide): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <button
                                    type="button"
                                    class="hb-hero-dot"
                                    @click="go(<?php echo e($index); ?>)"
                                    :class="{ 'is-on': index === <?php echo e($index); ?> }"
                                    :aria-current="(index === <?php echo e($index); ?>) ? 'true' : 'false'"
                                    aria-label="<?php echo e(__('site.home.hero_goto_slide', ['number' => $index + 1])); ?>"
                                ></button>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </div>

                        <button type="button" class="hb-hero-nav" @click="advance()" aria-label="<?php echo e(__('site.home.hero_next_slide')); ?>">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </button>

                        <button type="button" class="hb-hero-preview" @click="advance()" aria-label="<?php echo e(__('site.home.hero_next_slide')); ?>">
                            <img :src="next.thumb" alt="" aria-hidden="true" width="800" height="450" loading="lazy" decoding="async" />
                            <span>
                                <span class="block" style="opacity: .7"><?php echo e(__('site.home.hero_next_up')); ?></span>
                                <span aria-hidden="true">
                                    <span x-text="padded(index + 1)">01</span>/<span><?php echo e(str_pad((string) $count, 2, '0', STR_PAD_LEFT)); ?></span>
                                </span>
                            </span>
                        </button>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($count > 1): ?>
            <span
                class="hb-hero-progress"
                x-ref="bar"
                data-hero-progress
                :class="{ 'is-paused': paused }"
                @animationend.self="tick()"
            ></span>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>

    <p class="sr-only" aria-live="polite" x-text="live"></p>
</section>
<?php /**PATH C:\laragon\www\Highblossom\resources\views/components/hero/cinematic.blade.php ENDPATH**/ ?>