@props([
    'status' => 500,
    'title' => 'Server Error',
    'description' => 'Something went wrong on our end. Please try again later.',
    'actionText' => 'Go Home',
    'actionUrl' => '/',
])

@php
    $action = trim((string) $actionText) ?: 'Go Home';
    $homeUrl = url('/');
    $target = trim((string) $actionUrl) ?: '/';

    /* The primary action is "Go Home" on most status pages, so the home icon is the honest
       default; a retry action gets the refresh glyph instead. */
    $isHome = in_array(rtrim($target, '/'), ['', rtrim($homeUrl, '/')], true) || preg_match('/\bhome\b/i', $action) === 1;
    $isRetry = preg_match('/refresh|try again|retry|reload/i', $action) === 1;

    $primaryIcon = $isRetry ? 'refresh' : 'home';

    $contactExists = false;
    try {
        $contactExists = \Illuminate\Support\Facades\Route::has('contact');
    } catch (\Throwable $e) {
        $contactExists = false;
    }
@endphp

<x-error-layout :title="$title">
    <div class="animate-error-entrance mx-auto flex w-full max-w-2xl flex-col items-center text-center">
        {{-- The drafted status code: extruded isometric blocks, a floating hover, plumb lines, a ghost echo.
             The sketch is nearly square, so it is capped by width below the sm breakpoint rather than
             growing to the phone's full measure, which would push the buttons under the fold. The min()
             against svh is the same idea in the other axis: in landscape, or on a short phone, the
             drawing yields to the viewport height instead of filling the first screen by itself. --}}
        <x-errors.isometric-code
            :code="$status"
            class="w-full max-w-[min(17rem,42svh)] sm:max-w-[min(20rem,42svh)] md:max-w-[min(32rem,44svh)]"
        />

        <h1 class="font-headline mt-2 text-3xl font-bold tracking-tight text-site-text md:text-4xl">
            <span class="sr-only">Error {{ $status }}: </span>{{ $title }}
        </h1>

        <p class="mt-4 max-w-xl text-base leading-relaxed text-site-muted md:text-lg">
            {{ $description }}
        </p>

        <div class="mt-7 flex w-full flex-col items-center justify-center gap-3 sm:w-auto sm:flex-row">
            <a
                href="{{ $target }}"
                class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-site-accent px-8 py-3 font-semibold text-site-accent-ink shadow-site-raised transition-all duration-200 hover:-translate-y-0.5 hover:bg-site-accent-hover focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-site-accent active:scale-[0.97] sm:w-auto"
            >
                @if ($primaryIcon === 'refresh')
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h5M20 20v-5h-5M20 9A8 8 0 006.3 5.7L4 8m0 5a8 8 0 0013.7 3.3L20 16" />
                    </svg>
                @else
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                @endif
                {{ $action }}
            </a>

            @unless ($isHome)
                <a
                    href="{{ $homeUrl }}"
                    class="inline-flex w-full items-center justify-center gap-2 rounded-full border border-site-line-strong bg-site-fill px-8 py-3 font-semibold text-site-text transition-colors duration-200 hover:bg-site-fill-hover focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-site-accent sm:w-auto"
                >
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                    Go Home
                </a>
            @endunless
        </div>

        @if ($contactExists)
            <p class="mt-6 text-sm text-site-faint">
                Need a hand?
                <a href="{{ route('contact') }}" class="font-medium text-site-link underline-offset-4 transition-colors hover:text-site-link-hover hover:underline">
                    Contact the team
                </a>
            </p>
        @endif
    </div>
</x-error-layout>