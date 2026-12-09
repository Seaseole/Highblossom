@props([
    'tone' => 'quiet',
    'icon' => null,
    'href' => null,
])

@php
    /* One pill. `x-admin.row-actions` composes two of these into a table row,
       and a page whose actions are driven by Alpine — the sub-category list on
       the glass-type editor, for instance — renders the same pill directly
       instead of copying the classes and drifting from them. */
    $base = 'inline-flex items-center gap-1.5 rounded-full border px-3 py-1.5 text-xs font-medium transition-colors focus-visible:outline-2 focus-visible:outline-offset-2';

    $tones = [
        'quiet' => 'border-gray-200 text-gray-700 hover:bg-gray-50 hover:text-gray-900 focus-visible:outline-gray-900 dark:border-white/10 dark:text-gray-300 dark:hover:bg-white/5 dark:hover:text-white dark:focus-visible:outline-white',
        'danger' => 'border-red-200 text-red-600 hover:bg-red-50 hover:text-red-700 focus-visible:outline-red-600 dark:border-red-500/30 dark:text-red-400 dark:hover:bg-red-500/10 dark:hover:text-red-300',
    ];

    $classes = [$base, $tones[$tone] ?? $tones['quiet']];
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->class($classes) }}>
        @if ($icon)
            <x-ui.icon :name="$icon" size="xs" />
        @endif
        <span>{{ $slot }}</span>
    </a>
@else
    <button type="button" {{ $attributes->class($classes) }}>
        @if ($icon)
            <x-ui.icon :name="$icon" size="xs" />
        @endif
        <span>{{ $slot }}</span>
    </button>
@endif
