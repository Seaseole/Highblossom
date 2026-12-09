<x-layouts::admin title="Categories">
    <div class="mx-auto w-full max-w-[1600px] space-y-8 py-6 sm:py-10">
        <!-- Header -->
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="space-y-1">
                <h1 class="font-headline text-2xl font-semibold tracking-tight text-gray-900 dark:text-[#f7f8f8] sm:text-3xl">Categories</h1>
                <p class="text-gray-500 dark:text-gray-400">Manage blog categories.</p>
            </div>
            @can('create blog')
                <a
                    href="{{ route('admin.categories.create') }}"
                    class="rounded-full bg-gray-900 px-6 py-2.5 text-sm font-medium text-white shadow-sm transition-all hover:bg-gray-800 active:scale-[0.98] dark:bg-white dark:text-gray-900 dark:hover:bg-gray-100"
                >
                    Create Category
                </a>
            @endcan
        </div>

        <livewire:admin.record-table
            model="App\Models\Category"
            view="admin.blog.categories.table"
            ability="view blog"
            noun="categories"
            search-placeholder="Search categories..."
            :per-page="15"
            :searchable="['name', 'slug', 'description']"
            :labels="['created_at' => 'Added']"
        />
    </div>
</x-layouts::admin>
