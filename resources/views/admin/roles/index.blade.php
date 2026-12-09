<x-layouts::admin title="Roles">
    <div class="mx-auto w-full max-w-[1600px] space-y-8 py-6 sm:py-10">
        <!-- Header -->
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="space-y-1">
                <h1 class="font-headline text-2xl font-semibold tracking-tight text-gray-900 dark:text-[#f7f8f8] sm:text-3xl">Roles & Permissions</h1>
                <p class="text-gray-500 dark:text-gray-400">Manage user roles and their associated permissions.</p>
            </div>
            <a
                href="{{ route('admin.roles.create') }}"
                class="rounded-full bg-gray-900 px-6 py-2.5 text-sm font-medium text-white shadow-sm transition-all hover:bg-gray-800 active:scale-[0.98] dark:bg-white dark:text-gray-900 dark:hover:bg-gray-100"
            >
                Create Role
            </a>
        </div>

        <x-ui.filter-bar
            :action="route('admin.roles.index')"
            :filters="$filterDefinitions"
            search-placeholder="Search roles or permissions..."
            noun="roles"
            :result-count="$totalCount"
            :total-count="$totalCount"
        />

        <!-- Table -->
        <div class="overflow-x-auto rounded-xl border border-gray-200/80 bg-white shadow-xs dark:border-[#23252a] dark:bg-[#0f1011]">
            <table class="w-full min-w-[800px]">
                <thead>
                    <tr class="border-b border-gray-200/80 bg-[#f5f6f6]/70 dark:border-[#23252a] dark:bg-[#141516]/80">
                        <th class="px-6 py-3.5 text-left text-[11px] font-medium tracking-wider text-[#62666d] uppercase dark:text-[#8a8f98]">
                            Name
                        </th>
                        <th class="px-6 py-3.5 text-left text-[11px] font-medium tracking-wider text-[#62666d] uppercase dark:text-[#8a8f98]">
                            Permissions
                        </th>
                        <th class="px-6 py-3.5 text-right text-[11px] font-medium tracking-wider text-[#62666d] uppercase dark:text-[#8a8f98]">
                            Actions
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-[#23252a]">
                    @foreach ($roles as $role)
                        <tr class="transition-colors duration-150 hover:bg-[#f5f6f6]/70 dark:hover:bg-[#18191a]/80">
                            <td class="px-6 py-4 text-sm font-medium text-gray-900 dark:text-white">
                                {{ $role->name }}
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex flex-wrap gap-2">
                                    @foreach ($role->permissions as $permission)
                                        <span class="rounded-full bg-gray-100 px-2.5 py-0.5 text-xs font-medium text-gray-800 dark:bg-white/10 dark:text-gray-300">
                                            {{ $permission->name }}
                                        </span>
                                    @endforeach
                                </div>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <x-admin.row-actions
                                    :edit="route('admin.roles.edit', $role)"
                                    :delete="$role->name !== 'Super Admin' ? route('admin.roles.destroy', $role) : null"
                                    :id="$role->id"
                                    :confirm-title="__('admin-actions.delete_prompt').' '.$role->name.'?'"
                                />
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-layouts::admin>
