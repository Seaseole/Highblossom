<x-layouts::admin title="Pages">
    <div class="mx-auto w-full max-w-[1600px] space-y-8 py-6 sm:py-10">
        <!-- Header -->
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="space-y-1">
                <h1 class="font-headline text-2xl font-semibold tracking-tight text-gray-900 dark:text-[#f7f8f8] sm:text-3xl">Manage Pages</h1>
                <p class="text-gray-500 dark:text-gray-400">Compose public pages from blocks, then publish them when the copy is ready.</p>
            </div>
            <a
                href="{{ route('admin.pages.create') }}"
                class="rounded-full bg-gray-900 px-6 py-2.5 text-sm font-medium text-white shadow-sm transition-all hover:bg-gray-800 active:scale-[0.98] dark:bg-white dark:text-gray-900 dark:hover:bg-gray-100"
            >
                New Page
            </a>
        </div>

        {{-- `with-counts` is what puts `blocks_count` on each row without a query
             per page; the status vocabulary is the only thing the schema cannot
             read off the column. --}}
        <livewire:admin.record-table
            model="App\Models\Page"
            view="admin.pages.table"
            ability="view pages"
            noun="pages"
            search-placeholder="Search title or slug..."
            default-sort="updated_at"
            default-direction="desc"
            :per-page="20"
            :searchable="['title', 'slug']"
            :with-counts="['blocks']"
            :labels="[
                'status' => 'Status',
                'updated_at' => 'Updated',
            ]"
            :selects="[
                'status' => [
                    'draft' => 'Draft',
                    'published' => 'Published',
                    'archived' => 'Archived',
                ],
            ]"
        />
    </div>
</x-layouts::admin>
