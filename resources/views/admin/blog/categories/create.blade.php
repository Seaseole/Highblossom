<x-layouts::admin title="Create Category">
    <div class="mx-auto max-w-xl space-y-8 py-6 sm:py-10">
        <!-- Header -->
        <div class="flex items-center justify-between">
            <div class="space-y-1">
                <h1 class="font-headline text-3xl font-semibold text-gray-900 dark:text-white">Create Category</h1>
                <p class="text-gray-500 dark:text-gray-400">Add a new blog category.</p>
            </div>
            <a
                href="{{ route('admin.categories.index') }}"
                class="text-sm font-medium text-gray-500 transition-colors hover:text-gray-900 dark:text-gray-400 dark:hover:text-white"
            >
                Back to Categories
            </a>
        </div>

        <form
            method="POST"
            action="{{ route('admin.categories.store') }}"
            class="space-y-6 rounded-3xl border border-gray-200 bg-white p-4 sm:p-6 md:p-8 shadow-sm dark:border-white/10 dark:bg-[#0A0A0F]"
        >
            @csrf

            <div>
                <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">Category Name</label>
                <input
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    required
                    class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm transition-[border-color,box-shadow] outline-none focus-visible:ring-2 focus-visible:ring-gray-900 dark:border-white/10 dark:bg-white/5 dark:focus-visible:ring-white"
                    placeholder="e.g., News"
                />
            </div>

            <div class="flex items-center justify-end gap-3 border-t border-gray-100 pt-6 dark:border-white/5">
                <a
                    href="{{ route('admin.categories.index') }}"
                    class="text-sm font-medium text-gray-500 transition-colors hover:text-gray-900 dark:text-gray-400 dark:hover:text-white"
                >Cancel</a>
                <button
                    type="submit"
                    class="rounded-full bg-gray-900 px-6 py-2.5 text-sm font-medium text-white shadow-sm transition-[background-color,transform] hover:bg-gray-800 active:scale-[0.98] dark:bg-white dark:text-gray-900 dark:hover:bg-gray-100"
                >
                    Create Category
                </button>
            </div>
        </form>
    </div>
</x-layouts::admin>
