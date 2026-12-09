@props(['model', 'resource', 'activeLabel' => 'Active', 'inactiveLabel' => 'Inactive'])

{{-- Click to flip is_active; the pill repaints from the JSON response instead of reloading the table. --}}
<button
    type="button"
    aria-live="polite"
    x-data="{
        active: {{ $model->is_active ? 'true' : 'false' }},
        busy: false,
        async flip() {
            if (this.busy) return

            this.busy = true

            try {
                const response = await fetch('{{ route('admin.status.toggle', ['resource' => $resource, 'id' => $model->getKey()]) }}', {
                    method: 'PATCH',
                    headers: {
                        'Accept': 'application/json',
                        // Keep every string in this block single-quoted: x-data is delimited by double quotes.
                        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]')?.content ?? '',
                    },
                })

                const data = await response.json().catch(() => ({}))

                if (! response.ok) {
                    window.dispatchEvent(new CustomEvent('toast', {
                        detail: { type: 'error', message: data.message || 'Could not update status.' },
                    }))

                    return
                }

                this.active = data.is_active
            } catch (error) {
                window.dispatchEvent(new CustomEvent('toast', {
                    detail: { type: 'error', message: 'Network error — status unchanged.' },
                }))
            } finally {
                this.busy = false
            }
        },
    }"
    x-on:click="flip()"
    x-bind:disabled="busy"
    x-bind:title="active ? '{{ $activeLabel }} — click to hide' : '{{ $inactiveLabel }} — click to show'"
    class="cursor-pointer rounded-full px-2.5 py-0.5 text-xs font-medium transition-all hover:opacity-80 active:scale-95 disabled:cursor-wait disabled:opacity-60"
    x-bind:class="active
        ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/30 dark:text-emerald-400'
        : 'bg-gray-100 text-gray-800 dark:bg-gray-800 dark:text-gray-400'"
>
    <span x-text="active ? '{{ $activeLabel }}' : '{{ $inactiveLabel }}'">{{ $model->is_active ? $activeLabel : $inactiveLabel }}</span>
</button>
