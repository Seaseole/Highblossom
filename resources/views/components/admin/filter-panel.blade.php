@props([
    'table',
    'column',
])

@php
    /* One popover, five possible bodies. Which one a column gets was decided
       by TableSchema from the database type — a date column never offers a
       contains-match, a boolean never offers a range. The footer is shared so
       every filter is applied the same way: stage, then commit. */
    $name = $column->name;
    $draft = $table->draft[$name] ?? null;
    $control = 'w-full rounded-lg border border-[var(--fb-control-line)] bg-[var(--fb-raised)] px-3 py-2 text-sm text-[var(--fb-text)] outline-none focus:border-[var(--fb-accent)]';

    $isSelect = $column->control === \App\Support\Tables\FilterControl::Select;
    $isBoolean = $column->control === \App\Support\Tables\FilterControl::Boolean;
    $isDate = $column->control === \App\Support\Tables\FilterControl::Date;
    $isNumber = $column->control === \App\Support\Tables\FilterControl::Number;

    $staged = is_array($draft) ? count(array_filter($draft, fn ($part) => is_scalar($part) && $part !== '')) : 0;
@endphp

<div class="fb-popover fb-filter-panel" role="dialog" aria-label="{{ $column->label }} filter">
    @if ($isSelect)
        <div class="fb-popover-search">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                <path d="m21 21-6-6m2-5a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z"></path>
            </svg>
            <input
                type="text"
                wire:model.live.debounce.250ms="optionSearch"
                placeholder="Filter {{ strtolower($column->label) }}…"
                aria-label="Search {{ strtolower($column->label) }} options"
            />
        </div>

        @php
            $options = $table->visibleOptions($column);
            $chosen = is_array($draft) ? $draft : [];
        @endphp

        <div class="fb-option-list" role="listbox" aria-multiselectable="true" aria-label="{{ $column->label }} options">
            @foreach ($options as $option)
                @php
                    $isSelected = in_array($option['value'], $chosen, true);
                    $count = $table->counts[$name][$option['value']] ?? null;
                @endphp
                <button
                    type="button"
                    role="option"
                    aria-selected="{{ $isSelected ? 'true' : 'false' }}"
                    class="fb-option {{ $isSelected ? 'is-selected' : '' }}"
                    wire:key="{{ $name }}-{{ $option['value'] }}"
                    wire:click="toggleOption('{{ $name }}', '{{ $option['value'] }}')"
                >
                    <span class="fb-checkbox" aria-hidden="true">
                        @if ($isSelected)
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 4 4L19 6"></path></svg>
                        @endif
                    </span>
                    <span class="fb-option-label">{{ $option['label'] }}</span>
                    @if ($count !== null)
                        <span class="fb-option-count">{{ $count }}</span>
                    @endif
                </button>
            @endforeach

            @if ($options === [])
                <p class="fb-empty">No matching options</p>
            @endif
        </div>
    @elseif ($isBoolean)
        <div class="space-y-1 p-1">
            @foreach (['1' => 'Yes', '0' => 'No'] as $value => $label)
                @php($isSelected = (string) ($draft ?? '') === (string) $value)
                <button
                    type="button"
                    class="fb-option {{ $isSelected ? 'is-selected' : '' }}"
                    wire:click="$set('draft.{{ $name }}', '{{ $value }}')"
                >
                    <span class="fb-checkbox" aria-hidden="true">
                        @if ($isSelected)
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 4 4L19 6"></path></svg>
                        @endif
                    </span>
                    <span class="fb-option-label">{{ $label }}</span>
                </button>
            @endforeach
        </div>
    @elseif ($isDate)
        <div class="grid grid-cols-2 gap-2 p-1">
            <label class="space-y-1">
                <span class="text-xs text-[var(--fb-muted)]">From</span>
                <input type="date" wire:model="draft.{{ $name }}.from" class="{{ $control }}" />
            </label>
            <label class="space-y-1">
                <span class="text-xs text-[var(--fb-muted)]">To</span>
                <input type="date" wire:model="draft.{{ $name }}.to" class="{{ $control }}" />
            </label>
        </div>
    @elseif ($isNumber)
        <div class="grid grid-cols-2 gap-2 p-1">
            <label class="space-y-1">
                <span class="text-xs text-[var(--fb-muted)]">Min</span>
                <input type="number" step="any" wire:model="draft.{{ $name }}.min" class="{{ $control }}" />
            </label>
            <label class="space-y-1">
                <span class="text-xs text-[var(--fb-muted)]">Max</span>
                <input type="number" step="any" wire:model="draft.{{ $name }}.max" class="{{ $control }}" />
            </label>
        </div>
    @else
        <div class="p-1">
            <label class="space-y-1">
                <span class="text-xs text-[var(--fb-muted)]">Contains</span>
                <input
                    type="text"
                    wire:model="draft.{{ $name }}"
                    wire:keydown.enter="applyFilter('{{ $name }}')"
                    placeholder="Filter {{ strtolower($column->label) }}…"
                    class="{{ $control }}"
                />
            </label>
        </div>
    @endif

    <div class="fb-popover-footer">
        <span>{{ $staged }} set</span>
        <div>
            <button type="button" class="fb-text-button" wire:click="clearDraft('{{ $name }}')">Clear</button>
            <button type="button" class="fb-apply-button" wire:click="applyFilter('{{ $name }}')">Apply</button>
        </div>
    </div>
</div>
