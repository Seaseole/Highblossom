<x-layouts::admin title="Navigation">
    <div class="mx-auto w-full max-w-[1200px] space-y-8 py-6 sm:py-10">
        <div class="space-y-1">
            <h1 class="font-headline text-2xl font-semibold tracking-tight text-gray-900 dark:text-[#f7f8f8] sm:text-3xl">Navigation</h1>
            <p class="text-gray-500 dark:text-gray-400">
                Frontend menus. A template asks for a menu by its machine name, so renaming the label never breaks the layout.
            </p>
        </div>

        @if ($errors->any())
            <div class="rounded-2xl border border-red-200 bg-red-50 p-4 text-sm text-red-700 dark:border-red-500/20 dark:bg-red-500/10 dark:text-red-300">
                <ul class="list-inside list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
            <div class="lg:col-span-2 overflow-x-auto rounded-xl border border-gray-200/80 bg-white shadow-xs dark:border-[#23252a] dark:bg-[#0f1011]">
                <table class="w-full min-w-[560px]">
                    <thead>
                        <tr class="border-b border-gray-200/80 bg-[#f5f6f6]/70 dark:border-[#23252a] dark:bg-[#141516]/80">
                            <th class="px-6 py-3.5 text-left text-[11px] font-medium tracking-wider text-[#62666d] uppercase dark:text-[#8a8f98]">Menu</th>
                            <th class="px-6 py-3.5 text-left text-[11px] font-medium tracking-wider text-[#62666d] uppercase dark:text-[#8a8f98]">Machine name</th>
                            <th class="px-6 py-3.5 text-left text-[11px] font-medium tracking-wider text-[#62666d] uppercase dark:text-[#8a8f98]">Links</th>
                            <th class="px-6 py-3.5 text-right text-[11px] font-medium tracking-wider text-[#62666d] uppercase dark:text-[#8a8f98]">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-[#23252a]">
                        @forelse ($menus as $menu)
                            <tr class="transition-colors duration-150 hover:bg-[#f5f6f6]/70 dark:hover:bg-[#18191a]/80">
                                <td class="px-6 py-4 text-sm font-medium text-gray-900 dark:text-white">{{ $menu->label }}</td>
                                <td class="px-6 py-4 font-mono text-xs text-gray-500 dark:text-gray-400">{{ $menu->name }}</td>
                                <td class="px-6 py-4 font-mono text-sm tabular-nums text-gray-600 dark:text-gray-300">{{ $menu->items_count }}</td>
                                <td class="px-6 py-4 text-right">
                                <x-admin.row-actions
                                    :edit="route('admin.navigation.edit', $menu)"
                                    :edit-label="'Edit links'"
                                    :delete="route('admin.navigation.destroy', $menu)"
                                    :id="$menu->id"
                                    :confirm-title="__('admin-actions.delete_prompt').' '.$menu->label.'?'"
                                    :confirm-note="'The menu and every link inside it are removed.'"
                                />
                            </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-12 text-center text-sm text-gray-500 dark:text-gray-400">
                                    No menus yet. Create one on the right to start driving a template from the database.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <section class="space-y-5 rounded-3xl border border-gray-200 bg-white p-4 shadow-sm sm:p-6 dark:border-white/10 dark:bg-[#0A0A0F]">
                <h2 class="text-sm font-semibold tracking-wider text-gray-500 uppercase">New menu</h2>

                <form method="POST" action="{{ route('admin.navigation.store') }}" class="space-y-4">
                    @csrf

                    <div>
                        <label for="menu-label" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">Label</label>
                        <input
                            id="menu-label"
                            type="text"
                            name="label"
                            value="{{ old('label') }}"
                            placeholder="Main navigation"
                            required
                            class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm transition-all outline-none focus:ring-2 focus:ring-gray-900 dark:border-white/10 dark:bg-white/5 dark:focus:ring-white"
                        />
                    </div>

                    <div>
                        <label for="menu-name" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Machine name
                            <span class="font-normal text-gray-400">— what the template asks for</span>
                        </label>
                        <input
                            id="menu-name"
                            type="text"
                            name="name"
                            value="{{ old('name') }}"
                            placeholder="main"
                            required
                            class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-2.5 font-mono text-sm transition-all outline-none focus:ring-2 focus:ring-gray-900 dark:border-white/10 dark:bg-white/5 dark:focus:ring-white"
                        />
                    </div>

                    <button
                        type="submit"
                        class="w-full rounded-full bg-gray-900 px-6 py-2.5 text-sm font-medium text-white shadow-sm transition-all hover:bg-gray-800 active:scale-[0.98] dark:bg-white dark:text-gray-900 dark:hover:bg-gray-100"
                    >
                        Create menu
                    </button>
                </form>

                <p class="text-xs text-gray-500 dark:text-gray-400">
                    Render one in a template with <code class="font-mono">&lt;x-site.menu name="main" /&gt;</code>.
                </p>
            </section>
        </div>
    </div>
</x-layouts::admin>
