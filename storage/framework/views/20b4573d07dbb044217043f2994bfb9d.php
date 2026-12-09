<button
    type="button"
    class="fb-chip"
    :class="{ 'is-active': applied[filter.id].length !== 0 }"
    :data-filter-trigger="filter.id"
    :aria-expanded="open === filter.id"
    :aria-controls="`${componentId}-${filter.id}-panel`"
    aria-haspopup="dialog"
    @click="openMenu(filter.id)"
    @keydown.down.prevent="openMenu(filter.id)"
    @keydown.up.prevent="openMenu(filter.id)"
>
    <template x-if="filter.icon">
        <span class="fb-chip-icon" x-html="filter.icon"></span>
    </template>
    <span class="fb-chip-label" x-text="filter.label"></span>
    <template x-if="applied[filter.id].length">
        <span class="fb-chip-values" x-text="selectedLabel(filter)"></span>
    </template>
    <svg class="fb-chip-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
        <path d="m6 9 6 6 6-6"></path>
    </svg>
</button>

<button
    type="button"
    class="fb-chip-remove"
    x-show="applied[filter.id].length"
    @click="removeFilter(filter.id)"
    :aria-label="`Remove the ${filter.label.toLowerCase()} filter`"
>
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="m6 18 12-12M6 6l12 12"></path></svg>
</button>

<div
    x-show="open === filter.id"
    x-cloak
    x-transition.opacity.duration.75ms
    class="fb-popover fb-filter-panel"
    :id="`${componentId}-${filter.id}-panel`"
    data-filter-panel
    role="dialog"
    :aria-label="`${filter.label} filter`"
    @keydown.escape.stop.prevent="closeMenu()"
    @keydown.tab="trapFocus($event)"
    @click.self="closeMenu(false)"
>
    <div class="fb-popover-search">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
            <path d="m21 21-6-6m2-5a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z"></path>
        </svg>
        <input
            type="text"
            data-filter-search
            x-model="optionSearch"
            :placeholder="filter.searchPlaceholder"
            :aria-label="filter.searchPlaceholder"
            role="combobox"
            aria-autocomplete="list"
            :aria-expanded="true"
            :aria-controls="`${componentId}-${filter.id}-list`"
            :aria-activedescendant="highlighted !== -1 && visibleOptions(filter).length ? `${componentId}-${filter.id}-option-${highlighted}` : null"
            @input="highlighted = 0"
            @keydown.down.prevent="moveHighlight(1, filter)"
            @keydown.up.prevent="moveHighlight(-1, filter)"
            @keydown.home.prevent="setHighlight(0)"
            @keydown.end.prevent="setHighlight(99999)"
            @keydown.escape.stop.prevent="handleEscape()"
            @keydown.enter.prevent="applyFilter(filter.id)"
        />
    </div>

    <div class="fb-option-list" role="listbox" :aria-label="`${filter.label} options`" :id="`${componentId}-${filter.id}-list`" aria-multiselectable="true">
        <template x-for="(option, index) in visibleOptions(filter)" :key="option.value">
            <button
                type="button"
                role="option"
                tabindex="-1"
                class="fb-option"
                :id="`${componentId}-${filter.id}-option-${index}`"
                :aria-selected="draft[filter.id].includes(option.value)"
                :class="{ 'is-highlighted': highlighted === index, 'is-selected': draft[filter.id].includes(option.value) }"
                @click="toggleOption(filter.id, option.value)"
                @mousemove="highlighted = index"
            >
                <span class="fb-checkbox" aria-hidden="true">
                    <svg x-show="draft[filter.id].includes(option.value)" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 4 4L19 6"></path></svg>
                </span>
                <span class="fb-option-label" x-text="option.label"></span>
                <span class="fb-option-count" x-show="option.count !== null" x-text="option.count"></span>
            </button>
        </template>
        <p x-show="!visibleOptions(filter).length" class="fb-empty">No matching options</p>
    </div>

    <div class="fb-popover-footer">
        <span x-text="`${draft[filter.id].length} selected`"></span>
        <div>
            <button type="button" class="fb-text-button" x-show="draft[filter.id].length" @click="clearDraft(filter.id)">Clear</button>
            <button type="button" class="fb-apply-button" @click="applyFilter(filter.id)">Apply</button>
        </div>
    </div>
</div>
<?php /**PATH C:\laragon\www\Highblossom\resources\views/components/ui/filter-bar/chip.blade.php ENDPATH**/ ?>