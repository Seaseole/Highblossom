<x-layouts::admin title="Partners">
    <div class="mx-auto w-full max-w-[1600px] space-y-8 py-6 sm:py-10">
        <!-- Header -->
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="space-y-1">
                <h1 class="font-headline text-2xl font-semibold tracking-tight text-gray-900 dark:text-[#f7f8f8] sm:text-3xl">Manage Partners</h1>
                <p class="text-gray-500 dark:text-gray-400">View and manage business partners.</p>
            </div>
            <a
                href="{{ route('admin.partners.create') }}"
                class="rounded-full bg-gray-900 px-6 py-2.5 text-sm font-medium text-white shadow-sm transition-all hover:bg-gray-800 active:scale-[0.98] dark:bg-white dark:text-gray-900 dark:hover:bg-gray-100"
            >
                Add Partner
            </a>
        </div>

        {{-- The stored path is not something a reader would ever filter by, so
             it is the one column withheld from the "filter by any column" menu. --}}
        <livewire:admin.record-table
            model="App\Models\Partner"
            view="admin.partners.table"
            ability="manage settings"
            noun="partners"
            search-placeholder="Search name or website..."
            default-sort="order"
            default-direction="asc"
            :searchable="['name', 'website_url']"
            :hidden="['logo_path']"
            :labels="[
                'is_active' => 'Status',
                'website_url' => 'Website',
                'order' => 'Order',
            ]"
            :selects="['is_active' => ['1' => 'Active', '0' => 'Inactive']]"
        />
    </div>
</x-layouts::admin>
