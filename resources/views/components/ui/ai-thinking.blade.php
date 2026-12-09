{{--
    Rotating waiting chatter for the AI suggestion panels.

    While a provider call is in flight, a random line from the list appears
    here and is swapped every two seconds, so a slow suggestion run reads as
    work in progress rather than a dead bar. Lives in the panel's existing
    role="status" aria-live="polite" region, so assistive tech announces the
    changes and reduced-motion users still get them (text swap only, no
    animation to collapse).

    The rotation itself is the aiThinking Alpine data in resources/js/admin.js
    — admin surfaces only, which is where every suggestion panel lives. Lines
    arrive as a data-lines attribute joined with pipes: no JSON is echoed into
    a Blade attribute, same rule as the copy-suggestions config.

    Usage:
      <x-ui.ai-thinking :lines="['Weighing headline candidates…', 'Checking the selected tone…']" />
--}}
@props([
    'lines' => [],
])

@php
    // The rotation picks a new line every 2s and never repeats the previous
    // one; an empty list falls back to the generic defaults in aiThinking.
    $fallback = 'Working…|Thinking it over…|Almost there…';
    $joined = count($lines) > 0 ? implode('|', $lines) : $fallback;
@endphp

<span
    x-data="aiThinking"
    x-init="start()"
    x-text="line"
    {{ $attributes->class('ui-ai-sug-thinking') }}
    data-lines="{{ $joined }}"
></span>
