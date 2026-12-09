<div>
    {{-- Clicking anywhere else closes the open popover. A backdrop is used
         rather than a click-outside listener so the behaviour survives the
         component re-rendering under the pointer. --}}
    @if ($panel !== '' || $moreOpen)
        <div class="fixed inset-0 z-40" wire:click="dismiss" aria-hidden="true"></div>
    @endif

    {{-- The bar, the rows and the pager are one component, so a filter applies
         to all three without the page reloading. The markup is the panel's own
         filter language — `.filter-bar` and `.fb-*` — so this looks like the
         bar it replaces rather than like a second filter design. --}}
    <div class="filter-bar" role="search" data-filter-bar>
        <div class="fb-search">
            <svg class="fb-search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                <path d="m21 21-6-6m2-5a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z"></path>
            </svg>
            <input
                type="search"
                wire:model.live.debounce.400ms="search"
                placeholder="{{ $searchPlaceholder ?? 'Search…' }}"
                aria-label="{{ $searchPlaceholder ?? 'Search' }}"
            />
            @if ($search !== '')
                <button type="button" class="fb-search-clear" wire:click="clearSearch" aria-label="Clear search">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="m6 18 12-12M6 6l12 12"></path></svg>
                </button>
            @endif
        </div>

        <div class="fb-chips" role="group" aria-label="Filters">
            @foreach ($this->activeColumns() as $column)
                @php($chipValue = $this->chipValue($column))
                <div class="fb-chip-wrap" wire:key="chip-{{ $column->name }}">
                    <button
                        type="button"
                        class="fb-chip {{ $chipValue !== '' ? 'is-active' : '' }}"
                        wire:click="openPanel('{{ $column->name }}')"
                        aria-haspopup="dialog"
                        aria-expanded="{{ $panel === $column->name ? 'true' : 'false' }}"
                    >
                        <span class="fb-chip-label">{{ $column->label }}</span>
                        @if ($chipValue !== '')
                            <span class="fb-chip-values">{{ $chipValue }}</span>
                        @endif
                        <svg class="fb-chip-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                            <path d="m6 9 6 6 6-6"></path>
                        </svg>
                    </button>

                    @if ($chipValue !== '')
                        <button
                            type="button"
                            class="fb-chip-remove"
                            wire:click="removeFilter('{{ $column->name }}')"
                            aria-label="Remove the {{ strtolower($column->label) }} filter"
                        >
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="m6 18 12-12M6 6l12 12"></path></svg>
                        </button>
                    @endif

                    @if ($panel === $column->name)
                        <x-admin.filter-panel :table="$this" :column="$column" />
                    @endif
                </div>
            @endforeach

            @if ($this->availableColumns() !== [])
                <div class="fb-chip-wrap">
                    <button
                        type="button"
                        class="fb-chip"
                        wire:click="toggleMore"
                        aria-expanded="{{ $moreOpen ? 'true' : 'false' }}"
                        aria-haspopup="menu"
                    >
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M12 4v16m8-8H4"></path></svg>
                        <span>Filter</span>
                    </button>

                    @if ($moreOpen)
                        <div class="fb-popover fb-popover-right fb-more-menu" role="menu">
                            <div class="fb-option-list">
                                @foreach ($this->availableColumns() as $column)
                                    <button
                                        type="button"
                                        role="menuitem"
                                        class="fb-more-option"
                                        wire:key="more-{{ $column->name }}"
                                        wire:click="addFilter('{{ $column->name }}')"
                                    >
                                        <span>{{ $column->label }}</span>
                                        <span class="fb-more-count">{{ count($column->options) ?: '' }}</span>
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            @endif
        </div>

        <div class="fb-summary">
            <span role="status" aria-live="polite">{{ $this->summary() }}</span>
            @if ($this->hasActive())
                <button type="button" wire:click="clearAll">Clear all</button>
            @endif
        </div>
    </div>

    @include($view, ['records' => $records, 'table' => $this])

    @if ($records->hasPages())
        <div class="mt-4">{{ $records->links() }}</div>
    @endif
</div>
