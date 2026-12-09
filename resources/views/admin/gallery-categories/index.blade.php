<x-layouts::admin title="Gallery Categories">
    <div class="mx-auto w-full max-w-[1600px] space-y-8 py-6 sm:py-10">
        <!-- Header -->
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="space-y-1">
                <h1 class="font-headline text-2xl font-semibold tracking-tight text-gray-900 dark:text-[#f7f8f8] sm:text-3xl">Gallery Categories</h1>
                <p class="text-gray-500 dark:text-gray-400">
                    Organize gallery images by vehicle type or job type.
                </p>
            </div>
            <a
                href="{{ route('admin.gallery-categories.create') }}"
                class="rounded-full bg-gray-900 px-6 py-2.5 text-sm font-medium text-white shadow-sm transition-all hover:bg-gray-800 active:scale-[0.98] dark:bg-white dark:text-gray-900 dark:hover:bg-gray-100"
            >
                Create Category
            </a>
        </div>

        <livewire:admin.record-table
            model="App\Models\GalleryCategory"
            view="admin.gallery-categories.table"
            ability="view gallery"
            noun="categories"
            search-placeholder="Search gallery categories..."
            default-sort="sort_order"
            default-direction="asc"
            :per-page="15"
            :searchable="['name', 'slug']"
            :labels="[
                'is_active' => 'Status',
                'sort_order' => 'Order',
            ]"
            :selects="['is_active' => ['1' => 'Active', '0' => 'Inactive']]"
        />
    </div>
</x-layouts::admin>
