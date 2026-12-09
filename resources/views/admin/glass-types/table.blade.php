{{-- Rendered inside the RecordTable component: $records is the current page,
     $table is the component itself, for reading the sort state. --}}
<div class="overflow-x-auto rounded-xl border border-gray-200/80 bg-white shadow-xs dark:border-[#23252a] dark:bg-[#0f1011]">
    <table class="w-full min-w-[800px]">
        <thead>
            <tr class="border-b border-gray-200/80 bg-[#f5f6f6]/70 dark:border-[#23252a] dark:bg-[#141516]/80">
                <x-admin.sort-th :table="$table" column="name" label="Name" />
                <x-admin.sort-th :table="$table" column="slug" label="Slug" />
                <th scope="col" class="px-6 py-3.5 text-left text-[11px] font-medium tracking-wider text-[#62666d] uppercase dark:text-[#8a8f98]">
                    Sub-Categories
                </th>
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
            @forelse ($records as $glassType)
                <tr class="transition-colors duration-150 hover:bg-[#f5f6f6]/70 dark:hover:bg-[#18191a]/80" wire:key="glass-type-{{ $glassType->id }}">
                    <td class="px-6 py-4 text-sm font-medium text-gray-900 dark:text-white">
                        {{ $glassType->name }}
                    </td>
                    <td class="px-6 py-4 font-mono text-xs text-gray-500 dark:text-gray-400">
                        {{ $glassType->slug }}
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <span class="rounded-full bg-gray-100 px-2.5 py-0.5 text-xs font-medium text-gray-800 dark:bg-white/10 dark:text-gray-300">
                                {{ $glassType->subCategories->count() }}
                            </span>
                            @if ($glassType->subCategories->isNotEmpty())
                                {{-- Links into the sub-category table already filtered, using
                                     the same query-string shape the filter bar writes. --}}
                                <a
                                    href="{{ route('admin.glass-sub-categories.index', ['filter' => ['glass_type_id' => [$glassType->id]]]) }}"
                                    class="text-xs font-medium text-gray-900 transition-opacity hover:opacity-75 dark:text-white"
                                >
                                    View
                                </a>
                            @endif
                        </div>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-300">
                        {{ $glassType->sort_order ?? 0 }}
                    </td>
                    <td class="px-6 py-4">
                        <x-admin.status-toggle :model="$glassType" resource="glass-types" />
                    </td>
                    <td class="whitespace-nowrap px-6 py-4 text-right">
                        <x-admin.row-actions
                            :edit="route('admin.glass-types.edit', $glassType)"
                            :delete="route('admin.glass-types.destroy', $glassType)"
                            :delete-ability="'manage services'"
                            :id="'glass-type-'.$glassType->id"
                            :confirm-title="'Delete '.$glassType->name.'?'"
                            :confirm-note="'Its sub-categories are removed with it.'"
                        />
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-6 py-12 text-center text-gray-500 dark:text-gray-400">
                        No glass types match these filters.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
