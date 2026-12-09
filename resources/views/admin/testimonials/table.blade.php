{{-- Rendered inside the RecordTable component: $records is the current page,
     $table is the component itself, for reading the sort state. --}}
<div class="overflow-x-auto rounded-xl border border-gray-200/80 bg-white shadow-xs dark:border-[#23252a] dark:bg-[#0f1011]">
    <table class="w-full min-w-[800px]">
        <thead>
            <tr class="border-b border-gray-200/80 bg-[#f5f6f6]/70 dark:border-[#23252a] dark:bg-[#141516]/80">
                <x-admin.sort-th :table="$table" column="name" label="Name" />
                <x-admin.sort-th :table="$table" column="role" label="Role" />
                <x-admin.sort-th :table="$table" column="rating" label="Rating" />
                <x-admin.sort-th :table="$table" column="sort_order" label="Order" />
                <th scope="col" class="px-6 py-3.5 text-left text-[11px] font-medium tracking-wider text-[#62666d] uppercase dark:text-[#8a8f98]">
                    Status
                </th>
                <th scope="col" class="px-6 py-3.5 text-right text-[11px] font-medium tracking-wider text-[#62666d] uppercase dark:text-[#8a8f98]">
                    Actions
                </th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100 dark:divide-[#23252a]">
            @forelse ($records as $testimonial)
                <tr class="transition-colors duration-150 hover:bg-[#f5f6f6]/70 dark:hover:bg-[#18191a]/80" wire:key="testimonial-{{ $testimonial->id }}">
                    <td class="px-6 py-4">
                        <div class="text-sm font-medium text-gray-900 dark:text-white">
                            {{ $testimonial->name }}
                        </div>
                        <div class="max-w-xs truncate text-sm text-gray-500 dark:text-gray-400">
                            {{ $testimonial->content }}
                        </div>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-300">
                        {{ $testimonial->role ?? '-' }}
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-300">
                        {{ $testimonial->rating }} {{ str('star')->plural($testimonial->rating) }}
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-300">
                        {{ $testimonial->sort_order }}
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex flex-nowrap items-center gap-2">
                            @if ($testimonial->is_featured)
                                <span class="rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-medium text-amber-800 dark:bg-amber-900/30 dark:text-amber-400">Featured</span>
                            @endif
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-medium {{ $testimonial->is_published ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/30 dark:text-emerald-400' : 'bg-gray-100 text-gray-800 dark:bg-gray-800 dark:text-gray-400' }}">
                                {{ $testimonial->is_published ? 'Published' : 'Draft' }}
                            </span>
                        </div>
                    </td>
                    <td class="whitespace-nowrap px-6 py-4 text-right">
                        <x-admin.row-actions
                            :edit="route('admin.testimonials.edit', $testimonial)"
                            :delete="route('admin.testimonials.destroy', $testimonial)"
                            :delete-ability="'manage testimonials'"
                            :id="'testimonial-'.$testimonial->id"
                            :confirm-title="'Delete the testimonial from '.$testimonial->name.'?'"
                        />
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-6 py-12 text-center text-gray-500 dark:text-gray-400">
                        No testimonials match these filters.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
