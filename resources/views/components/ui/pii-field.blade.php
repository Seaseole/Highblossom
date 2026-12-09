{{--
    Masked personal-data chip: a type label plus a soft bar whose width is the
    value itself, so revealing never reflows the row. Click or Enter (native
    button behaviour) reveals for `seconds` with a shrinking time-left line;
    at 0 the chip stays revealed until dismissed. Hover-reveal is opt-in for
    table mode. Inside an <x-ui.pii-group> the chip also feeds the hidden
    count and the legend; standalone it still works on its own state.

    The mask is the CSS DEFAULT of .pii-text: the server-rendered span ships
    without any state class, so the very first paint is already covered and a
    page whose JavaScript never boots never shows the value either. Alpine
    only ever ADDS `is-revealed` to uncover it — the safe direction for a
    privacy control. The covered state paints the text transparent over a
    solid soft bar (not a blur), so no glyph shape leaks to a shoulder.

    All Alpine arguments land via @js, which hex-escapes every quote — the
    inline-attribute truncation incident (SuggestionsComponentTest) stays
    unreachable from here.
--}}
@props([
    'value' => null,
    'type' => 'text',
    'label' => null,
    'seconds' => 5,
    'hover' => false,
    'id' => null,
])

@php
    $typeLabels = [
        'name' => 'Name',
        'email' => 'Email',
        'phone' => 'Phone',
        'address' => 'Address',
        'card' => 'Card',
        'text' => 'Value',
    ];

    $typeLabel = $typeLabels[$type] ?? ucfirst($type);
    $chipId = $id ?? 'pii-'.\Illuminate\Support\Str::random(8);
    $srLabel = $label ?: $typeLabel.' value';
@endphp

@if (filled($value))
    <button
        type="button"
        id="{{ $chipId }}"
        x-data="piiField(@js($chipId), @js($type), @js($typeLabel), @js($srLabel), {{ (int) $seconds }}, {{ $hover ? 'true' : 'false' }})"
        x-on:click="toggle()"
        @if ($hover)
            x-on:mouseenter="hoverIn()"
            x-on:mouseleave="hoverOut()"
        @endif
        :aria-label="ariaLabel()"
        :aria-pressed="revealed"
        {{ $attributes->class('pii-chip') }}
    >
        <span class="pii-chip-type" aria-hidden="true">
            <span class="pii-dot pii-dot-{{ $type }}"></span>{{ $typeLabel }}
        </span>
        <span class="pii-bar">
            <span class="pii-text" :class="{ 'is-revealed': revealed }">{{ $value }}</span>
        </span>
        <span class="pii-timer" x-cloak x-show="revealed && timed" aria-hidden="true">
            <span class="pii-timer-fill" :style="'width: ' + progress() + '%'"></span>
        </span>
        <span class="pii-count" x-cloak x-show="revealed && timed" aria-hidden="true">
            <span x-text="secondsLeft">{{ $seconds }}</span>s
        </span>
    </button>
@else
    <span {{ $attributes->class('pii-empty') }}>—</span>
@endif
