@php
    $isChild = $depth > 0;
@endphp

<li class="{{ $isChild ? 'bg-gray-50/60 dark:bg-white/[0.02]' : '' }}">
    <div class="flex flex-wrap items-center justify-between gap-3 px-6 py-4 {{ $isChild ? 'pl-12' : '' }}">
        <div class="min-w-0">
            <p class="text-sm font-medium text-gray-900 dark:text-white">
                @if ($isChild)
                    <span class="text-gray-400">↳</span>
                @endif
                {{ $item->label }}
            </p>
            <p class="truncate font-mono text-xs text-gray-500 dark:text-gray-400">
                {{ $item->href() ?? 'No destination' }}
            </p>
        </div>

        <div class="flex items-center gap-3">
            @unless ($item->is_active)
                <span class="rounded-full bg-gray-100 px-2.5 py-1 text-xs font-medium text-gray-600 dark:bg-white/5 dark:text-gray-300">
                    Hidden
                </span>
            @endunless

            <form method="POST" action="{{ route('admin.navigation.items.move', $item) }}">
                @csrf
                <input type="hidden" name="direction" value="up" />
                <button type="submit" class="text-sm text-gray-500 transition-colors hover:text-gray-900 disabled:opacity-30 dark:text-gray-400 dark:hover:text-white" aria-label="Move {{ $item->label }} up">
                    ↑
                </button>
            </form>

            <form method="POST" action="{{ route('admin.navigation.items.move', $item) }}">
                @csrf
                <input type="hidden" name="direction" value="down" />
                <button type="submit" class="text-sm text-gray-500 transition-colors hover:text-gray-900 dark:text-gray-400 dark:hover:text-white" aria-label="Move {{ $item->label }} down">
                    ↓
                </button>
            </form>

            <form method="POST" action="{{ route('admin.navigation.items.destroy', $item) }}" onsubmit="return confirm('Remove this link{{ $item->children->isNotEmpty() ? ' and its children' : '' }}?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="text-sm font-medium text-red-600 transition-opacity hover:opacity-75 dark:text-red-400">
                    Remove
                </button>
            </form>
        </div>
    </div>

    {{-- Inline editor. A <details> keeps one screen instead of a second page. --}}
    <details class="px-6 pb-4 {{ $isChild ? 'pl-12' : '' }}">
        <summary class="cursor-pointer text-xs font-medium text-gray-500 transition-colors hover:text-gray-900 dark:text-gray-400 dark:hover:text-white">
            Edit this link
        </summary>

        <form method="POST" action="{{ route('admin.navigation.items.update', $item) }}" class="mt-3 grid grid-cols-1 gap-3 md:grid-cols-2">
            @csrf
            @method('PUT')

            <div>
                <label class="mb-1 block text-xs font-medium text-gray-600 dark:text-gray-300" for="label-{{ $item->id }}">Label</label>
                <input id="label-{{ $item->id }}" type="text" name="label" value="{{ $item->label }}" required
                       class="w-full rounded-xl border border-gray-200 bg-gray-50 px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-gray-900 dark:border-white/10 dark:bg-white/5 dark:focus:ring-white" />
            </div>

            <div>
                <label class="mb-1 block text-xs font-medium text-gray-600 dark:text-gray-300" for="page-{{ $item->id }}">CMS page</label>
                <select id="page-{{ $item->id }}" name="page_id"
                        class="w-full rounded-xl border border-gray-200 bg-gray-50 px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-gray-900 dark:border-white/10 dark:bg-white/5 dark:focus:ring-white">
                    <option value="">— none —</option>
                    @foreach ($pages as $page)
                        <option value="{{ $page->id }}" @selected($item->page_id === $page->id)>
                            {{ $page->title }} ({{ $page->status }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="mb-1 block text-xs font-medium text-gray-600 dark:text-gray-300" for="url-{{ $item->id }}">URL</label>
                <input id="url-{{ $item->id }}" type="text" name="url" value="{{ $item->url }}"
                       class="w-full rounded-xl border border-gray-200 bg-gray-50 px-3 py-2 font-mono text-sm outline-none focus:ring-2 focus:ring-gray-900 dark:border-white/10 dark:bg-white/5 dark:focus:ring-white" />
            </div>

            <div>
                <label class="mb-1 block text-xs font-medium text-gray-600 dark:text-gray-300" for="parent-{{ $item->id }}">Nested under</label>
                <select id="parent-{{ $item->id }}" name="parent_id"
                        class="w-full rounded-xl border border-gray-200 bg-gray-50 px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-gray-900 dark:border-white/10 dark:bg-white/5 dark:focus:ring-white">
                    <option value="">— top level —</option>
                    @foreach ($roots as $candidate)
                        @continue($candidate->is($item))
                        <option value="{{ $candidate->id }}" @selected($item->parent_id === $candidate->id)>
                            {{ $candidate->label }}
                        </option>
                    @endforeach
                </select>
            </div>

            <label class="flex items-center gap-3 text-sm text-gray-700 dark:text-gray-300">
                <input type="checkbox" name="is_active" value="1" @checked($item->is_active)
                       class="h-4 w-4 rounded border-gray-300 text-gray-900 focus:ring-gray-900 dark:border-white/20 dark:bg-white/5" />
                Show this link
            </label>

            <div class="flex items-center justify-end">
                <button type="submit"
                        class="rounded-full bg-gray-900 px-5 py-2 text-sm font-medium text-white shadow-sm transition-all hover:bg-gray-800 active:scale-[0.98] dark:bg-white dark:text-gray-900 dark:hover:bg-gray-100">
                    Save link
                </button>
            </div>
        </form>
    </details>
</li>
