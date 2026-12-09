<x-layouts::admin title="Blog Posts">
    @php
        $canUpdate = auth()->user()->can('update blog');

        // Shared by the row menu and the bulk bar so both offer the same transitions.
        $statusActions = [
            'published' => [
                'label' => 'Publish',
                'class' => 'hover:bg-emerald-50 hover:text-emerald-700 dark:hover:bg-emerald-500/10 dark:hover:text-emerald-400',
            ],
            'draft' => [
                'label' => 'Move to draft',
                'class' => 'hover:bg-gray-100 dark:hover:bg-white/5',
            ],
            'archived' => [
                'label' => 'Archive',
                'class' => 'hover:bg-amber-50 hover:text-amber-700 dark:hover:bg-amber-500/10 dark:hover:text-amber-400',
            ],
        ];

        // Mirrors postsTable.pillClass() so the read-only badge matches the live pill.
        $pillStyles = [
            'published' => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/30 dark:text-emerald-400',
            'scheduled' => 'bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-400',
            'archived' => 'bg-amber-100 text-amber-800 dark:bg-amber-900/30 dark:text-amber-400',
            'draft' => 'bg-gray-100 text-gray-800 dark:bg-gray-800 dark:text-gray-400',
        ];
    @endphp

    <div class="mx-auto w-full max-w-[1600px] space-y-8 py-6 sm:py-10">
        <!-- Header -->
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="space-y-1">
                <h1 class="font-headline text-2xl font-semibold tracking-tight text-gray-900 dark:text-[#f7f8f8] sm:text-3xl">Blog Posts</h1>
                <p class="text-gray-500 dark:text-gray-400">Manage your blog content. Right-click a row, or click its status, to publish.</p>
            </div>
            @can('create blog')
                <a
                    href="{{ route('admin.posts.create') }}"
                    class="rounded-full bg-gray-900 px-6 py-2.5 text-sm font-medium text-white shadow-sm transition-all hover:bg-gray-800 active:scale-[0.98] dark:bg-white dark:text-gray-900 dark:hover:bg-gray-100"
                >
                    Create Post
                </a>
            @endcan
        </div>

        <x-ui.filter-bar
            :action="route('admin.posts.index')"
            :filters="$filterDefinitions"
            search-placeholder="Search post title or slug..."
            noun="posts"
            :result-count="$posts->total()"
            :total-count="$totalCount"
        />

        <div x-data="postsTable('{{ route('admin.posts.bulk-status') }}')">
            <!-- Bulk action bar -->
            <div
                x-show="selected.length"
                x-cloak
                x-transition:enter="transition duration-200 ease-out"
                x-transition:enter-start="-translate-y-1 opacity-0"
                x-transition:enter-end="translate-y-0 opacity-100"
                class="mb-4 flex flex-wrap items-center justify-between gap-3 rounded-xl border border-gray-200/80 bg-white px-4 py-2.5 shadow-xs dark:border-[#23252a] dark:bg-[#0f1011]"
                role="region"
                aria-label="Bulk actions"
            >
                <p class="text-sm font-medium tabular-nums text-gray-700 dark:text-[#d0d6e0]">
                    <span x-text="selected.length"></span> selected
                </p>

                <div class="flex items-center gap-2">
                    @foreach ($statusActions as $value => $action)
                        <button
                            type="button"
                            x-on:click="bulkSetStatus('{{ $value }}')"
                            :disabled="busy"
                            class="rounded-full border border-gray-200/80 bg-[#f5f6f6] px-3.5 py-1.5 text-xs font-medium text-gray-800 transition-colors hover:border-gray-300 hover:bg-white disabled:opacity-50 dark:border-[#34343a] dark:bg-[#141516] dark:text-[#f7f8f8] dark:hover:border-[#3e3e44] dark:hover:bg-[#18191a]"
                        >
                            {{ $action['label'] }}
                        </button>
                    @endforeach

                    <button
                        type="button"
                        x-on:click="selected = []"
                        class="px-2 py-1.5 text-xs font-medium text-[#62666d] transition-colors hover:text-gray-900 dark:text-[#8a8f98] dark:hover:text-[#f7f8f8]"
                    >
                        Clear
                    </button>
                </div>
            </div>

            <!-- Table -->
            <div class="overflow-x-auto rounded-xl border border-gray-200/80 bg-white shadow-xs dark:border-[#23252a] dark:bg-[#0f1011]">
                <table class="w-full min-w-[900px]">
                    <thead>
                        <tr class="border-b border-gray-200/80 bg-[#f5f6f6]/70 dark:border-[#23252a] dark:bg-[#141516]/80">
                            @if ($canUpdate)
                                <th class="w-10 px-6 py-3.5">
                                    <span class="sr-only">Select all</span>
                                    <input
                                        type="checkbox"
                                        x-on:change="toggleAll($event)"
                                        :checked="allSelected"
                                        x-effect="$el.indeterminate = someSelected"
                                        class="h-4 w-4 cursor-pointer rounded-[5px] border border-gray-300 accent-[#5e6ad2] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#5e6ad2] dark:border-[#34343a] dark:bg-[#141516] dark:accent-[#828fff] dark:focus-visible:outline-[#828fff]"
                                    />
                                </th>
                            @endif
                            <th class="px-6 py-3.5 text-left text-[11px] font-medium tracking-wider text-[#62666d] uppercase dark:text-[#8a8f98]">
                                Title
                            </th>
                            <th class="px-6 py-3.5 text-left text-[11px] font-medium tracking-wider text-[#62666d] uppercase dark:text-[#8a8f98]">
                                Status
                            </th>
                            <th class="px-6 py-3.5 text-left text-[11px] font-medium tracking-wider text-[#62666d] uppercase dark:text-[#8a8f98]">
                                Published by
                            </th>
                            <th class="px-6 py-3.5 text-left text-[11px] font-medium tracking-wider text-[#62666d] uppercase dark:text-[#8a8f98]">
                                Published
                            </th>
                            <th class="px-6 py-3.5 text-right text-[11px] font-medium tracking-wider text-[#62666d] uppercase dark:text-[#8a8f98]">
                                Actions
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-[#23252a]">
                        @forelse ($posts as $post)
                            <tr
                                data-post-row
                                data-post-id="{{ $post->id }}"
                                data-status="{{ $post->isScheduled() ? 'scheduled' : $post->status }}"
                                @if ($canUpdate)
                                    x-on:contextmenu.prevent="openMenu($event, {{ $post->id }}, '{{ route('admin.posts.status', $post) }}')"
                                @endif
                                class="transition-colors duration-150 hover:bg-[#f5f6f6]/70 dark:hover:bg-[#18191a]/80"
                            >
                                @if ($canUpdate)
                                    <td class="w-10 px-6 py-4">
                                        <span class="sr-only">Select {{ $post->title }}</span>
                                        <input
                                            type="checkbox"
                                            value="{{ $post->id }}"
                                            :checked="selected.includes('{{ $post->id }}')"
                                            x-on:change="toggleOne('{{ $post->id }}')"
                                            class="h-4 w-4 cursor-pointer rounded-[5px] border border-gray-300 accent-[#5e6ad2] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#5e6ad2] dark:border-[#34343a] dark:bg-[#141516] dark:accent-[#828fff] dark:focus-visible:outline-[#828fff]"
                                        />
                                    </td>
                                @endif
                                <td class="px-6 py-4">
                                    <div class="text-sm font-medium text-gray-900 dark:text-white">{{ $post->title }}</div>
                                    <div class="font-mono text-xs text-gray-500 dark:text-gray-400">{{ $post->slug }}</div>

                                    @if ($post->categories->isNotEmpty() || $post->tags->isNotEmpty())
                                        <div class="mt-2 flex flex-wrap gap-1.5">
                                            @foreach ($post->categories as $category)
                                                <span class="rounded-full bg-gray-100 px-2 py-0.5 text-[11px] font-medium text-gray-700 dark:bg-white/10 dark:text-gray-300">
                                                    {{ $category->name }}
                                                </span>
                                            @endforeach
                                            @foreach ($post->tags as $tag)
                                                <span class="rounded-full border border-gray-200 px-2 py-0.5 text-[11px] text-gray-500 dark:border-white/10 dark:text-gray-400">
                                                    #{{ $tag->name }}
                                                </span>
                                            @endforeach
                                        </div>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    @if ($canUpdate)
                                        <button
                                            type="button"
                                            data-status-trigger
                                            x-on:click="openMenu($event, {{ $post->id }}, '{{ route('admin.posts.status', $post) }}')"
                                            class="rounded-full px-2.5 py-0.5 text-xs font-medium transition-opacity hover:opacity-80"
                                            :class="pillClass('{{ $post->id }}')"
                                            x-text="label('{{ $post->id }}')"
                                        ></button>
                                    @else
                                        <span class="rounded-full px-2.5 py-0.5 text-xs font-medium {{ $pillStyles[$post->isScheduled() ? 'scheduled' : $post->status] }}">
                                            {{ $post->isScheduled() ? 'Scheduled' : ucfirst($post->status) }}
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    @if ($post->author)
                                        <div class="flex items-center gap-2.5">
                                            <span class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-full bg-gray-100 text-xs font-semibold text-gray-700 dark:bg-white/10 dark:text-gray-200">
                                                {{ $post->author->initials() }}
                                            </span>
                                            <span class="text-sm text-gray-700 dark:text-gray-300">{{ $post->author->name }}</span>
                                        </div>
                                    @else
                                        <span class="text-sm text-gray-400 dark:text-gray-600">Unassigned</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-300">
                                    {{ $post->published_at?->format('M j, Y') ?? '-' }}
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <x-admin.row-actions
                                        :edit="route('admin.posts.edit', $post)"
                                        :edit-ability="'update blog'"
                                        :delete="route('admin.posts.destroy', $post)"
                                        :delete-ability="'delete blog'"
                                        :id="$post->id"
                                        :confirm-title="'Delete '.$post->title.'?'"
                                    />
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ $canUpdate ? 6 : 5 }}" class="px-6 py-12 text-center text-gray-500 dark:text-gray-400">
                                    No posts found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($canUpdate)
                <!-- Row status menu, positioned at the click because the table clips overflow -->
                <div
                    x-show="menu.open"
                    x-cloak
                    data-status-menu
                    x-transition:enter="transition duration-150 ease-out"
                    x-transition:enter-start="scale-95 opacity-0"
                    x-transition:enter-end="scale-100 opacity-100"
                    :style="'left:' + menu.x + 'px; top:' + menu.y + 'px'"
                    class="fixed z-50 w-48 rounded-2xl border border-gray-200 bg-white p-1.5 shadow-xl dark:border-white/10 dark:bg-[#14141C]"
                    role="menu"
                >
                    <p class="px-3 py-2 text-[10px] font-semibold tracking-wider text-gray-400 uppercase">Set status</p>

                    @foreach ($statusActions as $value => $action)
                        <template x-if="offers('{{ $value }}')">
                            <button
                                type="button"
                                role="menuitem"
                                x-on:click="setStatus('{{ $value }}')"
                                class="flex w-full items-center gap-2 rounded-xl px-3 py-2 text-sm text-gray-700 transition-colors {{ $action['class'] }} dark:text-gray-300"
                            >
                                {{ $action['label'] }}
                            </button>
                        </template>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="mt-4">{{ $posts->links() }}</div>
    </div>
</x-layouts::admin>
