{{-- Rendered inside the RecordTable component: $records is the current page,
     $table is the component itself, for reading the sort state. --}}
<div class="overflow-x-auto rounded-xl border border-gray-200/80 bg-white shadow-xs dark:border-[#23252a] dark:bg-[#0f1011]">
    <table class="w-full min-w-[640px]">
        <thead>
            <tr class="border-b border-gray-200/80 bg-[#f5f6f6]/70 dark:border-[#23252a] dark:bg-[#141516]/80">
                <th scope="col" class="px-6 py-3.5 text-left text-[11px] font-medium tracking-wider text-[#62666d] uppercase dark:text-[#8a8f98]">
                    Logo
                </th>
                <x-admin.sort-th :table="$table" column="name" label="Name" />
                <x-admin.sort-th :table="$table" column="order" label="Order" />
                <th scope="col" class="px-6 py-3.5 text-left text-[11px] font-medium tracking-wider text-[#62666d] uppercase dark:text-[#8a8f98]">
                    Status
                </th>
                <th scope="col" class="px-6 py-3.5 text-right text-[11px] font-medium tracking-wider text-[#62666d] uppercase dark:text-[#8a8f98]">
                    Actions
                </th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100 dark:divide-[#23252a]">
            @forelse ($records as $partner)
                <tr class="transition-colors duration-150 hover:bg-[#f5f6f6]/70 dark:hover:bg-[#18191a]/80" wire:key="partner-{{ $partner->id }}">
                    <td class="px-6 py-4">
                        <img src="{{ $partner->logo_url }}" alt="{{ $partner->name }}" class="h-10 w-16 object-contain" />
                    </td>
                    <td class="px-6 py-4">
                        <div class="text-sm font-medium text-gray-900 dark:text-white">
                            {{ $partner->name }}
                        </div>
                        @if ($partner->website_url)
                            <a
                                href="{{ $partner->website_url }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="text-xs text-gray-500 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white"
                            >
                                {{ $partner->website_url }}
                            </a>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-300">
                        {{ $partner->order ?? 0 }}
                    </td>
                    <td class="px-6 py-4">
                        <x-admin.status-toggle :model="$partner" resource="partners" />
                    </td>
                    <td class="whitespace-nowrap px-6 py-4 text-right">
                        <x-admin.row-actions
                            :edit="route('admin.partners.edit', $partner)"
                            :delete="route('admin.partners.destroy', $partner)"
                            :delete-ability="'manage settings'"
                            :id="'partner-'.$partner->id"
                            :confirm-title="'Delete '.$partner->name.'?'"
                            :confirm-note="'The logo is removed from storage as well.'"
                        />
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center text-gray-500 dark:text-gray-400">
                        No partners match these filters.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
