<x-layouts::admin title="Edit Role">
    <div class="min-h-screen bg-[#f6f7f7] text-gray-900 dark:bg-transparent dark:text-gray-900 dark:text-white">
        <div class="mx-auto w-full max-w-[1440px] space-y-6 px-4 py-6 sm:px-6 sm:py-8 lg:px-8">
            <!-- Top Navigation / Breadcrumb Bar -->
            <div class="flex flex-col gap-4 border-b border-gray-200 dark:border-white/10 pb-6 sm:flex-row sm:items-center sm:justify-between">
                <div class="space-y-2">
                    <div class="flex items-center gap-2 text-xs font-medium tracking-[0.04em] text-gray-500 dark:text-gray-400">
                        <a
                            href="{{ route('admin.roles.index') }}"
                            class="inline-flex items-center gap-1.5 rounded-md px-2 py-1 text-gray-500 dark:text-gray-400 transition-colors hover:bg-gray-100 dark:hover:bg-white/10 hover:text-gray-900 dark:text-white"
                        >
                            <svg class="h-3.5 w-3.5" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5">
                                <path d="M10 12L6 8l4-4" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            Roles
                        </a>
                        <span class="text-gray-400 dark:text-gray-500">/</span>
                        <span class="text-gray-700 dark:text-gray-300">Edit</span>
                        <span class="ml-1 inline-flex items-center rounded-full border border-gray-200 bg-[#f5f6f6] dark:border-gray-200 dark:border-white/10 dark:bg-white/5 px-2 py-0.5 font-mono text-[11px] text-gray-500 dark:text-gray-400">
                            #{{ $role->id }}
                        </span>
                    </div>

                    <h1 class="text-[28px] font-semibold leading-[1.2] tracking-[-0.02em] text-gray-900 dark:text-white">
                        {{ $role->name ?: 'Edit Role' }}
                    </h1>
                    <p class="text-sm leading-relaxed text-gray-500 dark:text-gray-400">
                        Modify role details and assigned permissions.
                    </p>
                </div>

                <div class="flex items-center gap-3">
                    <a
                        href="{{ route('admin.roles.index') }}"
                        class="inline-flex items-center justify-center rounded-lg border border-gray-200 bg-white dark:border-gray-200 dark:border-white/10 dark:bg-[#0A0A0F] px-3.5 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 transition-colors hover:border-gray-300 dark:hover:border-white/20 hover:bg-gray-100 dark:hover:bg-white/10 hover:text-gray-900 dark:text-white"
                    >
                        Cancel
                    </a>
                    <button
                        type="submit"
                        form="edit-role-form"
                        class="inline-flex items-center justify-center gap-2 rounded-lg bg-[var(--accent)] px-4 py-2 text-sm font-medium text-white shadow-sm transition-all hover:bg-[var(--accent-hover)] focus:outline-none focus:ring-2 focus:ring-[var(--accent)]/50"
                    >
                        Update Role
                    </button>
                </div>
            </div>

            @if ($errors->any())
                <div class="rounded-xl border border-red-500/30 bg-red-500/10 p-4 text-sm text-red-200">
                    <p class="font-medium text-red-100">Please fix the following issues:</p>
                    <ul class="mt-2 list-disc space-y-1 pl-5 text-xs text-red-200/90">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
                <div class="space-y-6 lg:col-span-8">
                    <form
                        id="edit-role-form"
                        method="POST"
                        action="{{ route('admin.roles.update', $role) }}"
                        class="space-y-6 rounded-xl border border-gray-200 bg-white dark:border-gray-200 dark:border-white/10 dark:bg-[#0A0A0F] p-5 sm:p-6"
                    >
                        @csrf
                        @method('PUT')

                        <div class="border-b border-gray-200 dark:border-white/10 pb-4">
                            <h2 class="text-base font-medium tracking-[-0.01em] text-gray-900 dark:text-white">Role Configuration</h2>
                            <p class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">Role identifier and permission matrix.</p>
                        </div>

                        <div>
                            <label for="name" class="mb-2 block text-xs font-medium uppercase tracking-[0.04em] text-gray-500 dark:text-gray-400">
                                Role Name <span class="text-[var(--accent)]">*</span>
                            </label>
                            <input
                                id="name"
                                type="text"
                                name="name"
                                value="{{ old('name', $role->name) }}"
                                required
                                class="w-full rounded-lg border border-gray-200 bg-[#f5f6f6] dark:border-gray-200 dark:border-white/10 dark:bg-white/5 px-3.5 py-2.5 text-sm text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500 transition-colors outline-none focus:border-[var(--accent)] focus:ring-2 focus:ring-[var(--accent)]/25"
                            />
                        </div>

                        <div>
                            <label class="mb-3 block text-xs font-medium uppercase tracking-[0.04em] text-gray-500 dark:text-gray-400">
                                Permissions
                            </label>
                            <div class="max-h-72 space-y-1.5 overflow-y-auto rounded-lg border border-gray-200 bg-[#f5f6f6] dark:border-gray-200 dark:border-white/10 dark:bg-white/5 p-3">
                                @foreach ($permissions as $permission)
                                    <x-ui.checkbox
                                        :id="'permission-' . $permission->id"
                                        name="permissions[]"
                                        value="{{ $permission->name }}"
                                        :checked="$role->permissions->contains('name', $permission->name)"
                                        label="{{ $permission->name }}"
                                        class="w-full rounded-md px-2.5 py-2 transition-colors hover:bg-gray-100 dark:hover:bg-white/10"
                                    />
                                @endforeach
                            </div>
                        </div>
                    </form>
                </div>

                <div class="space-y-6 lg:col-span-4">
                    <section class="rounded-xl border border-gray-200 bg-white dark:border-gray-200 dark:border-white/10 dark:bg-[#0A0A0F] p-5 sm:p-6">
                        <div class="mb-5 flex items-center justify-between border-b border-gray-200 dark:border-white/10 pb-4">
                            <h2 class="text-base font-medium tracking-[-0.01em] text-gray-900 dark:text-white">Actions</h2>
                            <span class="rounded-full border border-gray-200 bg-[#f5f6f6] dark:border-gray-200 dark:border-white/10 dark:bg-white/5 px-2.5 py-0.5 text-[11px] font-medium text-gray-500 dark:text-gray-400">
                                Config
                            </span>
                        </div>

                        <button
                            type="submit"
                            form="edit-role-form"
                            class="w-full rounded-lg bg-[var(--accent)] px-4 py-2.5 text-sm font-medium text-white shadow-sm transition-all hover:bg-[var(--accent-hover)] focus:outline-none focus:ring-2 focus:ring-[var(--accent)]/50"
                        >
                            Update Role
                        </button>
                    </section>

                    <section class="rounded-xl border border-gray-200 bg-white dark:border-gray-200 dark:border-white/10 dark:bg-[#0A0A0F] p-5 sm:p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="text-sm font-medium text-gray-900 dark:text-white">Danger Zone</h3>
                                <p class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">Permanently delete this role.</p>
                            </div>
                            <form
                                action="{{ route('admin.roles.destroy', $role) }}"
                                method="POST"
                                onsubmit="return confirm('Are you sure?');"
                            >
                                @csrf
                                @method('DELETE')
                                <button
                                    type="submit"
                                    class="rounded-lg border border-red-500/30 bg-red-500/10 px-3 py-1.5 text-xs font-medium text-red-400 transition-colors hover:bg-red-500/20 hover:text-red-300"
                                >
                                    Delete Role
                                </button>
                            </form>
                        </div>
                    </section>
                </div>
            </div>
        </div>
    </div>
</x-layouts::admin>
