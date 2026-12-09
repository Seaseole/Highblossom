{{-- Rendered inside the RecordTable component: $records is the current page,
     $table is the component itself, for reading the sort state. --}}
<div class="overflow-x-auto rounded-xl border border-gray-200/80 bg-white shadow-xs dark:border-[#23252a] dark:bg-[#0f1011]">
    <table class="w-full min-w-[800px]">
        <thead>
            <tr class="border-b border-gray-200/80 bg-[#f5f6f6]/70 dark:border-[#23252a] dark:bg-[#141516]/80">
                <th scope="col" class="px-6 py-3.5 text-left text-[11px] font-medium tracking-wider text-[#62666d] uppercase dark:text-[#8a8f98]">
                    Image
                </th>
                <x-admin.sort-th :table="$table" column="title" label="Details" />
                <th scope="col" class="px-6 py-3.5 text-left text-[11px] font-medium tracking-wider text-[#62666d] uppercase dark:text-[#8a8f98]">
                    Category
                </th>
                <x-admin.sort-th :table="$table" column="location_address" label="Location" />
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
            @forelse ($records as $item)
                <tr class="transition-colors duration-150 hover:bg-[#f5f6f6]/70 dark:hover:bg-[#18191a]/80" wire:key="gallery-item-{{ $item->id }}">
                    <td class="px-6 py-4">
                        @if ($item->image_path)
                            <div class="h-16 w-16 overflow-hidden rounded-xl border border-gray-200 dark:border-white/10">
                                <img
                                    src="{{ $item->image_url }}"
                                    alt="{{ $item->title }}"
                                    class="h-full w-full object-cover"
                                />
                            </div>
                        @else
                            <div class="flex h-16 w-16 items-center justify-center rounded-xl bg-gray-100 text-gray-400 dark:bg-white/5">
                                <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                            </div>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        <div class="text-sm font-medium text-gray-900 dark:text-white">{{ $item->title }}</div>
                        @if ($item->description)
                            <div class="max-w-xs truncate text-xs text-gray-500 dark:text-gray-400">
                                {{ $item->description }}
                            </div>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-300">
                        {{ $item->category->name ?? '-' }}
                    </td>
                    <td class="px-6 py-4">
                        <span class="text-sm text-gray-600 dark:text-gray-300">{{ $item->location_address ?? '-' }}</span>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-300">
                        {{ $item->sort_order }}
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex flex-nowrap items-center gap-2">
                            @if ($item->is_featured)
                                <span class="rounded-full bg-amber-100 px-2 py-0.5 text-xs font-medium text-amber-800 dark:bg-amber-900/30 dark:text-amber-400">Featured</span>
                            @endif
                            <x-admin.status-toggle :model="$item" resource="gallery" />
                        </div>
                    </td>
                    <td class="whitespace-nowrap px-6 py-4 text-right">
                        <x-admin.row-actions
                            :edit="route('admin.gallery.edit', $item)"
                            :delete="route('admin.gallery.destroy', $item)"
                            :delete-ability="'manage gallery'"
                            :id="'gallery-item-'.$item->id"
                            :confirm-title="'Delete '.($item->title ?: $item->caption).'?'"
                        />
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="px-6 py-12 text-center text-gray-500 dark:text-gray-400">
                        No gallery items match these filters.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
