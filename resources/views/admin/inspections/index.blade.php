<x-layouts::admin title="Appointments">
    <div class="mx-auto w-full max-w-[1600px] space-y-8 py-6 sm:py-10">
        <!-- Header -->
        <div class="space-y-1">
            <h1 class="font-headline text-2xl font-semibold tracking-tight text-gray-900 dark:text-[#f7f8f8] sm:text-3xl">Appointments</h1>
            <p class="text-gray-500 dark:text-gray-400">View and manage scheduled appointments.</p>
        </div>

        <x-ui.filter-bar
            :action="route('admin.inspections.index')"
            :filters="$filterDefinitions"
            search-placeholder="Search client, location or type..."
            noun="appointments"
            :result-count="$inspections->total()"
            :total-count="$totalCount"
        />

        <!-- Table -->
        <div class="overflow-x-auto rounded-xl border border-gray-200/80 bg-white shadow-xs dark:border-[#23252a] dark:bg-[#0f1011]">
            <table class="w-full min-w-[800px]">
                <thead>
                    <tr class="border-b border-gray-200/80 bg-[#f5f6f6]/70 dark:border-[#23252a] dark:bg-[#141516]/80">
                        <th class="px-6 py-3.5 text-left text-[11px] font-medium tracking-wider text-[#62666d] uppercase dark:text-[#8a8f98]">
                            Scheduled
                        </th>
                        <th class="px-6 py-3.5 text-left text-[11px] font-medium tracking-wider text-[#62666d] uppercase dark:text-[#8a8f98]">
                            Client
                        </th>
                        <th class="px-6 py-3.5 text-left text-[11px] font-medium tracking-wider text-[#62666d] uppercase dark:text-[#8a8f98]">
                            Location
                        </th>
                        <th class="px-6 py-3.5 text-left text-[11px] font-medium tracking-wider text-[#62666d] uppercase dark:text-[#8a8f98]">
                            Type
                        </th>
                        <th class="px-6 py-3.5 text-left text-[11px] font-medium tracking-wider text-[#62666d] uppercase dark:text-[#8a8f98]">
                            Staff
                        </th>
                        <th class="px-6 py-3.5 text-left text-[11px] font-medium tracking-wider text-[#62666d] uppercase dark:text-[#8a8f98]">
                            Status
                        </th>
                        <th class="px-6 py-3.5 text-right text-[11px] font-medium tracking-wider text-[#62666d] uppercase dark:text-[#8a8f98]">
                            Actions
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-[#23252a]">
                    @forelse ($inspections as $inspection)
                        <tr class="transition-colors duration-150 hover:bg-[#f5f6f6]/70 dark:hover:bg-[#18191a]/80">
                            <td class="px-6 py-4 text-sm font-medium text-gray-900 dark:text-white">
                                {{ $inspection->scheduled_at->format('M j, Y g:i A') }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-300">
                                @if ($inspection->booking)
                                    <a
                                        href="{{ route('admin.bookings.show', $inspection->booking) }}"
                                        class="text-blue-600 hover:underline dark:text-blue-400"
                                    >
                                        {{ $inspection->booking->client_name }}
                                    </a>
                                @else
                                    -
                                @endif
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-300">
                                {{ $inspection->location }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-300">
                                {{ ucfirst($inspection->type) }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-300">
                                {{ $inspection->staff?->name ?? '-' }}
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-medium {{ $inspection->ended_at ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/30 dark:text-emerald-400' : 'bg-amber-100 text-amber-800 dark:bg-amber-900/30 dark:text-amber-400' }}">
                                    {{ $inspection->ended_at ? 'Completed' : 'Scheduled' }}
                                </span>
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-right">
                                <x-admin.row-actions
                                    :view="route('admin.inspections.show', $inspection)"
                                    :delete="route('admin.inspections.destroy', $inspection)"
                                    :delete-ability="'update inspections'"
                                    :id="'inspection-'.$inspection->id"
                                    :confirm-title="'Delete the appointment on '.$inspection->scheduled_at->format('M j, Y g:i A').'?'"
                                    :confirm-note="'The appointment and the notes attached to it are removed. This cannot be undone.'"
                                />
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-gray-500 dark:text-gray-400">
                                No appointments found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $inspections->links() }}</div>
    </div>
</x-layouts::admin>
