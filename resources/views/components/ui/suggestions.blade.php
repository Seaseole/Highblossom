{{--
    AI suggestion kit — a Blade port of the React Suggestions component.

    Three variants, three moments in a conversation:
      cards  — the prompts an empty chat offers to start from; two columns once
               the container (not the screen) has room for them.
      chips  — outline pills shown under an answer: the follow-up questions.
      list   — quiet rows in a side panel: the next things to ask.

    Purely presentational: no fetching, no endpoint. A click dispatches a
    bubbling CustomEvent (default 'ai-suggestion:selected') from the button,
    wired by resources/js/ui-suggestions.js through data-ai-* attributes, so
    the event works without Alpine — including on the auth screens. Hosts
    listen with plain addEventListener, or with x-on:ai-suggestion:selected=
    "$wire.pick($event.detail.label)" inside a Livewire island; onSelect is
    sugar for exactly that listener.

    Items are a PHP array of strings or
    ['label' => ..., 'description' => ..., 'value' => ..., 'icon' => <x-ui.icon name>]
    — or a reactive Alpine array via bind, e.g. bind="followUps", so chips can
    appear under an answer without a re-render. With bind set, the PHP items
    render as a no-JS fallback that Alpine hides once the bound array is live
    (seed it with @js($items) so the swap is seamless; x-show failing open is
    the correct behaviour when Alpine never boots).

    Motion lives in app.css ("AI suggestions — x-ui.suggestions") mirroring the
    admin.css title-suggestion arc: a staggered entrance via --ai-sug-i, hover
    lift, everything collapsed under prefers-reduced-motion.

    Usage:
      <x-ui.suggestions variant="cards" :items="[...]" />
      <div x-data="{ followUps: @js($initial) }">
          <x-ui.suggestions variant="chips" bind="followUps" onSelect="ask($event.detail.label)" />
      </div>
      <x-ui.suggestions variant="list" title="Next things to ask" :items="['...', '...']" />
--}}
@props([
    'items' => [],
    'variant' => 'chips',
    'bind' => null,
    'run' => null,
    'event' => 'ai-suggestion:selected',
    'onSelect' => null,
    'label' => 'AI suggestions',
    'title' => null,
])

@php
    $variant = in_array($variant, ['cards', 'chips', 'list'], true) ? $variant : 'chips';

    // A row is a plain label string or the array shape documented above.
    $rows = array_values(array_filter(
        array_map(fn ($item) => is_string($item) ? ['label' => $item] : (array) $item, $items),
        fn ($row) => ($row['label'] ?? '') !== ''
    ));
@endphp

@if (count($rows) > 0 || $bind)
    <div {{ $attributes->class('ui-ai-sug w-full') }}@if ($onSelect) x-on:{{ $event }}="{{ $onSelect }}" @endif>
        @if ($title)
            <p class="mb-2 text-ui-xs font-medium uppercase tracking-[0.08em] text-ui-muted">{{ $title }}</p>
        @endif

        @php
            // Quote-safe :key — no interior double quotes, no arrow functions.
            // A duplicated label still gets a unique key via the index prefix.
            $xForKey = "index + ':' + (typeof item === 'object' ? (item.label ?? '') : item)";

            // Hosts with a fetch counter pass it here so a repeat batch that
            // returns the same labels remounts the rows and the CSS entrance
            // plays again, exactly like the old run-prefixed keys did.
            if ($run) {
                $xForKey = $run.' + \':\' + '.$xForKey;
            }
            $groupClass = match ($variant) {
                'cards' => 'ui-ai-sug-cards',
                'list' => 'w-full',
                default => 'ui-ai-sug-chips flex flex-wrap gap-2',
            };
        @endphp

        @if ($variant === 'list')
            <ul class="{{ $groupClass }}" role="group" aria-label="{{ $label }}" data-ai-suggestion-event="{{ $event }}">
                @foreach ($rows as $index => $row)
                    <x-ui.suggestions.item :item="$row" variant="list" :index="$index" :bind="$bind" />
                @endforeach
                @if ($bind)
                    <template x-for="(item, index) in {{ $bind }}" :key="{{ $xForKey }}">
                        <x-ui.suggestions.item variant="list" :reactive="true" />
                    </template>
                @endif
            </ul>
        @else
            <div class="{{ $groupClass }}" role="group" aria-label="{{ $label }}" data-ai-suggestion-event="{{ $event }}">
                @foreach ($rows as $index => $row)
                    <x-ui.suggestions.item :item="$row" :variant="$variant" :index="$index" :bind="$bind" />
                @endforeach
                @if ($bind)
                    <template x-for="(item, index) in {{ $bind }}" :key="{{ $xForKey }}">
                        <x-ui.suggestions.item :variant="$variant" :reactive="true" />
                    </template>
                @endif
            </div>
        @endif
    </div>
@endif
