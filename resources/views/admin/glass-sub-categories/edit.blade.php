<x-layouts::admin title="Edit Glass Sub-Category">
    <div class="min-h-screen bg-[#f6f7f7] text-gray-900 dark:bg-transparent dark:text-gray-900 dark:text-white">
        <div class="mx-auto w-full max-w-[1440px] space-y-6 px-4 py-6 sm:px-6 sm:py-8 lg:px-8">
            <!-- Top Navigation / Breadcrumb Bar -->
            <div class="flex flex-col gap-4 border-b border-gray-200 dark:border-white/10 pb-6 sm:flex-row sm:items-center sm:justify-between">
                <div class="space-y-2">
                    <div class="flex items-center gap-2 text-xs font-medium tracking-[0.04em] text-gray-500 dark:text-gray-400">
                        <a
                            href="{{ route('admin.glass-sub-categories.index') }}"
                            class="inline-flex items-center gap-1.5 rounded-md px-2 py-1 text-gray-500 dark:text-gray-400 transition-colors hover:bg-gray-100 dark:hover:bg-white/10 hover:text-gray-900 dark:text-white"
                        >
                            <svg class="h-3.5 w-3.5" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5">
                                <path d="M10 12L6 8l4-4" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            Glass Sub-Categories
                        </a>
                        <span class="text-gray-400 dark:text-gray-500">/</span>
                        <span class="text-gray-700 dark:text-gray-300">Edit</span>
                        <span class="ml-1 inline-flex items-center rounded-full border border-gray-200 bg-[#f5f6f6] dark:border-gray-200 dark:border-white/10 dark:bg-white/5 px-2 py-0.5 font-mono text-[11px] text-gray-500 dark:text-gray-400">
                            #{{ $glassSubCategory->id }}
                        </span>
                    </div>

                    <div class="flex flex-wrap items-center gap-3">
                        <h1 class="text-[28px] font-semibold leading-[1.2] tracking-[-0.02em] text-gray-900 dark:text-white">
                            {{ $glassSubCategory->name ?: 'Edit Sub-Category' }}
                        </h1>
                        @if (old('is_active', $glassSubCategory->is_active))
                            <span class="inline-flex items-center gap-1.5 rounded-full border border-[#27a644]/30 bg-[#27a644]/10 px-2.5 py-0.5 text-xs font-medium text-[#27a644]">
                                <span class="h-1.5 w-1.5 rounded-full bg-[#27a644]"></span>
                                Active
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 rounded-full border border-[#34343a] bg-[#141516] px-2.5 py-0.5 text-xs font-medium text-gray-500 dark:text-gray-400">
                                <span class="h-1.5 w-1.5 rounded-full bg-[#62666d]"></span>
                                Inactive
                            </span>
                        @endif
                    </div>

                    <p class="text-sm leading-relaxed text-gray-500 dark:text-gray-400">
                        Modify sub-category details, parent glass type, and display order.
                    </p>
                </div>

                <div class="flex items-center gap-3">
                    <a
                        href="{{ route('admin.glass-sub-categories.index') }}"
                        class="inline-flex items-center justify-center rounded-lg border border-gray-200 bg-white dark:border-gray-200 dark:border-white/10 dark:bg-[#0A0A0F] px-3.5 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 transition-colors hover:border-gray-300 dark:hover:border-white/20 hover:bg-gray-100 dark:hover:bg-white/10 hover:text-gray-900 dark:text-white"
                    >
                        Cancel
                    </a>
                    <button
                        type="submit"
                        form="edit-glass-sub-category-form"
                        class="inline-flex items-center justify-center gap-2 rounded-lg bg-[var(--accent)] px-4 py-2 text-sm font-medium text-white shadow-sm transition-all hover:bg-[var(--accent-hover)] focus:outline-none focus:ring-2 focus:ring-[var(--accent)]/50"
                    >
                        Update Sub-Category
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

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
                <!-- Primary Content Column -->
                <div class="space-y-6 lg:col-span-8">
                    <form
                        id="edit-glass-sub-category-form"
                        action="{{ route('admin.glass-sub-categories.update', $glassSubCategory) }}"
                        method="POST"
                        class="rounded-xl border border-gray-200 bg-white dark:border-gray-200 dark:border-white/10 dark:bg-[#0A0A0F] p-5 sm:p-6"
                    >
                        @csrf
                        @method('PUT')

                        <div class="mb-6 flex items-center justify-between border-b border-gray-200 dark:border-white/10 pb-4">
                            <div>
                                <h2 class="text-base font-medium tracking-[-0.01em] text-gray-900 dark:text-white">Sub-Category Details</h2>
                                <p class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">Parent glass type, name, and URL slug.</p>
                            </div>
                            <span class="rounded-full border border-gray-200 bg-[#f5f6f6] dark:border-gray-200 dark:border-white/10 dark:bg-white/5 px-2.5 py-0.5 text-[11px] font-medium text-gray-500 dark:text-gray-400">
                                Content
                            </span>
                        </div>

                        <div class="space-y-5">
                            <div>
                                <label for="glass_type_id" class="mb-2 block text-xs font-medium uppercase tracking-[0.04em] text-gray-500 dark:text-gray-400">
                                    Glass Type <span class="text-[var(--accent)]">*</span>
                                </label>
                                <select
                                    id="glass_type_id"
                                    name="glass_type_id"
                                    required
                                    class="w-full rounded-lg border border-gray-200 bg-[#f5f6f6] dark:border-gray-200 dark:border-white/10 dark:bg-white/5 px-3.5 py-2.5 text-sm text-gray-900 dark:text-white transition-colors outline-none focus:border-[var(--accent)] focus:ring-2 focus:ring-[var(--accent)]/25"
                                >
                                    <option value="">Select a glass type…</option>
                                    @foreach ($glassTypes as $glassType)
                                        <option
                                            value="{{ $glassType->id }}"
                                            {{ old('glass_type_id', $glassSubCategory->glass_type_id) == $glassType->id ? 'selected' : '' }}
                                        >
                                            {{ $glassType->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label for="name" class="mb-2 block text-xs font-medium uppercase tracking-[0.04em] text-gray-500 dark:text-gray-400">
                                    Sub-Category Name <span class="text-[var(--accent)]">*</span>
                                </label>
                                <input
                                    id="name"
                                    type="text"
                                    name="name"
                                    value="{{ old('name', $glassSubCategory->name) }}"
                                    required
                                    class="w-full rounded-lg border border-gray-200 bg-[#f5f6f6] dark:border-gray-200 dark:border-white/10 dark:bg-white/5 px-3.5 py-2.5 text-sm text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500 transition-colors outline-none focus:border-[var(--accent)] focus:ring-2 focus:ring-[var(--accent)]/25"
                                />
                            </div>

                            <div>
                                <label for="slug" class="mb-2 block text-xs font-medium uppercase tracking-[0.04em] text-gray-500 dark:text-gray-400">
                                    URL Slug
                                </label>
                                <input
                                    id="slug"
                                    type="text"
                                    name="slug"
                                    value="{{ old('slug', $glassSubCategory->slug) }}"
                                    class="w-full rounded-lg border border-gray-200 bg-[#f5f6f6] dark:border-gray-200 dark:border-white/10 dark:bg-white/5 px-3.5 py-2.5 font-mono text-sm text-gray-700 dark:text-gray-300 placeholder-gray-400 dark:placeholder-gray-500 transition-colors outline-none focus:border-[var(--accent)] focus:ring-2 focus:ring-[var(--accent)]/25"
                                />
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Sidebar Column -->
                <div class="space-y-6 lg:col-span-4">
                    <section class="rounded-xl border border-gray-200 bg-white dark:border-gray-200 dark:border-white/10 dark:bg-[#0A0A0F] p-5 sm:p-6">
                        <div class="mb-5 flex items-center justify-between border-b border-gray-200 dark:border-white/10 pb-4">
                            <h2 class="text-base font-medium tracking-[-0.01em] text-gray-900 dark:text-white">Publishing</h2>
                            <span class="rounded-full border border-gray-200 bg-[#f5f6f6] dark:border-gray-200 dark:border-white/10 dark:bg-white/5 px-2.5 py-0.5 text-[11px] font-medium text-gray-500 dark:text-gray-400">
                                Config
                            </span>
                        </div>

                        <div class="space-y-5">
                            <div>
                                <x-admin.sort-order-field
                                    form="edit-glass-sub-category-form"
                                    module="glass-sub-categories"
                                    :scope="['glass_type_id' => $glassSubCategory->glass_type_id]"
                                    :scope-inputs="['glass_type_id' => 'glass_type_id']"
                                    :value="$glassSubCategory->sort_order"
                                    :current-id="$glassSubCategory->id"
                                />
                            </div>

                            <div class="rounded-lg border border-gray-200 bg-[#f5f6f6] dark:border-gray-200 dark:border-white/10 dark:bg-white/5 px-3.5 py-3">
                                <x-ui.checkbox form="edit-glass-sub-category-form" name="is_active" value="1" :checked="old('is_active', $glassSubCategory->is_active)" label="Active" />
                            </div>

                            <button
                                type="submit"
                                form="edit-glass-sub-category-form"
                                class="w-full rounded-lg bg-[var(--accent)] px-4 py-2.5 text-sm font-medium text-white shadow-sm transition-all hover:bg-[var(--accent-hover)] focus:outline-none focus:ring-2 focus:ring-[var(--accent)]/50"
                            >
                                Update Sub-Category
                            </button>
                        </div>
                    </section>

                    <section class="rounded-xl border border-gray-200 bg-white dark:border-gray-200 dark:border-white/10 dark:bg-[#0A0A0F] p-5 sm:p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="text-sm font-medium text-gray-900 dark:text-white">Danger Zone</h3>
                                <p class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">Permanently remove this sub-category.</p>
                            </div>
                            <form
                                action="{{ route('admin.glass-sub-categories.destroy', $glassSubCategory) }}"
                                method="POST"
                                onsubmit="return confirm('Are you sure?');"
                            >
                                @csrf
                                @method('DELETE')
                                <button
                                    type="submit"
                                    class="rounded-lg border border-red-500/30 bg-red-500/10 px-3 py-1.5 text-xs font-medium text-red-400 transition-colors hover:bg-red-500/20 hover:text-red-300"
                                >
                                    Delete Sub-Category
                                </button>
                            </form>
                        </div>
                    </section>
                </div>
            </div>
        </div>
    </div>
</x-layouts::admin>
