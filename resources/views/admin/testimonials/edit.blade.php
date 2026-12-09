<x-layouts::admin title="Edit Testimonial">
    <div class="min-h-screen bg-[#f6f7f7] text-gray-900 dark:bg-transparent dark:text-gray-900 dark:text-white">
        <div class="mx-auto w-full max-w-[1440px] space-y-6 px-4 py-6 sm:px-6 sm:py-8 lg:px-8">
            <!-- Top Navigation / Breadcrumb Bar -->
            <div class="flex flex-col gap-4 border-b border-gray-200 dark:border-white/10 pb-6 sm:flex-row sm:items-center sm:justify-between">
                <div class="space-y-2">
                    <div class="flex items-center gap-2 text-xs font-medium tracking-[0.04em] text-gray-500 dark:text-gray-400">
                        <a
                            href="{{ route('admin.testimonials.index') }}"
                            class="inline-flex items-center gap-1.5 rounded-md px-2 py-1 text-gray-500 dark:text-gray-400 transition-colors hover:bg-gray-100 dark:hover:bg-white/10 hover:text-gray-900 dark:text-white"
                        >
                            <svg class="h-3.5 w-3.5" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5">
                                <path d="M10 12L6 8l4-4" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            Testimonials
                        </a>
                        <span class="text-gray-400 dark:text-gray-500">/</span>
                        <span class="text-gray-700 dark:text-gray-300">Edit</span>
                        <span class="ml-1 inline-flex items-center rounded-full border border-gray-200 bg-[#f5f6f6] dark:border-gray-200 dark:border-white/10 dark:bg-white/5 px-2 py-0.5 font-mono text-[11px] text-gray-500 dark:text-gray-400">
                            #{{ $testimonial->id }}
                        </span>
                    </div>

                    <div class="flex flex-wrap items-center gap-3">
                        <h1 class="text-[28px] font-semibold leading-[1.2] tracking-[-0.02em] text-gray-900 dark:text-white">
                            {{ $testimonial->name ?: 'Edit Testimonial' }}
                        </h1>
                        @if (old('is_published', $testimonial->is_published))
                            <span class="inline-flex items-center gap-1.5 rounded-full border border-[#27a644]/30 bg-[#27a644]/10 px-2.5 py-0.5 text-xs font-medium text-[#27a644]">
                                <span class="h-1.5 w-1.5 rounded-full bg-[#27a644]"></span>
                                Published
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 rounded-full border border-[#34343a] bg-[#141516] px-2.5 py-0.5 text-xs font-medium text-gray-500 dark:text-gray-400">
                                <span class="h-1.5 w-1.5 rounded-full bg-[#62666d]"></span>
                                Draft
                            </span>
                        @endif
                    </div>

                    <p class="text-sm leading-relaxed text-gray-500 dark:text-gray-400">
                        Update customer testimonial content, rating, and publishing status.
                    </p>
                </div>

                <div class="flex items-center gap-3">
                    <a
                        href="{{ route('admin.testimonials.index') }}"
                        class="inline-flex items-center justify-center rounded-lg border border-gray-200 bg-white dark:border-gray-200 dark:border-white/10 dark:bg-[#0A0A0F] px-3.5 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 transition-colors hover:border-gray-300 dark:hover:border-white/20 hover:bg-gray-100 dark:hover:bg-white/10 hover:text-gray-900 dark:text-white"
                    >
                        Cancel
                    </a>
                    <button
                        type="submit"
                        form="edit-testimonial-form"
                        class="inline-flex items-center justify-center gap-2 rounded-lg bg-[var(--accent)] px-4 py-2 text-sm font-medium text-white shadow-sm transition-all hover:bg-[var(--accent-hover)] focus:outline-none focus:ring-2 focus:ring-[var(--accent)]/50"
                    >
                        Update Testimonial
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
                id="edit-testimonial-form"
                method="POST"
                action="{{ route('admin.testimonials.update', $testimonial) }}"
                class="grid grid-cols-1 gap-6 lg:grid-cols-12"
            >
                @csrf
                @method('PUT')

                <!-- Primary Content Column -->
                <div class="space-y-6 lg:col-span-8">
                    <section class="rounded-xl border border-gray-200 bg-white dark:border-gray-200 dark:border-white/10 dark:bg-[#0A0A0F] p-5 sm:p-6">
                        <div class="mb-6 flex items-center justify-between border-b border-gray-200 dark:border-white/10 pb-4">
                            <div>
                                <h2 class="text-base font-medium tracking-[-0.01em] text-gray-900 dark:text-white">Testimonial Details</h2>
                                <p class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">Author information and quote content.</p>
                            </div>
                            <span class="rounded-full border border-gray-200 bg-[#f5f6f6] dark:border-gray-200 dark:border-white/10 dark:bg-white/5 px-2.5 py-0.5 text-[11px] font-medium text-gray-500 dark:text-gray-400">
                                Content
                            </span>
                        </div>

                        <div class="space-y-5">
                            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                                <div>
                                    <label for="name" class="mb-2 block text-xs font-medium uppercase tracking-[0.04em] text-gray-500 dark:text-gray-400">
                                        Name <span class="text-[var(--accent)]">*</span>
                                    </label>
                                    <input
                                        type="text"
                                        name="name"
                                        id="name"
                                        value="{{ old('name', $testimonial->name) }}"
                                        required
                                        placeholder="Customer name"
                                        class="w-full rounded-lg border border-gray-200 bg-[#f5f6f6] dark:border-gray-200 dark:border-white/10 dark:bg-white/5 px-3.5 py-2.5 text-sm text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500 transition-colors outline-none focus:border-[var(--accent)] focus:ring-2 focus:ring-[var(--accent)]/25"
                                    />
                                </div>

                                <div>
                                    <label for="role" class="mb-2 block text-xs font-medium uppercase tracking-[0.04em] text-gray-500 dark:text-gray-400">
                                        Role (Optional)
                                    </label>
                                    <input
                                        type="text"
                                        name="role"
                                        id="role"
                                        value="{{ old('role', $testimonial->role) }}"
                                        placeholder="e.g. CEO, Customer"
                                        class="w-full rounded-lg border border-gray-200 bg-[#f5f6f6] dark:border-gray-200 dark:border-white/10 dark:bg-white/5 px-3.5 py-2.5 text-sm text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500 transition-colors outline-none focus:border-[var(--accent)] focus:ring-2 focus:ring-[var(--accent)]/25"
                                    />
                                </div>
                            </div>

                            <div>
                                <label for="content" class="mb-2 block text-xs font-medium uppercase tracking-[0.04em] text-gray-500 dark:text-gray-400">
                                    Content <span class="text-[var(--accent)]">*</span>
                                </label>
                                <textarea
                                    name="content"
                                    id="content"
                                    rows="5"
                                    required
                                    placeholder="Customer testimonial"
                                    class="w-full rounded-lg border border-gray-200 bg-[#f5f6f6] dark:border-gray-200 dark:border-white/10 dark:bg-white/5 px-3.5 py-2.5 text-sm leading-relaxed text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500 transition-colors outline-none focus:border-[var(--accent)] focus:ring-2 focus:ring-[var(--accent)]/25"
                                >{{ old('content', $testimonial->content) }}</textarea>
                            </div>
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
                                <label for="rating" class="mb-2 block text-xs font-medium uppercase tracking-[0.04em] text-gray-500 dark:text-gray-400">
                                    Rating
                                </label>
                                <select
                                    name="rating"
                                    id="rating"
                                    class="w-full rounded-lg border border-gray-200 bg-[#f5f6f6] dark:border-gray-200 dark:border-white/10 dark:bg-white/5 px-3.5 py-2.5 text-sm text-gray-900 dark:text-white transition-colors outline-none focus:border-[var(--accent)] focus:ring-2 focus:ring-[var(--accent)]/25"
                                >
                                    @for ($i = 5; $i >= 1; $i--)
                                        <option value="{{ $i }}" {{ old('rating', $testimonial->rating) == $i ? 'selected' : '' }}>
                                            {{ $i }} Stars
                                        </option>
                                    @endfor
                                </select>
                            </div>

                            <div>
                                <x-admin.sort-order-field
                                    module="testimonials"
                                    :value="$testimonial->sort_order"
                                    :current-id="$testimonial->id"
                                />
                            </div>

                            <div class="flex flex-wrap items-center gap-6 rounded-lg border border-gray-200 bg-[#f5f6f6] dark:border-gray-200 dark:border-white/10 dark:bg-white/5 px-3.5 py-3">
                                <x-ui.checkbox name="is_featured" value="1" :checked="old('is_featured', $testimonial->is_featured)" label="Featured" />
                                <x-ui.checkbox name="is_published" value="1" :checked="old('is_published', $testimonial->is_published)" label="Published" />
                            </div>

                            <button
                                type="submit"
                                class="w-full rounded-lg bg-[var(--accent)] px-4 py-2.5 text-sm font-medium text-white shadow-sm transition-all hover:bg-[var(--accent-hover)] focus:outline-none focus:ring-2 focus:ring-[var(--accent)]/50"
                            >
                                Update Testimonial
                            </button>
                        </div>
                    </section>
                </div>
            </form>
        </div>
    </div>
</x-layouts::admin>
