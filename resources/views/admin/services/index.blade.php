<x-layouts::admin title="{{ __('admin-services.title') }}">
    <div class="mx-auto w-full max-w-[1600px] space-y-8 py-6 sm:py-10">
        <!-- Header -->
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="space-y-1">
                <h1 class="font-headline text-2xl font-semibold tracking-tight text-gray-900 dark:text-[#f7f8f8] sm:text-3xl">
                    {{ __('admin-services.title') }}
                </h1>
                <p class="text-gray-500 dark:text-gray-400">
                    Manage the automotive glass services showcased on the platform.
                </p>
            </div>

            <a
                href="{{ route('admin.services.create') }}"
                class="rounded-full bg-gray-900 px-6 py-2.5 text-sm font-medium text-white shadow-sm transition-all hover:bg-gray-800 active:scale-[0.98] dark:bg-white dark:text-gray-900 dark:hover:bg-gray-100"
            >
                {{ __('admin-services.create') }}
            </a>
        </div>

        {{-- The stored image paths and the JSON `features` column are not
             things a reader filters by, so they are withheld from the menu. --}}
        <livewire:admin.record-table
            model="App\Models\Service"
            view="admin.services.table"
            ability="view services"
            noun="services"
            search-placeholder="Search title, slug or description…"
            default-sort="sort_order"
            default-direction="asc"
            :per-page="15"
            :searchable="['title', 'slug', 'short_description']"
            :hidden="['image_path', 'image_url', 'features']"
            :labels="[
                'is_active' => 'Status',
                'sort_order' => 'Order',
                'title' => 'Title',
            ]"
            :selects="['is_active' => ['1' => 'Active', '0' => 'Inactive']]"
        />
    </div>
</x-layouts::admin>
