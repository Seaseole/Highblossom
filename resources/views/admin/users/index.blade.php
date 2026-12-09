<x-layouts::admin title="{{ __('admin-users.title') }}">
    <div class="mx-auto w-full max-w-[1600px] space-y-8 py-6 sm:py-10">
        <!-- Header -->
        <div class="flex flex-col justify-between gap-6 md:flex-row md:items-center">
            <div class="space-y-1">
                <h1 class="font-headline text-2xl font-semibold tracking-tight text-gray-900 dark:text-[#f7f8f8] sm:text-3xl">
                    {{ __('admin-users.title') }}
                </h1>
                <p class="text-gray-500 dark:text-gray-400">Manage user accounts and permissions.</p>
            </div>

            <div class="flex w-full flex-wrap items-center gap-4 md:w-auto">
                <a
                    href="{{ route('admin.users.create') }}"
                    class="rounded-full bg-gray-900 px-6 py-2.5 text-sm font-medium text-white shadow-sm transition-all hover:bg-gray-800 active:scale-[0.98] dark:bg-white dark:text-gray-900 dark:hover:bg-gray-100"
                >
                    {{ __('admin-users.create') }}
                </a>
            </div>
        </div>

        <x-ui.filter-bar
            :action="route('admin.users.index')"
            :filters="$filterDefinitions"
            :search-placeholder="__('admin-users.search_placeholder')"
            noun="users"
            :result-count="$users->total()"
            :total-count="$totalCount"
        />

        <!-- Table -->
        <div class="overflow-x-auto rounded-xl border border-gray-200/80 bg-white shadow-xs dark:border-[#23252a] dark:bg-[#0f1011]">
            <table class="w-full min-w-[800px]">
                <thead>
                    <tr class="border-b border-gray-200/80 bg-[#f5f6f6]/70 dark:border-[#23252a] dark:bg-[#141516]/80">
                        <th class="px-6 py-3.5 text-left text-[11px] font-medium tracking-wider text-[#62666d] uppercase dark:text-[#8a8f98]">
                            {{ __('admin-users.user') }}
                        </th>
                        <th class="px-6 py-3.5 text-left text-[11px] font-medium tracking-wider text-[#62666d] uppercase dark:text-[#8a8f98]">
                            {{ __('admin-users.email') }}
                        </th>
                        <th class="px-6 py-3.5 text-left text-[11px] font-medium tracking-wider text-[#62666d] uppercase dark:text-[#8a8f98]">
                            {{ __('admin-users.roles') }}
                        </th>
                        <th class="px-6 py-3.5 text-right text-[11px] font-medium tracking-wider text-[#62666d] uppercase dark:text-[#8a8f98]">
                            {{ __('admin-users.actions') }}
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-[#23252a]">
                    @foreach ($users as $user)
                        <tr class="transition-colors duration-150 hover:bg-[#f5f6f6]/70 dark:hover:bg-[#18191a]/80">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-4">
                                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-gray-900 text-sm font-bold text-white dark:bg-white dark:text-gray-900">
                                        {{ $user->initials() }}
                                    </div>
                                    <div class="text-sm font-medium text-gray-900 dark:text-white">
                                        {{ $user->name }}
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-300">{{ $user->email }}</td>
                            <td class="px-6 py-4">
                                <div class="flex flex-wrap gap-2">
                                    @forelse ($user->roles as $role)
                                        <span class="rounded-full bg-gray-100 px-2.5 py-0.5 text-xs font-medium text-gray-800 dark:bg-white/10 dark:text-gray-300">
                                            {{ $role->name }}
                                        </span>
                                    @empty
                                        <span class="text-sm text-gray-500 italic dark:text-gray-400">{{ __('admin-users.no_roles') }}</span>
                                    @endforelse
                                </div>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <x-admin.row-actions
                                    :edit="route('admin.users.edit', $user)"
                                    :edit-label="__('admin-users.edit_button')"
                                    :delete="route('admin.users.destroy', $user)"
                                    :delete-ability="'manage users'"
                                    :id="$user->id"
                                    :confirm-title="__('admin-actions.delete_prompt').' '.$user->name.'?'"
                                    :confirm-note="__('admin-users.delete_note')"
                                >
                                    @can('manage user sessions')
                                        <a
                                            href="{{ route('admin.sessions.user', $user) }}"
                                            class="text-sm font-medium text-gray-500 transition-opacity hover:opacity-75 dark:text-gray-400"
                                        >
                                            {{ __('admin-sessions.nav') }}
                                        </a>
                                    @endcan
                                </x-admin.row-actions>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $users->links() }}</div>
    </div>
</x-layouts::admin>
