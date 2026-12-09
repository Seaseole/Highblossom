{{-- Rendered inside the RecordTable component: $records is the current page,
     $table is the component itself, for reading the sort state. --}}
<div class="overflow-x-auto rounded-xl border border-gray-200/80 bg-white shadow-xs dark:border-[#23252a] dark:bg-[#0f1011]">
    <table class="w-full min-w-[800px]">
        <thead>
            <tr class="border-b border-gray-200/80 bg-[#f5f6f6]/70 dark:border-[#23252a] dark:bg-[#141516]/80">
                <x-admin.sort-th :table="$table" column="name" label="Name" />
                <x-admin.sort-th :table="$table" column="slug" label="Slug" />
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
            @forelse ($records as $serviceType)
                <tr class="transition-colors duration-150 hover:bg-[#f5f6f6]/70 dark:hover:bg-[#18191a]/80" wire:key="service-type-{{ $serviceType->id }}">
                    <td class="px-6 py-4 text-sm font-medium text-gray-900 dark:text-white">
                        {{ $serviceType->name }}
                    </td>
                    <td class="px-6 py-4 font-mono text-xs text-gray-500 dark:text-gray-400">
                        {{ $serviceType->slug }}
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-300">
                        {{ $serviceType->sort_order ?? 0 }}
                    </td>
                    <td class="px-6 py-4">
                        <x-admin.status-toggle :model="$serviceType" resource="service-types" />
                    </td>
                    <td class="whitespace-nowrap px-6 py-4 text-right">
                        <x-admin.row-actions
                            :edit="route('admin.service-types.edit', $serviceType)"
                            :delete="route('admin.service-types.destroy', $serviceType)"
                            :delete-ability="'manage services'"
                            :id="'service-type-'.$serviceType->id"
                            :confirm-title="'Delete '.$serviceType->name.'?'"
                        />
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center text-gray-500 dark:text-gray-400">
                        No service types match these filters.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
