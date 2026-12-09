{{-- Rendered inside the RecordTable component: $records is the current page,
     $table is the component itself, for reading the sort state. --}}
<div class="overflow-x-auto rounded-xl border border-gray-200/80 bg-white shadow-xs dark:border-[#23252a] dark:bg-[#0f1011]">
    <table class="w-full min-w-[800px]">
        <thead>
            <tr class="border-b border-gray-200/80 bg-[#f5f6f6]/70 dark:border-[#23252a] dark:bg-[#141516]/80">
                <th scope="col" class="px-6 py-3.5 text-left text-[11px] font-medium tracking-wider text-[#62666d] uppercase dark:text-[#8a8f98]">
                    Staff
                </th>
                <x-admin.sort-th :table="$table" column="starts_at" label="Start Date" />
                <x-admin.sort-th :table="$table" column="ends_at" label="End Date" />
                <x-admin.sort-th :table="$table" column="reason" label="Reason" />
                <th scope="col" class="px-6 py-3.5 text-right text-[11px] font-medium tracking-wider text-[#62666d] uppercase dark:text-[#8a8f98]">
                    Actions
                </th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100 dark:divide-[#23252a]">
            @forelse ($records as $absence)
                <tr class="transition-colors duration-150 hover:bg-[#f5f6f6]/70 dark:hover:bg-[#18191a]/80" wire:key="absence-{{ $absence->id }}">
                    <td class="px-6 py-4">
                        <div class="text-sm font-medium text-gray-900 dark:text-white">
                            {{ $absence->staff?->name ?? '-' }}
                        </div>
                        <div class="text-xs text-gray-500 dark:text-gray-400">
                            {{ $absence->staff?->email ?? '-' }}
                        </div>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-300">
                        {{ $absence->starts_at->format('M j, Y g:i A') }}
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-300">
                        {{ $absence->ends_at->format('M j, Y g:i A') }}
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-300">{{ $absence->reason }}</td>
                    <td class="whitespace-nowrap px-6 py-4 text-right">
                        <x-admin.row-actions :view="route('admin.absences.show', $absence)" :id="'absence-'.$absence->id" />
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center text-gray-500 dark:text-gray-400">
                        No staff absences match these filters.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
