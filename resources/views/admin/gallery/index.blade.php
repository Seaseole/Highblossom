<x-layouts::admin title="Gallery">
    <div class="mx-auto w-full max-w-[1600px] space-y-8 py-6 sm:py-10">
        <!-- Header -->
        <div class="flex flex-col justify-between gap-6 md:flex-row md:items-center">
            <div class="space-y-1">
                <h1 class="font-headline text-2xl font-semibold tracking-tight text-gray-900 dark:text-[#f7f8f8] sm:text-3xl">Gallery</h1>
                <p class="text-gray-500 dark:text-gray-400">
                    Manage your showcase of completed automotive glass work.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <a
                    href="{{ route('admin.gallery-settings.index') }}"
                    class="text-sm font-medium text-gray-500 transition-colors hover:text-gray-900 dark:text-gray-400 dark:hover:text-white"
                >
                    Gallery Settings
                </a>
                <a
                    href="{{ route('admin.gallery.create') }}"
                    class="rounded-full bg-gray-900 px-6 py-2.5 text-sm font-medium text-white shadow-sm transition-all hover:bg-gray-800 active:scale-[0.98] dark:bg-white dark:text-gray-900 dark:hover:bg-gray-100"
                >
                    Create Gallery Item
                </a>
            </div>
        </div>

        {{-- `scope="inGallery"` keeps the media library's own uploads out of this
             listing — they share the table but are not gallery items. --}}
        <livewire:admin.record-table
            model="App\Models\GalleryImage"
            view="admin.gallery.table"
            ability="view gallery"
            scope="inGallery"
            noun="gallery items"
            search-placeholder="Search title, description or location…"
            default-sort="sort_order"
            default-direction="asc"
            :per-page="15"
            :searchable="['title', 'description', 'location_address']"
            :hidden="['image_path', 'source']"
            :labels="[
                'gallery_category_id' => 'Category',
                'location_address' => 'Location',
                'is_active' => 'Status',
                'is_featured' => 'Featured',
                'sort_order' => 'Order',
            ]"
            :selects="[
                'gallery_category_id' => 'category',
                'is_active' => ['1' => 'Active', '0' => 'Inactive'],
            ]"
            :optional="['gallery_category_id', 'is_featured']"
            :eager-load="['category']"
        />
    </div>
</x-layouts::admin>
