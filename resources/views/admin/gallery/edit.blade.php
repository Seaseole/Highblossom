<x-layouts::admin title="Edit Gallery Item">
    <div class="min-h-screen bg-[#f6f7f7] text-gray-900 dark:bg-transparent dark:text-gray-900 dark:text-white">
        <div class="mx-auto w-full max-w-[1440px] space-y-6 px-4 py-6 sm:px-6 sm:py-8 lg:px-8">
            <!-- Top Navigation / Breadcrumb Bar -->
            <div class="flex flex-col gap-4 border-b border-gray-200 dark:border-white/10 pb-6 sm:flex-row sm:items-center sm:justify-between">
                <div class="space-y-2">
                    <div class="flex items-center gap-2 text-xs font-medium tracking-[0.04em] text-gray-500 dark:text-gray-400">
                        <a
                            href="{{ route('admin.gallery.index') }}"
                            class="inline-flex items-center gap-1.5 rounded-md px-2 py-1 text-gray-500 dark:text-gray-400 transition-colors hover:bg-gray-100 dark:hover:bg-white/10 hover:text-gray-900 dark:text-white"
                        >
                            <svg class="h-3.5 w-3.5" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5">
                                <path d="M10 12L6 8l4-4" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            Gallery
                        </a>
                        <span class="text-gray-400 dark:text-gray-500">/</span>
                        <span class="text-gray-700 dark:text-gray-300">Edit</span>
                        <span class="ml-1 inline-flex items-center rounded-full border border-gray-200 bg-[#f5f6f6] dark:border-gray-200 dark:border-white/10 dark:bg-white/5 px-2 py-0.5 font-mono text-[11px] text-gray-500 dark:text-gray-400">
                            #{{ $item->id }}
                        </span>
                    </div>

                    <div class="flex flex-wrap items-center gap-3">
                        <h1 class="text-[28px] font-semibold leading-[1.2] tracking-[-0.02em] text-gray-900 dark:text-white">
                            {{ $item->title ?: 'Edit Gallery Item' }}
                        </h1>
                        @if (old('is_active', $item->is_active))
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
                        Modify the showcase item details, location metadata, and media.
                    </p>
                </div>

                <div class="flex items-center gap-3">
                    <a
                        href="{{ route('admin.gallery.index') }}"
                        class="inline-flex items-center justify-center rounded-lg border border-gray-200 bg-white dark:border-gray-200 dark:border-white/10 dark:bg-[#0A0A0F] px-3.5 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 transition-colors hover:border-gray-300 dark:hover:border-white/20 hover:bg-gray-100 dark:hover:bg-white/10 hover:text-gray-900 dark:text-white"
                    >
                        Cancel
                    </a>
                    <button
                        type="submit"
                        form="edit-gallery-form"
                        class="inline-flex items-center justify-center gap-2 rounded-lg bg-[var(--accent)] px-4 py-2 text-sm font-medium text-white shadow-sm transition-all hover:bg-[var(--accent-hover)] focus:outline-none focus:ring-2 focus:ring-[var(--accent)]/50"
                    >
                        Update Item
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
                id="edit-gallery-form"
                action="{{ route('admin.gallery.update', $item) }}"
                method="POST"
                enctype="multipart/form-data"
                class="grid grid-cols-1 gap-6 lg:grid-cols-12"
                x-data="{
                    imagePreview: '{{ $item->image_url }}',
                    removeImage() { this.imagePreview = null; $refs.removeImageInput.value = '1'; $refs.imagePathInput.value = ''; }
                }"
            >
                @csrf
                @method('PUT')
                <input type="hidden" name="image_path" x-ref="imagePathInput" value="{{ $item->image_path ?? '' }}" />
                <input type="hidden" name="remove_image" x-ref="removeImageInput" value="0" />

                <!-- Primary Content Column -->
                <div class="space-y-6 lg:col-span-8">
                    <section class="rounded-xl border border-gray-200 bg-white dark:border-gray-200 dark:border-white/10 dark:bg-[#0A0A0F] p-5 sm:p-6">
                        <div class="mb-6 flex items-center justify-between border-b border-gray-200 dark:border-white/10 pb-4">
                            <div>
                                <h2 class="text-base font-medium tracking-[-0.01em] text-gray-900 dark:text-white">Project Details</h2>
                                <p class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">Title, category, and showcase description.</p>
                            </div>
                            <span class="rounded-full border border-gray-200 bg-[#f5f6f6] dark:border-gray-200 dark:border-white/10 dark:bg-white/5 px-2.5 py-0.5 text-[11px] font-medium text-gray-500 dark:text-gray-400">
                                Content
                            </span>
                        </div>

                        <div class="space-y-5">
                            <div>
                                <label for="title" class="mb-2 block text-xs font-medium uppercase tracking-[0.04em] text-gray-500 dark:text-gray-400">
                                    Project Title <span class="text-[var(--accent)]">*</span>
                                </label>
                                <input
                                    id="title"
                                    type="text"
                                    name="title"
                                    value="{{ old('title', $item->title) }}"
                                    required
                                    class="w-full rounded-lg border border-gray-200 bg-[#f5f6f6] dark:border-gray-200 dark:border-white/10 dark:bg-white/5 px-3.5 py-2.5 text-sm text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500 transition-colors outline-none focus:border-[var(--accent)] focus:ring-2 focus:ring-[var(--accent)]/25"
                                />
                            </div>

                            <div>
                                <label for="gallery_category_id" class="mb-2 block text-xs font-medium uppercase tracking-[0.04em] text-gray-500 dark:text-gray-400">
                                    Category <span class="text-[var(--accent)]">*</span>
                                </label>
                                <select
                                    id="gallery_category_id"
                                    name="gallery_category_id"
                                    required
                                    class="w-full rounded-lg border border-gray-200 bg-[#f5f6f6] dark:border-gray-200 dark:border-white/10 dark:bg-white/5 px-3.5 py-2.5 text-sm text-gray-900 dark:text-white transition-colors outline-none focus:border-[var(--accent)] focus:ring-2 focus:ring-[var(--accent)]/25"
                                >
                                    <option value="">Select a category</option>
                                    @foreach ($categories as $category)
                                        <option
                                            value="{{ $category->id }}"
                                            {{ old('gallery_category_id', $item->gallery_category_id) == $category->id ? 'selected' : '' }}
                                        >
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label for="description" class="mb-2 block text-xs font-medium uppercase tracking-[0.04em] text-gray-500 dark:text-gray-400">
                                    Project Description
                                </label>
                                <textarea
                                    id="description"
                                    name="description"
                                    rows="4"
                                    class="w-full rounded-lg border border-gray-200 bg-[#f5f6f6] dark:border-gray-200 dark:border-white/10 dark:bg-white/5 px-3.5 py-2.5 text-sm leading-relaxed text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500 transition-colors outline-none focus:border-[var(--accent)] focus:ring-2 focus:ring-[var(--accent)]/25"
                                >{{ old('description', $item->description) }}</textarea>
                            </div>
                        </div>
                    </section>

                    <section class="rounded-xl border border-gray-200 bg-white dark:border-gray-200 dark:border-white/10 dark:bg-[#0A0A0F] p-5 sm:p-6">
                        <div class="mb-6 flex items-center justify-between border-b border-gray-200 dark:border-white/10 pb-4">
                            <div>
                                <h2 class="text-base font-medium tracking-[-0.01em] text-gray-900 dark:text-white">Location Metadata</h2>
                                <p class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">Optional coordinates and physical address.</p>
                            </div>
                            <span class="rounded-full border border-gray-200 bg-[#f5f6f6] dark:border-gray-200 dark:border-white/10 dark:bg-white/5 px-2.5 py-0.5 font-mono text-[11px] text-gray-500 dark:text-gray-400">
                                geo
                            </span>
                        </div>

                        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                            <div>
                                <label for="latitude" class="mb-2 block text-xs font-medium uppercase tracking-[0.04em] text-gray-500 dark:text-gray-400">
                                    Latitude
                                </label>
                                <input
                                    id="latitude"
                                    type="number"
                                    name="latitude"
                                    step="any"
                                    value="{{ old('latitude', $item->latitude) }}"
                                    class="w-full rounded-lg border border-gray-200 bg-[#f5f6f6] dark:border-gray-200 dark:border-white/10 dark:bg-white/5 px-3.5 py-2.5 font-mono text-sm text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500 transition-colors outline-none focus:border-[var(--accent)] focus:ring-2 focus:ring-[var(--accent)]/25"
                                />
                            </div>
                            <div>
                                <label for="longitude" class="mb-2 block text-xs font-medium uppercase tracking-[0.04em] text-gray-500 dark:text-gray-400">
                                    Longitude
                                </label>
                                <input
                                    id="longitude"
                                    type="number"
                                    name="longitude"
                                    step="any"
                                    value="{{ old('longitude', $item->longitude) }}"
                                    class="w-full rounded-lg border border-gray-200 bg-[#f5f6f6] dark:border-gray-200 dark:border-white/10 dark:bg-white/5 px-3.5 py-2.5 font-mono text-sm text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500 transition-colors outline-none focus:border-[var(--accent)] focus:ring-2 focus:ring-[var(--accent)]/25"
                                />
                            </div>
                            <div class="md:col-span-2">
                                <label for="location_address" class="mb-2 block text-xs font-medium uppercase tracking-[0.04em] text-gray-500 dark:text-gray-400">
                                    Physical Address
                                </label>
                                <input
                                    id="location_address"
                                    type="text"
                                    name="location_address"
                                    value="{{ old('location_address', $item->location_address) }}"
                                    class="w-full rounded-lg border border-gray-200 bg-[#f5f6f6] dark:border-gray-200 dark:border-white/10 dark:bg-white/5 px-3.5 py-2.5 text-sm text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500 transition-colors outline-none focus:border-[var(--accent)] focus:ring-2 focus:ring-[var(--accent)]/25"
                                />
                            </div>
                        </div>
                    </section>
                </div>

                <!-- Sidebar Column -->
                <div class="space-y-6 lg:col-span-4">
                    <section class="rounded-xl border border-gray-200 bg-white dark:border-gray-200 dark:border-white/10 dark:bg-[#0A0A0F] p-5 sm:p-6">
                        <div class="mb-5 flex items-center justify-between border-b border-gray-200 dark:border-white/10 pb-4">
                            <h2 class="text-base font-medium tracking-[-0.01em] text-gray-900 dark:text-white">Project Image</h2>
                            <span class="rounded-full border border-gray-200 bg-[#f5f6f6] dark:border-gray-200 dark:border-white/10 dark:bg-white/5 px-2.5 py-0.5 text-[11px] font-medium text-gray-500 dark:text-gray-400">
                                Media
                            </span>
                        </div>

                        <div
                            class="relative flex min-h-[200px] w-full cursor-pointer flex-col items-center justify-center rounded-xl border border-dashed border-[#34343a] bg-[#141516] transition-colors hover:border-[var(--accent)]"
                            @click="! imagePreview && $refs.imageInput.click()"
                        >
                            <template x-if="! imagePreview">
                                <div class="p-6 text-center text-gray-500 dark:text-gray-400">
                                    <span class="text-xs font-medium">Click to upload image</span>
                                </div>
                            </template>
                            <template x-if="imagePreview">
                                <div class="relative h-full w-full p-2">
                                    <img :src="imagePreview" alt="Gallery image preview" width="400" height="400" class="h-full w-full rounded-lg object-cover" />
                                    <button
                                        type="button"
                                        @click.stop="removeImage()"
                                        class="absolute top-4 right-4 rounded-full bg-[var(--accent)] p-1.5 text-white shadow-sm transition-colors hover:bg-[var(--accent-hover)]"
                                    >
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                                    </button>
                                </div>
                            </template>
                            <input
                                type="file"
                                name="image"
                                x-ref="imageInput"
                                class="hidden"
                                accept="image/*"
                                @change="
                                    const file = $event.target.files[0];
                                    if (file) {
                                        imagePreview = URL.createObjectURL(file);
                                        $refs.removeImageInput.value = '0';
                                    }
                                "
                            />
                        </div>
                    </section>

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
                                    module="gallery"
                                    :scope="['source' => 'gallery']"
                                    :value="$item->sort_order"
                                    :current-id="$item->id"
                                />
                            </div>

                            <div class="flex flex-wrap items-center gap-6 rounded-lg border border-gray-200 bg-[#f5f6f6] dark:border-gray-200 dark:border-white/10 dark:bg-white/5 px-3.5 py-3">
                                <x-ui.checkbox name="is_featured" value="1" :checked="old('is_featured', $item->is_featured)" label="Featured" />
                                <x-ui.checkbox name="is_active" value="1" :checked="old('is_active', $item->is_active)" label="Visible" />
                            </div>

                            <button
                                type="submit"
                                class="w-full rounded-lg bg-[var(--accent)] px-4 py-2.5 text-sm font-medium text-white shadow-sm transition-all hover:bg-[var(--accent-hover)] focus:outline-none focus:ring-2 focus:ring-[var(--accent)]/50"
                            >
                                Update Item
                            </button>
                        </div>
                    </section>
                </div>
            </form>
        </div>
    </div>
</x-layouts::admin>
