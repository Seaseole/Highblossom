{{--
    One suggestion row, shared by the static @foreach and the reactive x-for
    path in x-ui.suggestions so the three variant looks exist exactly once.

    In reactive mode this markup lives inside <template x-for> and reads the
    loop variables `item` and `index`; every Alpine expression is written
    quote-safe (single quotes only, no arrow functions) so no attribute can be
    truncated by the browser's HTML parser — see the guard in
    SuggestionsComponentTest.

    The stagger index rides on --ai-sug-i; app.css turns it into the entrance
    delay. Icons: the AI sparkle is the ported React glyph (viewBox 20, three
    paths) and does not belong in x-ui.icon, whose contract is Heroicons at 24.
    A per-item icon override is a static-mode feature only: bind mode has no
    way of knowing which x-ui.icon name the next answer will carry, so bound
    rows always show the sparkle.
--}}
@props([
    'item' => [],
    'variant' => 'chips',
    'index' => 0,
    'reactive' => false,
    'bind' => null,
])

@php
    $label = (string) ($item['label'] ?? '');
    $value = (string) ($item['value'] ?? $label);
    $description = (string) ($item['description'] ?? '');
    $icon = (string) ($item['icon'] ?? '');

    // Developer-authored Alpine expressions, echoed raw on purpose: they are
    // constants in this file, never request data.
    $exprLabel = "typeof item === 'object' ? (item.label ?? '') : item";
    $exprDescription = "typeof item === 'object' ? (item.description ?? '') : ''";

    if ($reactive) {
        $attrs = 'type="button" data-ai-suggestion-button'
            .' :data-ai-label="'.$exprLabel.'"'
            .' :data-ai-value="typeof item === \'object\' ? (item.value ?? item.label ?? \'\') : item"'
            .' :data-ai-index="index"'
            ." :style=\"'--ai-sug-i:' + index\"";
        // The label span gains its text from Alpine; the static span carries it directly.
        $labelOpen = ' x-text="'.$exprLabel.'"';
        $labelBody = '';
        $descriptionHtml = '<span class="mt-1 block text-pretty text-ui-sm text-ui-muted"'
            ." x-show=\"typeof item === 'object' && item.description\""
            .' x-text="'.$exprDescription.'"></span>';
    } else {
        $attrs = 'type="button" data-ai-suggestion-button'
            .' data-ai-label="'.e($label).'"'
            .' data-ai-value="'.e($value).'"'
            .' data-ai-index="'.(int) $index.'"'
            .' style="--ai-sug-i: '.(int) $index.'"';
        $labelOpen = '';
        $labelBody = e($label);
        $descriptionHtml = $description !== ''
            ? '<span class="mt-1 block text-pretty text-ui-sm text-ui-muted">'.e($description).'</span>'
            : '';
    }

    // The no-JS fallback rows disappear once Alpine is driving the bound array.
    // (& is literal here on purpose: inside a quoted attribute the parser hands
    // Alpine back the plain && it expects.)
    $fallback = (! $reactive && $bind)
        ? ' x-show="!(' . e($bind) . ' && ' . e($bind) . '.length)"'
        : '';
@endphp

@if ($variant === 'list')
    <li class="ui-ai-sug-item"{!! $fallback !!}>
        <button {!! $attrs !!} class="ui-ai-sug-row flex w-full items-center gap-3 rounded-ui-md px-2 py-2.5 text-left text-ui-md text-ui-text">
            @if ($reactive || $icon === '')
                {{-- The AI mark: outlined 4-point star, small filled star and dot. --}}
                <svg class="ui-ai-sug-spark h-4 w-4 shrink-0" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                    <path d="M8.88033 4.82409C9.43217 8.42571 11.509 10.5025 15.1106 11.0544C11.509 11.6062 9.43217 13.683 8.88033 17.2846C8.32849 13.683 6.25168 11.6062 2.65007 11.0544C6.25168 10.5025 8.32849 8.42571 8.88033 4.82409Z" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round" />
                    <path d="M15.6334 2.03572C15.8658 3.40089 16.6645 4.19958 18.0297 4.43198C16.6645 4.66437 15.8658 5.46306 15.6334 6.82823C15.401 5.46306 14.6023 4.66437 13.2372 4.43198C14.6023 4.19958 15.401 3.40089 15.6334 2.03572Z" fill="currentColor" />
                    <circle cx="16.2434" cy="14.3655" r="0.915" fill="currentColor" />
                </svg>
            @else
                <x-ui.icon :name="$icon" size="xs" class="shrink-0" />
            @endif
            <span class="flex-1"{!! $labelOpen !!}>{!! $labelBody !!}</span>
            {{-- Resting list reads as prompts, not links: the arrow arrives on hover/focus only. --}}
            <x-ui.icon name="arrow-right" size="xs" aria-hidden="true" class="ui-ai-sug-arrow shrink-0 text-ui-muted" />
        </button>
    </li>
@elseif ($variant === 'cards')
    <button {!! $attrs !!} class="ui-ai-sug-card flex flex-col items-start justify-start rounded-ui-xl border border-ui-line bg-ui-surface p-4 text-left shadow-ui-card"{!! $fallback !!}>
        <span class="ui-ai-sug-tile grid size-8 place-items-center rounded-ui-sm">
            @if ($reactive || $icon === '')
                <svg class="ui-ai-sug-spark h-4 w-4 shrink-0" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                    <path d="M8.88033 4.82409C9.43217 8.42571 11.509 10.5025 15.1106 11.0544C11.509 11.6062 9.43217 13.683 8.88033 17.2846C8.32849 13.683 6.25168 11.6062 2.65007 11.0544C6.25168 10.5025 8.32849 8.42571 8.88033 4.82409Z" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round" />
                    <path d="M15.6334 2.03572C15.8658 3.40089 16.6645 4.19958 18.0297 4.43198C16.6645 4.66437 15.8658 5.46306 15.6334 6.82823C15.401 5.46306 14.6023 4.66437 13.2372 4.43198C14.6023 4.19958 15.401 3.40089 15.6334 2.03572Z" fill="currentColor" />
                    <circle cx="16.2434" cy="14.3655" r="0.915" fill="currentColor" />
                </svg>
            @else
                <x-ui.icon :name="$icon" size="xs" class="shrink-0" />
            @endif
        </span>
        <span class="mt-3 block text-ui-md font-medium text-ui-text"{!! $labelOpen !!}>{!! $labelBody !!}</span>
        {!! $descriptionHtml !!}
    </button>
@else
    <button {!! $attrs !!} class="ui-ai-sug-chip inline-flex h-8 items-center gap-1.5 rounded-ui-pill bg-transparent pl-2.5 pr-3 text-ui-sm leading-5 text-ui-text"{!! $fallback !!}>
        @if ($reactive || $icon === '')
            <svg class="ui-ai-sug-spark h-4 w-4 shrink-0" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                <path d="M8.88033 4.82409C9.43217 8.42571 11.509 10.5025 15.1106 11.0544C11.509 11.6062 9.43217 13.683 8.88033 17.2846C8.32849 13.683 6.25168 11.6062 2.65007 11.0544C6.25168 10.5025 8.32849 8.42571 8.88033 4.82409Z" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round" />
                <path d="M15.6334 2.03572C15.8658 3.40089 16.6645 4.19958 18.0297 4.43198C16.6645 4.66437 15.8658 5.46306 15.6334 6.82823C15.401 5.46306 14.6023 4.66437 13.2372 4.43198C14.6023 4.19958 15.401 3.40089 15.6334 2.03572Z" fill="currentColor" />
                <circle cx="16.2434" cy="14.3655" r="0.915" fill="currentColor" />
            </svg>
        @else
            <x-ui.icon :name="$icon" size="xs" class="shrink-0" />
        @endif
        <span{!! $labelOpen !!}>{!! $labelBody !!}</span>
    </button>
@endif
