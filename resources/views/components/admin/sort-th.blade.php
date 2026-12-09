@props([
    'table',
    'column',
    'label',
    'align' => 'left',
])

@php
    /* A column heading that orders the table. The chevron only appears on the
       column that is actually sorting, so an unsorted header stays as quiet as
       the plain heading it replaces. */
    $isSorted = $table->sortColumn() === $column;
    $ascending = $table->sortDirection() === 'asc';
@endphp

<th
    scope="col"
    class="px-6 py-4 text-xs font-semibold tracking-wider text-gray-500 uppercase {{ $align === 'right' ? 'text-right' : 'text-left' }}"
    aria-sort="{{ $isSorted ? ($ascending ? 'ascending' : 'descending') : 'none' }}"
>
    <button
        type="button"
        wire:click="sortBy('{{ $column }}')"
        class="inline-flex items-center gap-1 uppercase transition-colors hover:text-gray-900 dark:hover:text-white"
    >
        <span>{{ $label }}</span>
        @if ($isSorted)
            <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="{{ $ascending ? 'm6 15 6-6 6 6' : 'm6 9 6 6 6-6' }}"></path>
            </svg>
        @endif
    </button>
</th>
