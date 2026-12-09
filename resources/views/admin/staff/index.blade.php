<x-layouts::admin title="Staff">
    <div class="mx-auto w-full max-w-[1600px] space-y-8 py-6 sm:py-10">
        <!-- Header -->
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="space-y-1">
                <h1 class="font-headline text-2xl font-semibold tracking-tight text-gray-900 dark:text-[#f7f8f8] sm:text-3xl">Manage Staff</h1>
                <p class="text-gray-500 dark:text-gray-400">View and manage staff members.</p>
            </div>
            <a
                href="{{ route('admin.staff.create') }}"
                class="rounded-full bg-gray-900 px-6 py-2.5 text-sm font-medium text-white shadow-sm transition-all hover:bg-gray-800 active:scale-[0.98] dark:bg-white dark:text-gray-900 dark:hover:bg-gray-100"
            >
                Add Staff Member
            </a>
        </div>

        <x-ui.filter-bar
            :action="route('admin.staff.index')"
            :filters="$filterDefinitions"
            search-placeholder="Search name or role..."
            noun="staff"
            :result-count="$totalCount"
            :total-count="$totalCount"
        />

        <!-- Table -->
        <div class="overflow-x-auto rounded-xl border border-gray-200/80 bg-white shadow-xs dark:border-[#23252a] dark:bg-[#0f1011]">
            <table class="w-full min-w-[640px]">
                <thead>
                    <tr class="border-b border-gray-200/80 bg-[#f5f6f6]/70 dark:border-[#23252a] dark:bg-[#141516]/80">
                        <th class="px-6 py-3.5 text-left text-[11px] font-medium tracking-wider text-[#62666d] uppercase dark:text-[#8a8f98]">
                            Photo
                        </th>
                        <th class="px-6 py-3.5 text-left text-[11px] font-medium tracking-wider text-[#62666d] uppercase dark:text-[#8a8f98]">
                            Name
                        </th>
                        <th class="px-6 py-3.5 text-left text-[11px] font-medium tracking-wider text-[#62666d] uppercase dark:text-[#8a8f98]">
                            Role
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
                    @forelse ($staff as $member)
                        <tr class="transition-colors duration-150 hover:bg-[#f5f6f6]/70 dark:hover:bg-[#18191a]/80">
                            <td class="px-6 py-4">
                                <img
                                    src="{{ $member->photo_url }}"
                                    class="h-12 w-12 rounded-full border border-gray-200 object-cover dark:border-white/10"
                                />
                            </td>
                            <td class="px-6 py-4 text-sm font-medium text-gray-900 dark:text-white">
                                {{ $member->name }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-300">{{ $member->role }}</td>
                            <td class="px-6 py-4">
                                <x-admin.status-toggle :model="$member" resource="staff" />
                            </td>
                            <td class="px-6 py-4 text-right">
                                <x-admin.row-actions
                                    :edit="route('admin.staff.edit', $member)"
                                    :delete="route('admin.staff.destroy', $member)"
                                    :id="$member->id"
                                    :confirm-title="__('admin-actions.delete_prompt').' '.$member->name.'?'"
                                />
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-gray-500 dark:text-gray-400">
                                No staff members found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-layouts::admin>
