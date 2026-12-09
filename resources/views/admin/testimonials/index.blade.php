<x-layouts::admin title="Testimonials">
    <div class="mx-auto w-full max-w-[1600px] space-y-8 py-6 sm:py-10">
        <!-- Header -->
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="space-y-1">
                <h1 class="font-headline text-2xl font-semibold tracking-tight text-gray-900 dark:text-[#f7f8f8] sm:text-3xl">Testimonials</h1>
                <p class="text-gray-500 dark:text-gray-400">Manage customer testimonials and reviews.</p>
            </div>
            <a
                href="{{ route('admin.testimonials.create') }}"
                class="rounded-full bg-gray-900 px-6 py-2.5 text-sm font-medium text-white shadow-sm transition-all hover:bg-gray-800 active:scale-[0.98] dark:bg-white dark:text-gray-900 dark:hover:bg-gray-100"
            >
                Create Testimonial
            </a>
        </div>

        {{-- The bar, the table and the pager are one Livewire component, so a
             filter narrows the rows in place. Only what the schema cannot know
             is declared here: the published/draft vocabulary and the star
             rating, both of which the column types cannot express. --}}
        <livewire:admin.record-table
            model="App\Models\Testimonial"
            view="admin.testimonials.table"
            ability="manage testimonials"
            noun="testimonials"
            search-placeholder="Search name, role or content…"
            default-sort="sort_order"
            default-direction="asc"
            :per-page="15"
            :searchable="['name', 'role', 'content']"
            :labels="[
                'sort_order' => 'Order',
                'is_published' => 'Status',
                'is_featured' => 'Featured',
                'created_at' => 'Added',
            ]"
            :selects="[
                'is_published' => ['1' => 'Published', '0' => 'Draft'],
                'rating' => ['5' => '5 stars', '4' => '4 stars', '3' => '3 stars', '2' => '2 stars', '1' => '1 star'],
            ]"
            :optional="['rating']"
        />
    </div>
</x-layouts::admin>
