<x-layouts::admin title="SEO Static Routes">
    <div class="mx-auto w-full max-w-[1600px] space-y-8 py-6 sm:py-10">
        <!-- Header -->
        <div class="space-y-1">
            <h1 class="font-headline text-2xl font-semibold tracking-tight text-gray-900 dark:text-[#f7f8f8] sm:text-3xl">SEO Static Routes</h1>
            <p class="text-gray-500 dark:text-gray-400">Manage SEO meta tags for static routes.</p>
        </div>

        @include('admin.seo._tabs', ['seoTab' => 'static-routes'])

        <!-- Table -->
        <div class="overflow-x-auto rounded-xl border border-gray-200/80 bg-white shadow-xs dark:border-[#23252a] dark:bg-[#0f1011]">
            <table class="w-full min-w-[800px]">
                <thead>
                    <tr class="border-b border-gray-200/80 bg-[#f5f6f6]/70 dark:border-[#23252a] dark:bg-[#141516]/80">
                        <th class="px-6 py-3.5 text-left text-[11px] font-medium tracking-wider text-[#62666d] uppercase dark:text-[#8a8f98]">
                            Route
                        </th>
                        <th class="px-6 py-3.5 text-left text-[11px] font-medium tracking-wider text-[#62666d] uppercase dark:text-[#8a8f98]">
                            Meta Title
                        </th>
                        <th class="px-6 py-3.5 text-left text-[11px] font-medium tracking-wider text-[#62666d] uppercase dark:text-[#8a8f98]">
                            Status
                        </th>
                        <th class="px-6 py-3.5 text-left text-[11px] font-medium tracking-wider text-[#62666d] uppercase dark:text-[#8a8f98]">
                            Priority
                        </th>
                        <th class="px-6 py-3.5 text-right text-[11px] font-medium tracking-wider text-[#62666d] uppercase dark:text-[#8a8f98]">
                            Actions
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-[#23252a]">
                    @forelse ($routes as $route)
                        <tr class="transition-colors duration-150 hover:bg-[#f5f6f6]/70 dark:hover:bg-[#18191a]/80">
                            <td class="px-6 py-4">
                                <div class="text-sm font-medium text-gray-900 dark:text-white">
                                    {{ $route['route_label'] }}
                                </div>
                                <div class="font-mono text-xs text-gray-500 dark:text-gray-400">
                                    {{ $route['route_name'] }}
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-300">
                                {{ $route['meta_title'] ?: 'Not set' }}
                            </td>
                            <td class="px-6 py-4">
                                @php
                                    $statusClasses = $route['no_index'] ? 'bg-gray-100 text-gray-800 dark:bg-gray-800 dark:text-gray-400' : ($route['exists'] ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/30 dark:text-emerald-400' : 'bg-gray-100 text-gray-800 dark:bg-gray-800 dark:text-gray-400');
                                    $statusText = $route['no_index'] ? 'No Index' : ($route['exists'] ? 'Configured' : 'Default');
                                @endphp
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-medium {{ $statusClasses }}">
                                    {{ $statusText }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-300">
                                {{ $route['priority'] }}
                                <span class="text-xs text-gray-500">({{ $route['changefreq'] }})</span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <x-admin.row-actions
                                    :edit="route($route['exists'] ? 'admin.seo.edit' : 'admin.seo.create', $route['exists'] ? $route['id'] : ['route_name' => $route['route_name']])"
                                    :edit-label="$route['exists'] ? 'Edit' : 'Configure'"
                                    :id="$route['exists'] ? $route['id'] : $route['route_name']"
                                />
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-gray-500 dark:text-gray-400">
                                No static routes configured.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-layouts::admin>
