{{-- Rendered inside the RecordTable component: $records is the current page,
     $table is the component itself, for reading the sort state. --}}
<div class="overflow-x-auto rounded-xl border border-gray-200/80 bg-white shadow-xs dark:border-[#23252a] dark:bg-[#0f1011]">
    <table class="w-full min-w-[800px]">
        <thead>
            <tr class="border-b border-gray-200/80 bg-[#f5f6f6]/70 dark:border-[#23252a] dark:bg-[#141516]/80">
                <x-admin.sort-th :table="$table" column="name" label="Customer" />
                <x-admin.sort-th :table="$table" column="vehicle_type" label="Project/Vehicle" />
                <th scope="col" class="px-6 py-3.5 text-left text-[11px] font-medium tracking-wider text-[#62666d] uppercase dark:text-[#8a8f98]">
                    Service
                </th>
                <x-admin.sort-th :table="$table" column="status" label="Status" />
                <x-admin.sort-th :table="$table" column="created_at" label="Received" />
                <th scope="col" class="px-6 py-3.5 text-right text-[11px] font-medium tracking-wider text-[#62666d] uppercase dark:text-[#8a8f98]">
                    Actions
                </th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100 dark:divide-[#23252a]">
            @forelse ($records as $quote)
                <tr class="transition-colors duration-150 hover:bg-[#f5f6f6]/70 dark:hover:bg-[#18191a]/80" wire:key="quote-{{ $quote->id }}">
                    <td class="px-6 py-4">
                        <div class="text-sm font-medium text-gray-900 dark:text-white">{{ $quote->name }}</div>
                        <div class="mt-1">
                            {{-- Table-mode PII chip: hover peeks, click pins. --}}
                            <x-ui.pii-field type="phone" :value="$quote->phone" label="Customer phone number" :seconds="0" :hover="true" />
                        </div>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-300">
                        {{ $quote->vehicle_type }} <br />
                        <span class="text-xs text-gray-500">{{ $quote->make_model }}</span>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-300">
                        {{ $quote->glassType->name ?? 'N/A' }} <br />
                        <span class="text-xs text-gray-500">{{ $quote->serviceType->name ?? 'N/A' }}</span>
                    </td>
                    <td class="px-6 py-4">
                        @php
                            $statusColors = [
                                'pending' => 'bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-400',
                                'contacted' => 'bg-amber-100 text-amber-800 dark:bg-amber-900/30 dark:text-amber-400',
                                'completed' => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/30 dark:text-emerald-400',
                                'cancelled' => 'bg-gray-100 text-gray-800 dark:bg-gray-800 dark:text-gray-400',
                            ];
                        @endphp
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-medium {{ $statusColors[$quote->status] ?? 'bg-gray-100 text-gray-800' }}">
                            {{ ucfirst($quote->status) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-xs text-gray-500 dark:text-gray-400">
                        {{ $quote->created_at->format('M j, Y') }}
                    </td>
                    <td class="whitespace-nowrap px-6 py-4 text-right">
                        <x-admin.row-actions
                            :view="route('admin.quotes.show', $quote)"
                            :delete="route('admin.quotes.destroy', $quote)"
                            :delete-ability="'update bookings'"
                            :id="'quote-'.$quote->id"
                            :confirm-title="'Delete the quote request from '.$quote->name.'?'"
                            :confirm-note="'The quote request and its uploaded photo are removed. This cannot be undone.'"
                        />
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-6 py-12 text-center text-gray-500 dark:text-gray-400">
                        No quote requests match these filters.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
