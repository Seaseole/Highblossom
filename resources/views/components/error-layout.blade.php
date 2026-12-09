@props(['title' => 'Error'])

@php
    /*
     * An error page is exactly where a request has already gone wrong once, so nothing here
     * may throw. Composer variables can be missing entirely (not just empty) when the failure
     * happened before they were shared, so every read goes through ?? and a guarded lookup, and
     * the page falls back to a branded shell if the database never answered.
     */
    $setting = function (string $key) use ($settings) {
        try {
            return is_object($settings ?? null) && method_exists($settings, 'get') ? $settings->get($key) : null;
        } catch (\Throwable $e) {
            return null;
        }
    };

    $company = ($companyName ?? null) ?: ($setting('company_name') ?: 'Highblossom');
    $logo = ($businessLogo ?? null) ?: ($setting('business_logo') ?: '');
    $wordmark = ($logoText ?? null) ?: ($setting('logo_text') ?: 'Highblossom');
    $email = ($primaryEmail ?? null) ?: ($setting('primary_email') ?: '');
    $phone = ($primaryPhone ?? null) ?: ($setting('primary_phone') ?: '');

    $logoUrl = '';
    if ($logo) {
        try {
            $logoUrl = function_exists('media_url') ? (string) media_url($logo) : '';
        } catch (\Throwable $e) {
            $logoUrl = '';
        }
    }

    $routeExists = function (string $name): bool {
        try {
            return \Illuminate\Support\Facades\Route::has($name);
        } catch (\Throwable $e) {
            return false;
        }
    };

    $hasAssets = file_exists(public_path('hot')) || file_exists(public_path('build/manifest.json'));
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="robots" content="noindex" />
    <meta name="theme-color" content="#f7f5f3" media="(prefers-color-scheme: light)" />
    <meta name="theme-color" content="#0a0a0f" media="(prefers-color-scheme: dark)" />
    <title>{{ $title }} - {{ $company }}</title>
    @includeIf('partials.favicons')
    @includeIf('partials.theme-script')

    <!-- Fonts. Cabinet Grotesk is a Fontshare family, not a Google one: asking Google Fonts
         for both in one request fails the whole request, so Geist would never load either. -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link rel="preconnect" href="https://api.fontshare.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Geist:wght@400..700&display=swap" rel="stylesheet" />
    <link href="https://api.fontshare.com/v2/css?f[]=cabinet-grotesk@500,700&display=swap" rel="stylesheet" />

    @if ($hasAssets)
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif

    <style>
        html {
            background-color: var(--color-site, #f7f5f3);
        }

        /* The field fades toward the edges so it never meets the viewport as a hard line. */
        .error-field {
            -webkit-mask-image: radial-gradient(ellipse 92% 82% at 50% 46%, #000 38%, transparent 100%);
            mask-image: radial-gradient(ellipse 92% 82% at 50% 46%, #000 38%, transparent 100%);
        }

        @keyframes error-entrance {
            from {
                opacity: 0;
                transform: translateY(14px) scale(0.97);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .animate-error-entrance {
            animation: error-entrance 450ms cubic-bezier(0.23, 1, 0.32, 1) both;
        }

        /* The block hovers; the ghost echo drifts on the opposite beat. */
        @keyframes error-float {
            from { transform: translateY(0); }
            to { transform: translateY(-4px); }
        }

        .error-float {
            animation: error-float 3.8s ease-in-out infinite alternate;
        }

        .error-float-echo {
            animation-duration: 5.2s;
            animation-direction: alternate-reverse;
        }

        @media (prefers-reduced-motion: reduce) {
            .animate-error-entrance {
                animation-duration: 0.01ms;
            }

            .error-float {
                animation: none;
            }
        }

        /* Theme switcher: icons swap off a data attribute so the page needs no Alpine. */
        [data-error-theme] [data-theme-icon] {
            display: none;
        }
        [data-error-theme][data-mode="light"] [data-theme-icon="light"],
        [data-error-theme][data-mode="dark"] [data-theme-icon="dark"],
        [data-error-theme][data-mode="system"] [data-theme-icon="system"] {
            display: block;
        }
    </style>
</head>
<body class="flex min-h-screen min-h-dvh flex-col font-body text-site-text antialiased selection:bg-site-accent selection:text-white">
    <!-- Ground: isometric micro-dot field flying toward the viewer, one soft accent wash. The wash
         is smaller and softer-blurred on phones: a 38rem circle blurred at 140px costs more fill
         rate than the whole dot field, for a glow no larger than the hero it sits behind. -->
    <div class="pointer-events-none fixed inset-0 -z-10 overflow-hidden" aria-hidden="true">
        <x-errors.isometric-field />
        <div class="absolute left-1/2 top-[38%] h-[26rem] w-[26rem] -translate-x-1/2 -translate-y-1/2 rounded-full bg-site-accent/[0.06] blur-[90px] md:h-[38rem] md:w-[38rem] md:blur-[140px]"></div>
    </div>

    <!-- Header -->
    <header class="flex items-center justify-between gap-4 px-6 py-5 md:px-10 md:py-8">
        <a href="/" class="group inline-flex items-center gap-3" aria-label="{{ $wordmark }} home">
            @if ($logoUrl)
                <img
                    src="{{ $logoUrl }}"
                    alt="{{ $wordmark }}"
                    class="h-10 w-auto rounded-lg object-contain transition-transform duration-200 group-hover:scale-105"
                />
            @else
                <span class="font-headline text-2xl font-bold text-site-text transition-transform duration-200 group-hover:scale-105">
                    {{ $wordmark }}
                </span>
            @endif
        </a>

        <button
            type="button"
            data-error-theme
            data-mode="system"
            aria-label="Colour theme: system. Change theme"
            class="flex min-h-[44px] min-w-[44px] items-center justify-center rounded-full border border-site-line-strong bg-site-fill p-2.5 text-site-muted transition-colors hover:border-site-accent/40 hover:text-site-text focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-site-accent"
        >
            <svg data-theme-icon="light" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2m0 14v2M5.22 5.22l1.42 1.42m10.72 10.72l1.42 1.42M3 12h2m14 0h2M5.22 18.78l1.42-1.42M17.36 6.64l1.42-1.42M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
            </svg>
            <svg data-theme-icon="dark" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z" />
            </svg>
            <svg data-theme-icon="system" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
            </svg>
        </button>
    </header>

    <!-- Content -->
    <main id="main" class="flex flex-1 items-center justify-center px-6 pb-8 pt-0">{{ $slot }}</main>

    <!-- Footer -->
    <footer class="px-6 pb-6 md:px-10">
        {{-- Laid out with flex and a column gap rather than inline middots, so a separator can
            never be orphaned onto the end of a wrapped line, as the phone width used to produce. --}}
        <p class="flex flex-wrap items-center justify-center gap-x-2 gap-y-1 text-center text-sm text-site-faint">
            <span>&copy; {{ date('Y') }} {{ $company }}</span>
            @if ($phone)
                <a href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}" class="underline-offset-4 transition-colors hover:text-site-text hover:underline">{{ $phone }}</a>
            @endif
            @if ($email)
                <a href="mailto:{{ $email }}" class="underline-offset-4 transition-colors hover:text-site-text hover:underline">{{ $email }}</a>
            @endif
        </p>
    </footer>

    <script>
        (function () {
            var button = document.querySelector('[data-error-theme]');
            var order = ['system', 'light', 'dark'];

            if (!button) {
                return;
            }

            if (!window.highblossomTheme) {
                button.hidden = true;
                return;
            }

            function paint() {
                var mode = window.highblossomTheme.get();
                button.dataset.mode = mode;
                button.setAttribute('aria-label', 'Colour theme: ' + mode + '. Change theme');
            }

            button.addEventListener('click', function () {
                var next = order[(order.indexOf(window.highblossomTheme.get()) + 1) % order.length];
                window.highblossomTheme.set(next);
                paint();
            });

            var query = window.matchMedia('(prefers-color-scheme: dark)');
            if (query.addEventListener) {
                query.addEventListener('change', paint);
            } else if (query.addListener) {
                query.addListener(paint);
            }

            paint();
        })();
    </script>
</body>
</html>