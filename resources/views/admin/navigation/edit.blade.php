<x-layouts::admin :title="'Navigation — '.$menu->label">
    <div class="min-h-screen bg-[#f6f7f7] text-gray-900 dark:bg-transparent dark:text-gray-900 dark:text-white">
        <div class="mx-auto w-full max-w-[1440px] space-y-6 px-4 py-6 sm:px-6 sm:py-8 lg:px-8">
            <!-- Top Navigation / Breadcrumb Bar -->
            <div class="flex flex-col gap-4 border-b border-gray-200 dark:border-white/10 pb-6 sm:flex-row sm:items-center sm:justify-between">
                <div class="space-y-2">
                    <div class="flex items-center gap-2 text-xs font-medium tracking-[0.04em] text-gray-500 dark:text-gray-400">
                        <a
                            href="{{ route('admin.navigation.index') }}"
                            class="inline-flex items-center gap-1.5 rounded-md px-2 py-1 text-gray-500 dark:text-gray-400 transition-colors hover:bg-gray-100 dark:hover:bg-white/10 hover:text-gray-900 dark:text-white"
                        >
                            <svg class="h-3.5 w-3.5" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5">
                                <path d="M10 12L6 8l4-4" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            Navigation
                        </a>
                        <span class="text-gray-400 dark:text-gray-500">/</span>
                        <span class="text-gray-700 dark:text-gray-300">Edit</span>
                    </div>

                    <div class="flex flex-wrap items-center gap-3">
                        <h1 class="text-[28px] font-semibold leading-[1.2] tracking-[-0.02em] text-gray-900 dark:text-white">
                            {{ $menu->label }}
                        </h1>
                        <span class="inline-flex items-center rounded-full border border-gray-200 bg-[#f5f6f6] dark:border-gray-200 dark:border-white/10 dark:bg-white/5 px-2.5 py-0.5 font-mono text-xs text-gray-500 dark:text-gray-400">
                            {{ $itemCount }} links
                        </span>
                    </div>

                    <p class="font-mono text-xs text-gray-500 dark:text-gray-400">
                        &lt;x-site.menu name="{{ $menu->name }}" /&gt;
                    </p>
                </div>

                <div class="flex items-center gap-3">
                    <a
                        href="{{ route('admin.navigation.index') }}"
                        class="inline-flex items-center justify-center rounded-lg border border-gray-200 bg-white dark:border-gray-200 dark:border-white/10 dark:bg-[#0A0A0F] px-3.5 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 transition-colors hover:border-gray-300 dark:hover:border-white/20 hover:bg-gray-100 dark:hover:bg-white/10 hover:text-gray-900 dark:text-white"
                    >
                        Back to Navigation
                    </a>
                </div>
            </div>

            @if ($errors->any())
                <div class="rounded-xl border border-red-500/30 bg-red-500/10 p-4 text-sm text-red-200">
                    <p class="font-medium text-red-100">Please fix the following issues:</p>
                    <ul class="mt-2 list-disc space-y-1 pl-5 text-xs text-red-200/90">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Add a link --}}
            <section class="rounded-xl border border-gray-200 bg-white dark:border-gray-200 dark:border-white/10 dark:bg-[#0A0A0F] p-5 sm:p-6">
                <div class="mb-6 flex items-center justify-between border-b border-gray-200 dark:border-white/10 pb-4">
                    <div>
                        <h2 class="text-base font-medium tracking-[-0.01em] text-gray-900 dark:text-white">Add a Link</h2>
                        <p class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">Append a new item or nested link to this menu.</p>
                    </div>
                    <span class="rounded-full border border-gray-200 bg-[#f5f6f6] dark:border-gray-200 dark:border-white/10 dark:bg-white/5 px-2.5 py-0.5 text-[11px] font-medium text-gray-500 dark:text-gray-400">
                        New Item
                    </span>
                </div>

                <form method="POST" action="{{ route('admin.navigation.items.store', $menu) }}" class="grid grid-cols-1 gap-5 md:grid-cols-2">
                    @csrf

                    <div>
                        <label for="label" class="mb-2 block text-xs font-medium uppercase tracking-[0.04em] text-gray-500 dark:text-gray-400">
                            Label <span class="text-[var(--accent)]">*</span>
                        </label>
                        <input
                            id="label"
                            type="text"
                            name="label"
                            value="{{ old('label') }}"
                            required
                            class="w-full rounded-lg border border-gray-200 bg-[#f5f6f6] dark:border-gray-200 dark:border-white/10 dark:bg-white/5 px-3.5 py-2.5 text-sm text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500 transition-colors outline-none focus:border-[var(--accent)] focus:ring-2 focus:ring-[var(--accent)]/25"
                        />
                    </div>

                    <div>
                        <label for="page_id" class="mb-2 block text-xs font-medium uppercase tracking-[0.04em] text-gray-500 dark:text-gray-400">
                            CMS Page
                            <span class="font-normal normal-case text-gray-400 dark:text-gray-500">— wins over the URL while published</span>
                        </label>
                        <select
                            id="page_id"
                            name="page_id"
                            class="w-full rounded-lg border border-gray-200 bg-[#f5f6f6] dark:border-gray-200 dark:border-white/10 dark:bg-white/5 px-3.5 py-2.5 text-sm text-gray-900 dark:text-white transition-colors outline-none focus:border-[var(--accent)] focus:ring-2 focus:ring-[var(--accent)]/25"
                        >
                            <option value="">— none —</option>
                            @foreach ($pages as $page)
                                <option value="{{ $page->id }}" @selected((string) old('page_id') === (string) $page->id)>
                                    {{ $page->title }} ({{ $page->status }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="url" class="mb-2 block text-xs font-medium uppercase tracking-[0.04em] text-gray-500 dark:text-gray-400">
                            URL
                        </label>
                        <input
                            id="url"
                            type="text"
                            name="url"
                            value="{{ old('url') }}"
                            placeholder="https://example.com/page"
                            class="w-full rounded-lg border border-gray-200 bg-[#f5f6f6] dark:border-gray-200 dark:border-white/10 dark:bg-white/5 px-3.5 py-2.5 font-mono text-sm text-gray-700 dark:text-gray-300 placeholder-gray-400 dark:placeholder-gray-500 transition-colors outline-none focus:border-[var(--accent)] focus:ring-2 focus:ring-[var(--accent)]/25"
                        />
                    </div>

                    <div>
                        <label for="parent_id" class="mb-2 block text-xs font-medium uppercase tracking-[0.04em] text-gray-500 dark:text-gray-400">
                            Nested Under
                        </label>
                        <select
                            id="parent_id"
                            name="parent_id"
                            class="w-full rounded-lg border border-gray-200 bg-[#f5f6f6] dark:border-gray-200 dark:border-white/10 dark:bg-white/5 px-3.5 py-2.5 text-sm text-gray-900 dark:text-white transition-colors outline-none focus:border-[var(--accent)] focus:ring-2 focus:ring-[var(--accent)]/25"
                        >
                            <option value="">— top level —</option>
                            @foreach ($roots as $root)
                                <option value="{{ $root->id }}" @selected((string) old('parent_id') === (string) $root->id)>
                                    {{ $root->label }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex items-center justify-between md:col-span-2">
                        <label class="flex items-center gap-3 rounded-lg border border-gray-200 bg-[#f5f6f6] dark:border-gray-200 dark:border-white/10 dark:bg-white/5 px-3.5 py-2.5 text-sm text-gray-700 dark:text-gray-300">
                            <input
                                type="checkbox"
                                name="is_active"
                                value="1"
                                checked
                                class="h-4 w-4 rounded border-[#34343a] bg-[#0f1011] text-[var(--accent)] focus:ring-[var(--accent)]/50"
                            />
                            Show this link
                        </label>

                        <button
                            type="submit"
                            class="inline-flex items-center justify-center rounded-lg bg-[var(--accent)] px-5 py-2.5 text-sm font-medium text-white shadow-sm transition-all hover:bg-[var(--accent-hover)] focus:outline-none focus:ring-2 focus:ring-[var(--accent)]/50"
                        >
                            Add Link
                        </button>
                    </div>
                </form>
            </section>

            {{-- Current links --}}
            <section class="overflow-hidden rounded-xl border border-gray-200 bg-white dark:border-gray-200 dark:border-white/10 dark:bg-[#0A0A0F]">
                <div class="border-b border-gray-200 dark:border-white/10 px-5 py-4 sm:px-6">
                    <h2 class="text-base font-medium tracking-[-0.01em] text-gray-900 dark:text-white">Menu Structure</h2>
                </div>
                @if ($roots->isEmpty())
                    <p class="px-6 py-12 text-center text-sm text-gray-500 dark:text-gray-400">
                        This menu has no links yet.
                    </p>
                @else
                    <ul class="divide-y divide-gray-200 dark:divide-white/10">
                        @foreach ($roots as $root)
                            @include('admin.navigation._item', ['item' => $root, 'depth' => 0, 'roots' => $roots, 'pages' => $pages])

                            @foreach ($children->get($root->id, collect()) as $child)
                                @include('admin.navigation._item', ['item' => $child, 'depth' => 1, 'roots' => $roots, 'pages' => $pages])
                            @endforeach
                        @endforeach
                    </ul>
                @endif
            </section>
        </div>
    </div>
</x-layouts::admin>
