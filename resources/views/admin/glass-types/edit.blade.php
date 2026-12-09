<x-layouts::admin title="Edit Glass Type">
    @php
        $field = 'w-full rounded-lg border border-gray-200 bg-[#f5f6f6] dark:border-gray-200 dark:border-white/10 dark:bg-white/5 px-3.5 py-2.5 text-sm text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500 transition-colors outline-none focus:border-[var(--accent)] focus:ring-2 focus:ring-[var(--accent)]/25';
    @endphp

    <div
        class="min-h-screen bg-[#f6f7f7] text-gray-900 dark:bg-transparent dark:text-gray-900 dark:text-white"
        x-data="subCategories('{{ url('admin/glass-sub-categories') }}', {{ $glassType->id }}, {{ $glassSubCategories->count() }}, {{ $nextSortOrder }})"
    >
        <div class="mx-auto w-full max-w-[1440px] space-y-6 px-4 py-6 sm:px-6 sm:py-8 lg:px-8">
            <!-- Top Navigation / Breadcrumb Bar -->
            <div class="flex flex-col gap-4 border-b border-gray-200 dark:border-white/10 pb-6 sm:flex-row sm:items-center sm:justify-between">
                <div class="space-y-2">
                    <div class="flex items-center gap-2 text-xs font-medium tracking-[0.04em] text-gray-500 dark:text-gray-400">
                        <a
                            href="{{ route('admin.glass-types.index') }}"
                            class="inline-flex items-center gap-1.5 rounded-md px-2 py-1 text-gray-500 dark:text-gray-400 transition-colors hover:bg-gray-100 dark:hover:bg-white/10 hover:text-gray-900 dark:text-white"
                        >
                            <svg class="h-3.5 w-3.5" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5">
                                <path d="M10 12L6 8l4-4" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            Glass Types
                        </a>
                        <span class="text-gray-400 dark:text-gray-500">/</span>
                        <span class="text-gray-700 dark:text-gray-300">Edit</span>
                        <span class="ml-1 inline-flex items-center rounded-full border border-gray-200 bg-[#f5f6f6] dark:border-gray-200 dark:border-white/10 dark:bg-white/5 px-2 py-0.5 font-mono text-[11px] text-gray-500 dark:text-gray-400">
                            #{{ $glassType->id }}
                        </span>
                    </div>

                    <div class="flex flex-wrap items-center gap-3">
                        <h1 class="text-[28px] font-semibold leading-[1.2] tracking-[-0.02em] text-gray-900 dark:text-white">
                            {{ $glassType->name ?: 'Edit Glass Type' }}
                        </h1>
                        @if (old('is_active', $glassType->is_active))
                            <span class="inline-flex items-center gap-1.5 rounded-full border border-[#27a644]/30 bg-[#27a644]/10 px-2.5 py-0.5 text-xs font-medium text-[#27a644]">
                                <span class="h-1.5 w-1.5 rounded-full bg-[#27a644]"></span>
                                Visible
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 rounded-full border border-[#34343a] bg-[#141516] px-2.5 py-0.5 text-xs font-medium text-gray-500 dark:text-gray-400">
                                <span class="h-1.5 w-1.5 rounded-full bg-[#62666d]"></span>
                                Hidden
                            </span>
                        @endif
                    </div>

                    <p class="text-sm leading-relaxed text-gray-500 dark:text-gray-400">
                        Modify the glass variant details and manage its sub-categories.
                    </p>
                </div>

                <div class="flex items-center gap-3">
                    <a
                        href="{{ route('admin.glass-types.index') }}"
                        class="inline-flex items-center justify-center rounded-lg border border-gray-200 bg-white dark:border-gray-200 dark:border-white/10 dark:bg-[#0A0A0F] px-3.5 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 transition-colors hover:border-gray-300 dark:hover:border-white/20 hover:bg-gray-100 dark:hover:bg-white/10 hover:text-gray-900 dark:text-white"
                    >
                        Cancel
                    </a>
                    <button
                        type="submit"
                        form="edit-glass-type-form"
                        class="inline-flex items-center justify-center gap-2 rounded-lg bg-[var(--accent)] px-4 py-2 text-sm font-medium text-white shadow-sm transition-all hover:bg-[var(--accent-hover)] focus:outline-none focus:ring-2 focus:ring-[var(--accent)]/50"
                    >
                        Update Glass Type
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

            <form
                id="edit-glass-type-form"
                method="POST"
                action="{{ route('admin.glass-types.update', $glassType) }}"
                class="grid grid-cols-1 gap-6 lg:grid-cols-12"
            >
                @csrf
                @method('PUT')

                <!-- Primary Content Column -->
                <div class="space-y-6 lg:col-span-8">
                    <section class="rounded-xl border border-gray-200 bg-white dark:border-gray-200 dark:border-white/10 dark:bg-[#0A0A0F] p-5 sm:p-6">
                        <div class="mb-6 flex items-center justify-between border-b border-gray-200 dark:border-white/10 pb-4">
                            <div>
                                <h2 class="text-base font-medium tracking-[-0.01em] text-gray-900 dark:text-white">Glass Type Details</h2>
                                <p class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">Display name for this glass category.</p>
                            </div>
                            <span class="rounded-full border border-gray-200 bg-[#f5f6f6] dark:border-gray-200 dark:border-white/10 dark:bg-white/5 px-2.5 py-0.5 text-[11px] font-medium text-gray-500 dark:text-gray-400">
                                Content
                            </span>
                        </div>

                        <div>
                            <label for="name" class="mb-2 block text-xs font-medium uppercase tracking-[0.04em] text-gray-500 dark:text-gray-400">
                                Name <span class="text-[var(--accent)]">*</span>
                            </label>
                            <input
                                id="name"
                                type="text"
                                name="name"
                                value="{{ old('name', $glassType->name) }}"
                                required
                                class="{{ $field }}"
                            />
                        </div>
                    </section>

                    <!-- Sub-Categories Management -->
                    <section class="overflow-hidden rounded-xl border border-gray-200 bg-white dark:border-gray-200 dark:border-white/10 dark:bg-[#0A0A0F]">
                        <div class="flex items-center justify-between border-b border-gray-200 dark:border-white/10 px-5 py-4 sm:px-6">
                            <div>
                                <h3 class="text-base font-medium tracking-[-0.01em] text-gray-900 dark:text-white">Sub-Categories</h3>
                                <p class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">Manage variants under this glass type.</p>
                            </div>
                            <button
                                type="button"
                                x-on:click="openCreate()"
                                class="inline-flex items-center gap-1.5 rounded-lg bg-[var(--accent)] px-3 py-1.5 text-xs font-medium text-white transition-colors hover:bg-[var(--accent-hover)]"
                            >
                                + Add Sub-Category
                            </button>
                        </div>

                        <div id="sub-category-list" class="space-y-3 p-5 sm:p-6">
                            @foreach ($glassSubCategories as $subCategory)
                                <div
                                    data-sub-category
                                    data-id="{{ $subCategory->id }}"
                                    data-name="{{ $subCategory->name }}"
                                    data-slug="{{ $subCategory->slug }}"
                                    data-sort-order="{{ $subCategory->sort_order }}"
                                    data-active="{{ $subCategory->is_active ? '1' : '0' }}"
                                    class="flex items-center justify-between gap-4 rounded-lg border border-gray-200 bg-[#f5f6f6] dark:border-gray-200 dark:border-white/10 dark:bg-white/5 p-3.5"
                                >
                                    <div class="min-w-0">
                                        <span class="block truncate text-sm font-medium text-gray-900 dark:text-white" data-row-name>{{ $subCategory->name }}</span>
                                        <span class="mt-0.5 block font-mono text-xs text-gray-500 dark:text-gray-400" data-row-slug>{{ $subCategory->slug }}</span>
                                    </div>
                                    <div class="flex shrink-0 items-center gap-2">
                                        <span
                                            data-row-inactive
                                            @class([
                                                'rounded-full border border-[#34343a] bg-[#191a1b] px-2.5 py-0.5 text-xs font-medium text-gray-500 dark:text-gray-400' => ! $subCategory->is_active,
                                                'hidden' => $subCategory->is_active,
                                            ])
                                        >Inactive</span>
                                        <x-admin.row-action icon="pencil" x-on:click="openEdit($el.closest('[data-sub-category]'))">Edit</x-admin.row-action>
                                        <x-admin.row-action tone="danger" icon="trash" x-on:click="remove($el.closest('[data-sub-category]'))">Delete</x-admin.row-action>
                                    </div>
                                </div>
                            @endforeach

                            <p
                                x-show="count === 0"
                                x-cloak
                                class="py-4 text-center text-sm text-gray-500 dark:text-gray-400"
                            >
                                No sub-categories added.
                            </p>

                            <template id="sub-category-row-template">
                                <div
                                    data-sub-category
                                    class="flex items-center justify-between gap-4 rounded-lg border border-gray-200 bg-[#f5f6f6] dark:border-gray-200 dark:border-white/10 dark:bg-white/5 p-3.5"
                                >
                                    <div class="min-w-0">
                                        <span class="block truncate text-sm font-medium text-gray-900 dark:text-white" data-row-name></span>
                                        <span class="mt-0.5 block font-mono text-xs text-gray-500 dark:text-gray-400" data-row-slug></span>
                                    </div>
                                    <div class="flex shrink-0 items-center gap-2">
                                        <span class="hidden rounded-full border border-[#34343a] bg-[#191a1b] px-2.5 py-0.5 text-xs font-medium text-gray-500 dark:text-gray-400" data-row-inactive>Inactive</span>
                                        <x-admin.row-action icon="pencil" x-on:click="openEdit($el.closest('[data-sub-category]'))">Edit</x-admin.row-action>
                                        <x-admin.row-action tone="danger" icon="trash" x-on:click="remove($el.closest('[data-sub-category]'))">Delete</x-admin.row-action>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </section>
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
                                    module="glass-types"
                                    :value="$glassType->sort_order"
                                    :current-id="$glassType->id"
                                />
                            </div>

                            <div class="rounded-lg border border-gray-200 bg-[#f5f6f6] dark:border-gray-200 dark:border-white/10 dark:bg-white/5 px-3.5 py-3">
                                <x-ui.checkbox name="is_active" value="1" :checked="old('is_active', $glassType->is_active)" label="Visible" />
                            </div>

                            <button
                                type="submit"
                                class="w-full rounded-lg bg-[var(--accent)] px-4 py-2.5 text-sm font-medium text-white shadow-sm transition-all hover:bg-[var(--accent-hover)] focus:outline-none focus:ring-2 focus:ring-[var(--accent)]/50"
                            >
                                Update Glass Type
                            </button>
                        </div>
                    </section>
                </div>
            </form>

            {{-- Shared modal for both creating and editing a sub-category. --}}
            <div
                x-show="isOpen"
                x-cloak
                x-on:keydown.escape.window="close()"
                x-on:keydown.tab.window="trap($event)"
                class="fixed inset-0 z-[100]"
                role="dialog"
                aria-modal="true"
            >
                <div class="fixed inset-0 bg-[#010102]/80 backdrop-blur-sm" x-on:click="close()" aria-hidden="true"></div>

                <div class="fixed inset-0 z-[101] overflow-y-auto">
                    <div class="flex min-h-full items-center justify-center p-4">
                        <div
                            x-ref="dialog"
                            x-show="isOpen"
                            x-transition:enter="transition duration-300 ease-out"
                            x-transition:enter-start="translate-y-4 scale-95 opacity-0"
                            x-transition:enter-end="translate-y-0 scale-100 opacity-100"
                            class="w-full max-w-md rounded-xl border border-gray-200 bg-white dark:border-gray-200 dark:border-white/10 dark:bg-[#0A0A0F] p-6 shadow-2xl"
                        >
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white" x-text="title"></h3>
                            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                Sub-category of <span class="font-medium text-gray-700 dark:text-gray-300">{{ $glassType->name }}</span>. The URL slug is generated from the name unless you edit it.
                            </p>

                            <label class="mt-5 mb-2 block text-xs font-medium uppercase tracking-[0.04em] text-gray-500 dark:text-gray-400">Name</label>
                            <input
                                x-ref="input"
                                type="text"
                                x-model="name"
                                maxlength="255"
                                x-on:input="autoSlug()"
                                class="{{ $field }}"
                            />

                            <label class="mt-4 mb-2 block text-xs font-medium uppercase tracking-[0.04em] text-gray-500 dark:text-gray-400">URL Slug</label>
                            <input
                                type="text"
                                x-model="slug"
                                maxlength="255"
                                x-on:input="slugEdited = true"
                                class="{{ $field }} font-mono"
                            />

                            <div class="mt-4 grid grid-cols-2 items-end gap-4">
                                <div>
                                    <label class="mb-2 block text-xs font-medium uppercase tracking-[0.04em] text-gray-500 dark:text-gray-400">Sort Order</label>
                                    <input
                                        type="number"
                                        min="1"
                                        step="1"
                                        x-model.number="sortOrder"
                                        class="{{ $field }}"
                                    />
                                    <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">
                                        Next free number for this glass type is
                                        <span x-text="nextSortOrder"></span>. Leave blank to take it automatically.
                                    </p>
                                </div>
                                <label class="flex min-h-[42px] cursor-pointer items-center gap-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                                    <input type="checkbox" x-model="isActive" class="size-4 rounded border-[#34343a] bg-[#141516]" />
                                    Active
                                </label>
                            </div>

                            <div x-show="errors.length" x-cloak class="mt-3 space-y-1" role="alert">
                                <template x-for="message in errors" :key="message">
                                    <p class="text-sm font-medium text-red-400" x-text="message"></p>
                                </template>
                            </div>

                            <div class="mt-6 flex justify-end gap-3">
                                <button
                                    type="button"
                                    x-on:click="close()"
                                    class="rounded-lg border border-gray-200 bg-[#f5f6f6] dark:border-gray-200 dark:border-white/10 dark:bg-white/5 px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 transition-colors hover:border-gray-300 dark:hover:border-white/20 hover:text-gray-900 dark:text-white"
                                >
                                    Cancel
                                </button>
                                <button
                                    type="button"
                                    x-on:click="save()"
                                    :disabled="saving || ! name.trim()"
                                    class="rounded-lg bg-[var(--accent)] px-5 py-2 text-sm font-medium text-white transition-all hover:bg-[var(--accent-hover)] disabled:opacity-50"
                                >
                                    <span x-show="! saving" x-text="isCreate ? 'Add' : 'Save'"></span>
                                    <span x-show="saving" x-cloak>Saving…</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts::admin>
