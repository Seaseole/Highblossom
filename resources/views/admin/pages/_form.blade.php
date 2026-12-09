@php
    /** @var \App\Models\Page|null $page */
    $isEdit = $page !== null;
    $seo = $isEdit ? $page->getSeoMetadata() : null;
@endphp

<form
    action="{{ $action }}"
    method="POST"
    class="space-y-6"
>
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    @if ($errors->any())
        <div class="rounded-2xl border border-red-200 bg-red-50 p-4 text-sm text-red-700 dark:border-red-500/20 dark:bg-red-500/10 dark:text-red-300">
            <p class="font-medium">This page was not saved.</p>
            <ul class="mt-1 list-inside list-disc">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        {{-- Main column: identity and body --}}
        <div class="space-y-6 lg:col-span-2">
            <section class="space-y-5 rounded-3xl border border-gray-200 bg-white p-4 shadow-sm sm:p-6 dark:border-white/10 dark:bg-[#0A0A0F]">
                <div>
                    <label for="title" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">Title</label>
                    <input
                        id="title"
                        type="text"
                        name="title"
                        value="{{ old('title', $page?->title) }}"
                        required
                        class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm transition-all outline-none focus:ring-2 focus:ring-gray-900 dark:border-white/10 dark:bg-white/5 dark:focus:ring-white"
                    />
                </div>

                <div>
                    <label for="slug" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Slug
                        <span class="font-normal text-gray-400">— leave empty to derive it from the title</span>
                    </label>
                    <div class="flex items-center gap-2">
                        <span class="font-mono text-sm text-gray-400">{{ rtrim(config('app.url'), '/') }}/</span>
                        <input
                            id="slug"
                            type="text"
                            name="slug"
                            value="{{ old('slug', $page?->slug) }}"
                            placeholder="about-our-process"
                            class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-2.5 font-mono text-sm transition-all outline-none focus:ring-2 focus:ring-gray-900 dark:border-white/10 dark:bg-white/5 dark:focus:ring-white"
                        />
                    </div>
                </div>

                <div>
                    <span class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">Body</span>
                    <livewire:block-builder name="content" :value="$blocks" />
                </div>
            </section>
        </div>

        {{-- Sidebar: lifecycle and SEO --}}
        <div class="space-y-6">
            <section class="space-y-5 rounded-3xl border border-gray-200 bg-white p-4 shadow-sm sm:p-6 dark:border-white/10 dark:bg-[#0A0A0F]">
                <h2 class="text-sm font-semibold tracking-wider text-gray-500 uppercase">Publishing</h2>

                <div>
                    <label for="status" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">Status</label>
                    <select
                        id="status"
                        name="status"
                        class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm transition-all outline-none focus:ring-2 focus:ring-gray-900 dark:border-white/10 dark:bg-white/5 dark:focus:ring-white"
                    >
                        @foreach (\App\Models\Page::STATUSES as $status)
                            <option value="{{ $status }}" @selected(old('status', $page?->status ?? 'draft') === $status)>
                                {{ ucfirst($status) }}
                            </option>
                        @endforeach
                    </select>
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                        Only published pages answer on the public site. A future publish date schedules the page instead.
                    </p>
                </div>

                <div>
                    <label for="published_at" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">Publish at</label>
                    <input
                        id="published_at"
                        type="datetime-local"
                        name="published_at"
                        value="{{ old('published_at', $page?->published_at?->format('Y-m-d\TH:i')) }}"
                        class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm transition-all outline-none focus:ring-2 focus:ring-gray-900 dark:border-white/10 dark:bg-white/5 dark:focus:ring-white"
                    />
                </div>

                <div>
                    <label for="template" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">Template</label>
                    <select
                        id="template"
                        name="template"
                        class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm transition-all outline-none focus:ring-2 focus:ring-gray-900 dark:border-white/10 dark:bg-white/5 dark:focus:ring-white"
                    >
                        @foreach (\App\Models\Page::TEMPLATES as $template)
                            <option value="{{ $template }}" @selected(old('template', $page?->template ?? 'default') === $template)>
                                {{ match ($template) {
                                    'full-width' => 'Full width',
                                    'landing' => 'Landing',
                                    default => 'Default',
                                } }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </section>

            <section class="space-y-5 rounded-3xl border border-gray-200 bg-white p-4 shadow-sm sm:p-6 dark:border-white/10 dark:bg-[#0A0A0F]">
                <h2 class="text-sm font-semibold tracking-wider text-gray-500 uppercase">Search</h2>

                <div>
                    <label for="seo_meta_title" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">Meta title</label>
                    <input
                        id="seo_meta_title"
                        type="text"
                        name="seo_meta_title"
                        value="{{ old('seo_meta_title', $seo?->metaTitle) }}"
                        class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm transition-all outline-none focus:ring-2 focus:ring-gray-900 dark:border-white/10 dark:bg-white/5 dark:focus:ring-white"
                    />
                </div>

                <div>
                    <label for="seo_meta_description" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">Meta description</label>
                    <textarea
                        id="seo_meta_description"
                        name="seo_meta_description"
                        rows="3"
                        class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm transition-all outline-none focus:ring-2 focus:ring-gray-900 dark:border-white/10 dark:bg-white/5 dark:focus:ring-white"
                    >{{ old('seo_meta_description', $seo?->metaDescription) }}</textarea>
                </div>

                <label class="flex items-center gap-3 text-sm text-gray-700 dark:text-gray-300">
                    <input
                        type="checkbox"
                        name="seo_no_index"
                        value="1"
                        @checked(old('seo_no_index', $seo?->noIndex ?? false))
                        class="h-4 w-4 rounded border-gray-300 text-gray-900 focus:ring-gray-900 dark:border-white/20 dark:bg-white/5"
                    />
                    Hide this page from search engines
                </label>
            </section>

            <div class="flex flex-wrap items-center gap-3">
                <button
                    type="submit"
                    class="rounded-full bg-gray-900 px-6 py-2.5 text-sm font-medium text-white shadow-sm transition-all hover:bg-gray-800 active:scale-[0.98] dark:bg-white dark:text-gray-900 dark:hover:bg-gray-100"
                >
                    {{ $submitLabel }}
                </button>
                <a
                    href="{{ route('admin.pages.index') }}"
                    class="text-sm font-medium text-gray-500 transition-colors hover:text-gray-900 dark:text-gray-400 dark:hover:text-white"
                >
                    Cancel
                </a>
            </div>
        </div>
    </div>
</form>
