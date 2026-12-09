@props([
    'heading' => null,
    'text' => null,
    'size' => 'md',
])

@php
    $heading = trim((string) $heading);
    $text = trim((string) $text);
@endphp

{{-- Reused after the services grid and after the process steps. Renders nothing
     when the admin has cleared both fields so the page never shows an empty band. --}}
@if ($heading !== '' || $text !== '')
    <section class="bg-site py-14 lg:py-20" aria-label="{{ $heading !== '' ? $heading : __('site.home.cta_band_quote') }}">
        <div class="mx-auto max-w-[1400px] px-6 lg:px-8">
            <div class="glass-card relative overflow-hidden rounded-2xl border border-site-line px-6 py-12 text-center shadow-sm sm:px-10 lg:rounded-3xl lg:px-16 lg:py-16">
                <!-- Subtle ambient glow -->
                <div class="pointer-events-none absolute -top-24 left-1/2 h-[340px] w-[520px] -translate-x-1/2 rounded-full bg-site-accent-soft/80 blur-[110px]" aria-hidden="true"></div>

                <div class="relative z-10 mx-auto flex max-w-3xl flex-col items-center">
                    @if ($heading !== '')
                        <h2 class="font-headline text-2xl font-semibold leading-[1.15] tracking-[-0.02em] text-site-text sm:text-3xl lg:text-4xl">
                            {{ $heading }}
                        </h2>
                    @endif

                    @if ($text !== '')
                        <p class="mt-4 max-w-2xl text-base leading-relaxed text-site-muted sm:text-lg">
                            {{ $text }}
                        </p>
                    @endif

                    <div class="mt-8 w-full flex justify-center">
                        <x-site.contact-buttons :size="$size" />
                    </div>
                </div>
            </div>
        </div>
    </section>
@endif
