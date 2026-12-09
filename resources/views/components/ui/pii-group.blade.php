{{--
    Group chrome for <x-ui.pii-field> chips: a header chip counting what is
    currently hidden, Reveal all / Hide all, and a legend of the field types
    present. The count and legend fill in as chips register during their own
    init, which is why every binding starts from `fields.length` — before
    Alpine boots the header simply shows no chrome.

    The slot is free-form (a dl, a chip row, table cells): the group only adds
    the header row and the registration scope.
--}}
@props([
    'label' => 'Personal data',
])

<div
    data-pii-group
    role="group"
    aria-label="{{ $label }}"
    x-data="piiGroup()"
    {{ $attributes->class('pii-group') }}
>
    <div class="pii-group-bar">
        <span class="pii-badge" x-cloak x-show="fields.length">
            <span x-show="hiddenCount"><span x-text="hiddenCount">0</span> hidden</span>
            <span x-show="! hiddenCount">all shown</span>
        </span>
        <button type="button" class="pii-action" x-cloak x-show="! allRevealed" x-on:click="revealAll()">
            Reveal all
        </button>
        <button type="button" class="pii-action" x-cloak x-show="allRevealed" x-on:click="hideAll()">
            Hide all
        </button>
        <ul class="pii-legend" x-cloak x-show="legend.length">
            <template x-for="entry in legend" :key="entry.type">
                <li class="pii-legend-item">
                    <span class="pii-dot" :class="'pii-dot-' + entry.type" aria-hidden="true"></span>
                    <span x-text="entry.label">Type</span>
                    <span class="pii-legend-count" x-show="entry.hidden" x-text="entry.hidden">0</span>
                </li>
            </template>
        </ul>
    </div>

    {{ $slot }}

    {{-- One polite status for the whole group: every reveal, expiry and bulk
         action announces through it, so a screen-reader user learns that a
         value went back into hiding even though the motion was silent. --}}
    <span class="sr-only" role="status" aria-live="polite" x-text="announcement"></span>
</div>
