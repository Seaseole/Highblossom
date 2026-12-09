<x-layouts::admin title="Edit SEO">
    <div class="min-h-screen bg-[#f6f7f7] text-gray-900 dark:bg-transparent dark:text-gray-900 dark:text-white">
        <div class="mx-auto w-full max-w-[1440px] space-y-6 px-4 py-6 sm:px-6 sm:py-8 lg:px-8">
            <!-- Top Navigation / Breadcrumb Bar -->
            <div class="flex flex-col gap-4 border-b border-gray-200 dark:border-white/10 pb-6 sm:flex-row sm:items-center sm:justify-between">
                <div class="space-y-2">
                    <div class="flex items-center gap-2 text-xs font-medium tracking-[0.04em] text-gray-500 dark:text-gray-400">
                        <a
                            href="{{ route('admin.seo.static-routes') }}"
                            class="inline-flex items-center gap-1.5 rounded-md px-2 py-1 text-gray-500 dark:text-gray-400 transition-colors hover:bg-gray-100 dark:hover:bg-white/10 hover:text-gray-900 dark:text-white"
                        >
                            <svg class="h-3.5 w-3.5" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5">
                                <path d="M10 12L6 8l4-4" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            SEO Routes
                        </a>
                        <span class="text-gray-400 dark:text-gray-500">/</span>
                        <span class="text-gray-700 dark:text-gray-300">Edit</span>
                    </div>

                    <h1 class="text-[28px] font-semibold leading-[1.2] tracking-[-0.02em] text-gray-900 dark:text-white">
                        Edit SEO: {{ $route_label }}
                    </h1>
                    <p class="text-sm leading-relaxed text-gray-500 dark:text-gray-400">
                        Update meta tags, OpenGraph metadata, and search engine indexing rules.
                    </p>
                </div>

                <div class="flex items-center gap-3">
                    <a
                        href="{{ route('admin.seo.static-routes') }}"
                        class="inline-flex items-center justify-center rounded-lg border border-gray-200 bg-white dark:border-gray-200 dark:border-white/10 dark:bg-[#0A0A0F] px-3.5 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 transition-colors hover:border-gray-300 dark:hover:border-white/20 hover:bg-gray-100 dark:hover:bg-white/10 hover:text-gray-900 dark:text-white"
                    >
                        Cancel
                    </a>
                    <button
                        type="submit"
                        form="edit-seo-form"
                        class="inline-flex items-center justify-center gap-2 rounded-lg bg-[var(--accent)] px-4 py-2 text-sm font-medium text-white shadow-sm transition-all hover:bg-[var(--accent-hover)] focus:outline-none focus:ring-2 focus:ring-[var(--accent)]/50"
                    >
                        Save Settings
                    </button>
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

            <form id="edit-seo-form" method="POST" action="{{ route('admin.seo.update', $route->id) }}" class="space-y-6">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
                    <!-- Meta Cards -->
                    <div class="space-y-6 lg:col-span-6">
                        <section class="space-y-5 rounded-xl border border-gray-200 bg-white dark:border-gray-200 dark:border-white/10 dark:bg-[#0A0A0F] p-5 sm:p-6">
                            <div class="flex items-center justify-between border-b border-gray-200 dark:border-white/10 pb-4">
                                <h2 class="text-base font-medium tracking-[-0.01em] text-gray-900 dark:text-white">Basic Meta Tags</h2>
                                <span class="rounded-full border border-gray-200 bg-[#f5f6f6] dark:border-gray-200 dark:border-white/10 dark:bg-white/5 px-2.5 py-0.5 text-[11px] font-medium text-gray-500 dark:text-gray-400">
                                    SERP
                                </span>
                            </div>

                            <div>
                                <label for="meta_title" class="mb-2 block text-xs font-medium uppercase tracking-[0.04em] text-gray-500 dark:text-gray-400">
                                    Meta Title
                                </label>
                                <input
                                    id="meta_title"
                                    type="text"
                                    name="meta_title"
                                    value="{{ old('meta_title', $route->meta_title) }}"
                                    maxlength="70"
                                    class="w-full rounded-lg border border-gray-200 bg-[#f5f6f6] dark:border-gray-200 dark:border-white/10 dark:bg-white/5 px-3.5 py-2.5 text-sm text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500 transition-colors outline-none focus:border-[var(--accent)] focus:ring-2 focus:ring-[var(--accent)]/25"
                                />

                                <x-admin.copy-suggestions
                                    endpoint="admin.seo.meta-suggestions"
                                    target="[name='meta_title']"
                                    field="meta_title"
                                    :seo-route-id="$route->id"
                                    :fields="['meta_title', 'meta_description', 'meta_keywords']"
                                    label="Suggest meta titles with AI"
                                    busy-label="Weaving titles…"
                                    list-label="Suggested meta titles"
                                />
                            </div>

                            <div>
                                <label for="meta_keywords" class="mb-2 block text-xs font-medium uppercase tracking-[0.04em] text-gray-500 dark:text-gray-400">
                                    Meta Keywords
                                </label>
                                <input
                                    id="meta_keywords"
                                    type="text"
                                    name="meta_keywords"
                                    value="{{ old('meta_keywords', $route->meta_keywords) }}"
                                    class="w-full rounded-lg border border-gray-200 bg-[#f5f6f6] dark:border-gray-200 dark:border-white/10 dark:bg-white/5 px-3.5 py-2.5 text-sm text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500 transition-colors outline-none focus:border-[var(--accent)] focus:ring-2 focus:ring-[var(--accent)]/25"
                                />
                            </div>

                            <div>
                                <label for="meta_description" class="mb-2 block text-xs font-medium uppercase tracking-[0.04em] text-gray-500 dark:text-gray-400">
                                    Meta Description
                                </label>
                                <textarea
                                    id="meta_description"
                                    name="meta_description"
                                    rows="3"
                                    maxlength="300"
                                    class="w-full rounded-lg border border-gray-200 bg-[#f5f6f6] dark:border-gray-200 dark:border-white/10 dark:bg-white/5 px-3.5 py-2.5 text-sm leading-relaxed text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500 transition-colors outline-none focus:border-[var(--accent)] focus:ring-2 focus:ring-[var(--accent)]/25"
                                >{{ old('meta_description', $route->meta_description) }}</textarea>

                                <x-admin.copy-suggestions
                                    endpoint="admin.seo.meta-suggestions"
                                    target="[name='meta_description']"
                                    field="meta_description"
                                    :seo-route-id="$route->id"
                                    :fields="['meta_title', 'meta_description', 'meta_keywords']"
                                    label="Suggest meta descriptions with AI"
                                    busy-label="Weaving descriptions…"
                                    list-label="Suggested meta descriptions"
                                />
                            </div>
                        </section>
                    </div>

                    <div class="space-y-6 lg:col-span-6">
                        <!-- Social Cards -->
                        <section class="space-y-5 rounded-xl border border-gray-200 bg-white dark:border-gray-200 dark:border-white/10 dark:bg-[#0A0A0F] p-5 sm:p-6">
                            <div class="flex items-center justify-between border-b border-gray-200 dark:border-white/10 pb-4">
                                <h2 class="text-base font-medium tracking-[-0.01em] text-gray-900 dark:text-white">OpenGraph / Social</h2>
                                <span class="rounded-full border border-gray-200 bg-[#f5f6f6] dark:border-gray-200 dark:border-white/10 dark:bg-white/5 px-2.5 py-0.5 text-[11px] font-medium text-gray-500 dark:text-gray-400">
                                    Social
                                </span>
                            </div>

                            <div>
                                <label for="og_title" class="mb-2 block text-xs font-medium uppercase tracking-[0.04em] text-gray-500 dark:text-gray-400">
                                    OG Title
                                </label>
                                <input
                                    id="og_title"
                                    type="text"
                                    name="og_title"
                                    value="{{ old('og_title', $route->og_title) }}"
                                    class="w-full rounded-lg border border-gray-200 bg-[#f5f6f6] dark:border-gray-200 dark:border-white/10 dark:bg-white/5 px-3.5 py-2.5 text-sm text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500 transition-colors outline-none focus:border-[var(--accent)] focus:ring-2 focus:ring-[var(--accent)]/25"
                                />
                            </div>

                            <div>
                                <label for="og_image" class="mb-2 block text-xs font-medium uppercase tracking-[0.04em] text-gray-500 dark:text-gray-400">
                                    OG Image URL
                                </label>
                                <input
                                    id="og_image"
                                    type="text"
                                    name="og_image"
                                    value="{{ old('og_image', $route->og_image) }}"
                                    class="w-full rounded-lg border border-gray-200 bg-[#f5f6f6] dark:border-gray-200 dark:border-white/10 dark:bg-white/5 px-3.5 py-2.5 font-mono text-sm text-gray-700 dark:text-gray-300 placeholder-gray-400 dark:placeholder-gray-500 transition-colors outline-none focus:border-[var(--accent)] focus:ring-2 focus:ring-[var(--accent)]/25"
                                />
                            </div>
                        </section>

                        <!-- Advanced Card -->
                        <section class="space-y-5 rounded-xl border border-gray-200 bg-white dark:border-gray-200 dark:border-white/10 dark:bg-[#0A0A0F] p-5 sm:p-6">
                            <div class="flex items-center justify-between border-b border-gray-200 dark:border-white/10 pb-4">
                                <h2 class="text-base font-medium tracking-[-0.01em] text-gray-900 dark:text-white">Advanced Settings</h2>
                                <span class="rounded-full border border-gray-200 bg-[#f5f6f6] dark:border-gray-200 dark:border-white/10 dark:bg-white/5 px-2.5 py-0.5 text-[11px] font-medium text-gray-500 dark:text-gray-400">
                                    Crawler
                                </span>
                            </div>

                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                <div>
                                    <label for="changefreq" class="mb-2 block text-xs font-medium uppercase tracking-[0.04em] text-gray-500 dark:text-gray-400">
                                        Change Frequency
                                    </label>
                                    <select
                                        id="changefreq"
                                        name="changefreq"
                                        class="w-full rounded-lg border border-gray-200 bg-[#f5f6f6] dark:border-gray-200 dark:border-white/10 dark:bg-white/5 px-3.5 py-2.5 text-sm text-gray-900 dark:text-white transition-colors outline-none focus:border-[var(--accent)] focus:ring-2 focus:ring-[var(--accent)]/25"
                                    >
                                        @foreach (['always', 'hourly', 'daily', 'weekly', 'monthly', 'yearly', 'never'] as $f)
                                            <option
                                                value="{{ $f }}"
                                                {{ old('changefreq', $route->changefreq) === $f ? 'selected' : '' }}
                                            >
                                                {{ ucfirst($f) }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label for="priority" class="mb-2 block text-xs font-medium uppercase tracking-[0.04em] text-gray-500 dark:text-gray-400">
                                        Priority
                                    </label>
                                    <input
                                        id="priority"
                                        type="number"
                                        name="priority"
                                        step="0.1"
                                        min="0"
                                        max="1"
                                        value="{{ old('priority', $route->priority) }}"
                                        class="w-full rounded-lg border border-gray-200 bg-[#f5f6f6] dark:border-gray-200 dark:border-white/10 dark:bg-white/5 px-3.5 py-2.5 font-mono text-sm text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500 transition-colors outline-none focus:border-[var(--accent)] focus:ring-2 focus:ring-[var(--accent)]/25"
                                    />
                                </div>
                            </div>

                            <div class="rounded-lg border border-gray-200 bg-[#f5f6f6] dark:border-gray-200 dark:border-white/10 dark:bg-white/5 px-3.5 py-3">
                                <x-ui.checkbox name="no_index" value="1" :checked="old('no_index', $route->no_index)" label="No Index (Prevent search engine indexing)" />
                            </div>

                            <button
                                type="submit"
                                class="w-full rounded-lg bg-[var(--accent)] px-4 py-2.5 text-sm font-medium text-white shadow-sm transition-all hover:bg-[var(--accent-hover)] focus:outline-none focus:ring-2 focus:ring-[var(--accent)]/50"
                            >
                                Save Settings
                            </button>
                        </section>
                    </div>
                </div>
            </form>
        </div>
    </div>
</x-layouts::admin>
