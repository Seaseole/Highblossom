<x-layouts::admin title="Glass Sub-Categories">
    <div class="mx-auto w-full max-w-[1600px] space-y-8 py-6 sm:py-10">
        <!-- Header -->
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="space-y-1">
                <h1 class="font-headline text-2xl font-semibold tracking-tight text-gray-900 dark:text-[#f7f8f8] sm:text-3xl">Glass Sub-Categories</h1>
                <p class="text-gray-500 dark:text-gray-400">Manage detailed sub-categories for glass types.</p>
            </div>
            <a
                href="{{ route('admin.glass-sub-categories.create') }}"
                class="rounded-full bg-gray-900 px-6 py-2.5 text-sm font-medium text-white shadow-sm transition-all hover:bg-gray-800 active:scale-[0.98] dark:bg-white dark:text-gray-900 dark:hover:bg-gray-100"
            >
                Create Sub-Category
            </a>
        </div>

        {{-- `glass_type_id` needs no declaration: the column ends in `_id` and
             the model names a `glassType` relation, so the schema resolves it to
             a picker on its own. It starts behind "Filter" because the glass-type
             table's "View" link is the usual way in. --}}
        <livewire:admin.record-table
            model="App\Models\GlassSubCategory"
            view="admin.glass-sub-categories.table"
            ability="manage services"
            noun="glass sub-categories"
            search-placeholder="Search glass sub-categories..."
            default-sort="sort_order"
            default-direction="asc"
            :per-page="15"
            :searchable="['name', 'slug']"
            :labels="[
                'is_active' => 'Status',
                'glass_type_id' => 'Glass type',
                'sort_order' => 'Order',
            ]"
            :selects="[
                'is_active' => ['1' => 'Active', '0' => 'Inactive'],
                'glass_type_id' => 'glassType',
            ]"
            :optional="['glass_type_id']"
            :eager-load="['glassType']"
        />
    </div>
</x-layouts::admin>
