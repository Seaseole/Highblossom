{{-- Rendered inside the RecordTable component: $records is the current page,
     $table is the component itself, for reading the sort state. --}}
<div class="overflow-x-auto rounded-xl border border-gray-200/80 bg-white shadow-xs dark:border-[#23252a] dark:bg-[#0f1011]">
    <table class="w-full min-w-[720px]">
        <thead>
            <tr class="border-b border-gray-200/80 bg-[#f5f6f6]/70 dark:border-[#23252a] dark:bg-[#141516]/80">
                <x-admin.sort-th :table="$table" column="title" label="Page" />
                <th scope="col" class="px-6 py-3.5 text-left text-[11px] font-medium tracking-wider text-[#62666d] uppercase dark:text-[#8a8f98]">Blocks</th>
                <x-admin.sort-th :table="$table" column="status" label="Status" />
                <x-admin.sort-th :table="$table" column="updated_at" label="Updated" />
                <th scope="col" class="px-6 py-3.5 text-right text-[11px] font-medium tracking-wider text-[#62666d] uppercase dark:text-[#8a8f98]">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100 dark:divide-[#23252a]">
            @forelse ($records as $page)
                <tr class="transition-colors duration-150 hover:bg-[#f5f6f6]/70 dark:hover:bg-[#18191a]/80" wire:key="page-{{ $page->id }}">
                    <td class="px-6 py-4">
                        <p class="text-sm font-medium text-gray-900 dark:text-white">{{ $page->title }}</p>
                        <p class="font-mono text-xs text-gray-500 dark:text-gray-400">/{{ $page->slug }}</p>
                    </td>
                    <td class="px-6 py-4 font-mono text-sm tabular-nums text-gray-600 dark:text-gray-300">
                        {{ $page->blocks_count }}
                    </td>
                    <td class="px-6 py-4">
                        @php
                            $badge = match ($page->status) {
                                'published' => 'bg-emerald-50 text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-300',
                                'archived' => 'bg-gray-100 text-gray-600 dark:bg-white/5 dark:text-gray-300',
                                default => 'bg-amber-50 text-amber-700 dark:bg-amber-500/10 dark:text-amber-300',
                            };
                        @endphp
                        <span class="rounded-full px-2.5 py-1 text-xs font-medium {{ $badge }}">
                            {{ ucfirst($page->status) }}
                        </span>
                        @if ($page->isScheduled())
                            <span class="ml-1 rounded-full bg-sky-50 px-2.5 py-1 text-xs font-medium text-sky-700 dark:bg-sky-500/10 dark:text-sky-300">
                                Scheduled
                            </span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-500 dark:text-gray-400">
                        {{ $page->updated_at?->diffForHumans() }}
                    </td>
                    <td class="whitespace-nowrap px-6 py-4 text-right">
                        <x-admin.row-actions
                            :edit="route('admin.pages.edit', $page)"
                            :delete="route('admin.pages.destroy', $page)"
                            :id="'page-'.$page->id"
                            :confirm-title="'Delete '.$page->title.'?'"
                            :confirm-note="'The page and every block inside it are removed. This cannot be undone.'"
                        >
                            <a
                                href="{{ route('admin.pages.preview', $page) }}"
                                target="_blank"
                                rel="noopener"
                                class="inline-flex items-center gap-1.5 rounded-full border border-gray-200 px-3 py-1.5 text-xs font-medium text-gray-700 transition-colors hover:bg-gray-50 hover:text-gray-900 dark:border-white/10 dark:text-gray-300 dark:hover:bg-white/5 dark:hover:text-white"
                            >
                                <x-ui.icon name="eye" size="xs" />
                                <span>Preview</span>
                            </a>

                            @if ($page->status !== 'published')
                                <form method="POST" action="{{ route('admin.pages.publish', $page) }}">
                                    @csrf
                                    <button type="submit" class="inline-flex items-center gap-1.5 rounded-full border border-emerald-200 px-3 py-1.5 text-xs font-medium text-emerald-700 transition-colors hover:bg-emerald-50 dark:border-emerald-500/30 dark:text-emerald-300 dark:hover:bg-emerald-500/10">
                                        <x-ui.icon name="check" size="xs" />
                                        <span>Publish</span>
                                    </button>
                                </form>
                            @else
                                <form method="POST" action="{{ route('admin.pages.archive', $page) }}">
                                    @csrf
                                    <button type="submit" class="inline-flex items-center gap-1.5 rounded-full border border-amber-200 px-3 py-1.5 text-xs font-medium text-amber-700 transition-colors hover:bg-amber-50 dark:border-amber-500/30 dark:text-amber-300 dark:hover:bg-amber-500/10">
                                        <x-ui.icon name="document-text" size="xs" />
                                        <span>Archive</span>
                                    </button>
                                </form>
                            @endif
                        </x-admin.row-actions>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center text-sm text-gray-500 dark:text-gray-400">
                        No pages match these filters. Create one to give the site a page that editors can change without a deploy.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
