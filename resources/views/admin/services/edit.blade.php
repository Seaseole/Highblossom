<x-layouts::admin title="Edit Service">
    <div class="min-h-screen bg-[#f6f7f7] text-gray-900 dark:bg-transparent dark:text-gray-900 dark:text-white">
        <div class="mx-auto w-full max-w-[1440px] space-y-6 px-4 py-6 sm:px-6 sm:py-8 lg:px-8">
            <!-- Top Navigation / Breadcrumb Bar -->
            <div class="flex flex-col gap-4 border-b border-gray-200 dark:border-white/10 pb-6 sm:flex-row sm:items-center sm:justify-between">
                <div class="space-y-2">
                    <div class="flex items-center gap-2 text-xs font-medium tracking-[0.04em] text-gray-500 dark:text-gray-400">
                        <a
                            href="{{ route('admin.services.index') }}"
                            class="inline-flex items-center gap-1.5 rounded-md px-2 py-1 text-gray-500 dark:text-gray-400 transition-colors hover:bg-gray-100 dark:hover:bg-white/10 hover:text-gray-900 dark:text-white"
                        >
                            <svg class="h-3.5 w-3.5" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5">
                                <path d="M10 12L6 8l4-4" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            Services
                        </a>
                        <span class="text-gray-400 dark:text-gray-500">/</span>
                        <span class="text-gray-700 dark:text-gray-300">Edit</span>
                        <span class="ml-1 inline-flex items-center rounded-full border border-gray-200 bg-[#f5f6f6] dark:border-gray-200 dark:border-white/10 dark:bg-white/5 px-2 py-0.5 font-mono text-[11px] text-gray-500 dark:text-gray-400">
                            #{{ $service->id }}
                        </span>
                    </div>

                    <div class="flex flex-wrap items-center gap-3">
                        <h1 class="text-[28px] font-semibold leading-[1.2] tracking-[-0.02em] text-gray-900 dark:text-white">
                            {{ $service->title ?: 'Edit Service' }}
                        </h1>
                        @if (old('is_active', $service->is_active))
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
                        Configure automotive glass service details, technical specifications, and visibility.
                    </p>
                </div>

                <div class="flex items-center gap-3">
                    <a
                        href="{{ route('admin.services.index') }}"
                        class="inline-flex items-center justify-center rounded-lg border border-gray-200 bg-white dark:border-gray-200 dark:border-white/10 dark:bg-[#0A0A0F] px-3.5 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 transition-colors hover:border-gray-300 dark:hover:border-white/20 hover:bg-gray-100 dark:hover:bg-white/10 hover:text-gray-900 dark:text-white"
                    >
                        Cancel
                    </a>
                    <button
                        type="submit"
                        form="edit-service-form"
                        class="inline-flex items-center justify-center gap-2 rounded-lg bg-[var(--accent)] px-4 py-2 text-sm font-medium text-white shadow-sm transition-all hover:bg-[var(--accent-hover)] focus:outline-none focus:ring-2 focus:ring-[var(--accent)]/50"
                    >
                        Update Service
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
                id="edit-service-form"
                method="POST"
                action="{{ route('admin.services.update', $service) }}"
                enctype="multipart/form-data"
                class="grid grid-cols-1 gap-6 lg:grid-cols-12"
            >
                @csrf
                @method('PUT')

                <!-- Primary Content Column -->
                <div class="space-y-6 lg:col-span-8">
                    <!-- Core Details Panel -->
                    <section class="rounded-xl border border-gray-200 bg-white dark:border-gray-200 dark:border-white/10 dark:bg-[#0A0A0F] p-5 sm:p-6">
                        <div class="mb-6 flex items-center justify-between border-b border-gray-200 dark:border-white/10 pb-4">
                            <div>
                                <h2 class="text-base font-medium tracking-[-0.01em] text-gray-900 dark:text-white">Service Details</h2>
                                <p class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">Primary title, summary, and full customer-facing description.</p>
                            </div>
                            <span class="rounded-full border border-gray-200 bg-[#f5f6f6] dark:border-gray-200 dark:border-white/10 dark:bg-white/5 px-2.5 py-0.5 text-[11px] font-medium text-gray-500 dark:text-gray-400">
                                Content
                            </span>
                        </div>

                        <div class="space-y-5">
                            <div>
                                <label for="title" class="mb-2 block text-xs font-medium uppercase tracking-[0.04em] text-gray-500 dark:text-gray-400">
                                    Title <span class="text-[#5e6ad2]">*</span>
                                </label>
                                <input
                                    id="title"
                                    type="text"
                                    name="title"
                                    value="{{ old('title', $service->title) }}"
                                    required
                                    placeholder="e.g., Windshield Replacement"
                                    class="w-full rounded-lg border border-gray-200 bg-[#f5f6f6] dark:border-gray-200 dark:border-white/10 dark:bg-white/5 px-3.5 py-2.5 text-sm text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500 transition-colors outline-none focus:border-[#5e6ad2] focus:ring-2 focus:ring-[#5e6ad2]/25"
                                />
                            </div>

                            <div>
                                <label for="short_description" class="mb-2 block text-xs font-medium uppercase tracking-[0.04em] text-gray-500 dark:text-gray-400">
                                    Summary <span class="text-[#5e6ad2]">*</span>
                                </label>
                                <textarea
                                    id="short_description"
                                    name="short_description"
                                    rows="2"
                                    required
                                    placeholder="Concise one-line overview shown on service cards..."
                                    class="w-full rounded-lg border border-gray-200 bg-[#f5f6f6] dark:border-gray-200 dark:border-white/10 dark:bg-white/5 px-3.5 py-2.5 text-sm leading-relaxed text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500 transition-colors outline-none focus:border-[#5e6ad2] focus:ring-2 focus:ring-[#5e6ad2]/25"
                                >{{ old('short_description', $service->short_description) }}</textarea>
                            </div>

                            <div>
                                <label for="full_description" class="mb-2 block text-xs font-medium uppercase tracking-[0.04em] text-gray-500 dark:text-gray-400">
                                    Detailed Description
                                </label>
                                <textarea
                                    id="full_description"
                                    name="full_description"
                                    rows="6"
                                    placeholder="Full service breakdown, process, and warranty notes..."
                                    class="w-full rounded-lg border border-gray-200 bg-[#f5f6f6] dark:border-gray-200 dark:border-white/10 dark:bg-white/5 px-3.5 py-2.5 text-sm leading-relaxed text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500 transition-colors outline-none focus:border-[#5e6ad2] focus:ring-2 focus:ring-[#5e6ad2]/25"
                                >{{ old('full_description', $service->full_description) }}</textarea>
                            </div>
                        </div>
                    </section>

                    <!-- Technical Specifications Panel -->
                    <section class="rounded-xl border border-gray-200 bg-white dark:border-gray-200 dark:border-white/10 dark:bg-[#0A0A0F] p-5 sm:p-6">
                        <div class="mb-5 flex items-center justify-between border-b border-gray-200 dark:border-white/10 pb-4">
                            <div>
                                <h2 class="text-base font-medium tracking-[-0.01em] text-gray-900 dark:text-white">Technical Features</h2>
                                <p class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">Enter one feature or specification per line.</p>
                            </div>
                            <span class="rounded-full border border-gray-200 bg-[#f5f6f6] dark:border-gray-200 dark:border-white/10 dark:bg-white/5 px-2.5 py-0.5 font-mono text-[11px] text-gray-500 dark:text-gray-400">
                                list[]
                            </span>
                        </div>

                        <div>
                            <label for="features" class="sr-only">Technical Features</label>
                            <textarea
                                id="features"
                                name="features"
                                rows="5"
                                placeholder="OEM-grade laminated glass&#10;ADAS camera recalibration&#10;Lifetime workmanship warranty"
                                class="w-full rounded-lg border border-gray-200 bg-[#f5f6f6] dark:border-gray-200 dark:border-white/10 dark:bg-white/5 px-3.5 py-3 font-mono text-[13px] leading-relaxed text-gray-700 dark:text-gray-300 placeholder-gray-400 dark:placeholder-gray-500 transition-colors outline-none focus:border-[#5e6ad2] focus:ring-2 focus:ring-[#5e6ad2]/25"
                            >{{ old('features', is_array($service->features) ? implode("\n", $service->features) : '') }}</textarea>
                        </div>
                    </section>
                </div>

                <!-- Sidebar Column -->
                <div class="space-y-6 lg:col-span-4">
                    <!-- Visuals Panel -->
                    <section class="rounded-xl border border-gray-200 bg-white dark:border-gray-200 dark:border-white/10 dark:bg-[#0A0A0F] p-5 sm:p-6">
                        <div class="mb-5 flex items-center justify-between border-b border-gray-200 dark:border-white/10 pb-4">
                            <h2 class="text-base font-medium tracking-[-0.01em] text-gray-900 dark:text-white">Media</h2>
                            <span class="rounded-full border border-gray-200 bg-[#f5f6f6] dark:border-gray-200 dark:border-white/10 dark:bg-white/5 px-2.5 py-0.5 text-[11px] font-medium text-gray-500 dark:text-gray-400">
                                4:3
                            </span>
                        </div>

                        @php
                            $currentImagePath = $service->image_path !== 'placeholder.gif' ? $service->image_path : null;
                        @endphp

                        <x-ui.image-field
                            name="image_path"
                            remove-name="remove_image"
                            label="Project Image"
                            folder="services"
                            :existing-path="$currentImagePath"
                            :deleteable="true"
                            hint="Recommended: 800x600 (4:3), max 2MB"
                        />
                    </section>

                    <!-- Publishing & Order Panel -->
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
                                    module="services"
                                    :value="$service->sort_order"
                                    :current-id="$service->id"
                                />
                            </div>

                            <div class="rounded-lg border border-gray-200 bg-[#f5f6f6] dark:border-gray-200 dark:border-white/10 dark:bg-white/5 px-3.5 py-3">
                                <x-ui.checkbox name="is_active" value="1" :checked="old('is_active', $service->is_active)" label="Visible" />
                            </div>

                            <button
                                type="submit"
                                class="w-full rounded-lg bg-[var(--accent)] px-4 py-2.5 text-sm font-medium text-white shadow-sm transition-all hover:bg-[var(--accent-hover)] focus:outline-none focus:ring-2 focus:ring-[var(--accent)]/50"
                            >
                                Update Service
                            </button>
                        </div>
                    </section>
                </div>
            </form>
        </div>
    </div>
</x-layouts::admin>
