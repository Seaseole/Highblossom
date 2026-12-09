<x-layouts::admin :title="'Edit '.$page->title">
    <div class="min-h-screen bg-[#f6f7f7] text-gray-900 dark:bg-transparent dark:text-gray-900 dark:text-white">
        <div class="mx-auto w-full max-w-[1440px] space-y-6 px-4 py-6 sm:px-6 sm:py-8 lg:px-8">
            <!-- Top Navigation / Breadcrumb Bar -->
            <div class="flex flex-col gap-4 border-b border-gray-200 dark:border-white/10 pb-6 sm:flex-row sm:items-center sm:justify-between">
                <div class="space-y-2">
                    <div class="flex items-center gap-2 text-xs font-medium tracking-[0.04em] text-gray-500 dark:text-gray-400">
                        <a
                            href="{{ route('admin.pages.index') }}"
                            class="inline-flex items-center gap-1.5 rounded-md px-2 py-1 text-gray-500 dark:text-gray-400 transition-colors hover:bg-gray-100 dark:hover:bg-white/10 hover:text-gray-900 dark:text-white"
                        >
                            <svg class="h-3.5 w-3.5" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5">
                                <path d="M10 12L6 8l4-4" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            Pages
                        </a>
                        <span class="text-gray-400 dark:text-gray-500">/</span>
                        <span class="text-gray-700 dark:text-gray-300">Edit</span>
                    </div>

                    <h1 class="text-[28px] font-semibold leading-[1.2] tracking-[-0.02em] text-gray-900 dark:text-white">
                        {{ $page->title }}
                    </h1>
                    <p class="font-mono text-xs text-gray-500 dark:text-gray-400">/{{ $page->slug }}</p>
                </div>

                <div class="flex items-center gap-3">
                    <a
                        href="{{ route('admin.pages.preview', $page) }}"
                        target="_blank"
                        rel="noopener"
                        class="inline-flex items-center justify-center rounded-lg border border-gray-200 bg-white dark:border-gray-200 dark:border-white/10 dark:bg-[#0A0A0F] px-3.5 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 transition-colors hover:border-gray-300 dark:hover:border-white/20 hover:bg-gray-100 dark:hover:bg-white/10 hover:text-gray-900 dark:text-white"
                    >
                        Preview
                    </a>
                    <a
                        href="{{ route('admin.pages.index') }}"
                        class="inline-flex items-center justify-center rounded-lg border border-gray-200 bg-white dark:border-gray-200 dark:border-white/10 dark:bg-[#0A0A0F] px-3.5 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 transition-colors hover:border-gray-300 dark:hover:border-white/20 hover:bg-gray-100 dark:hover:bg-white/10 hover:text-gray-900 dark:text-white"
                    >
                        Back to Pages
                    </a>
                </div>
            </div>

            @include('admin.pages._form', [
                'action' => route('admin.pages.update', $page),
                'method' => 'PUT',
                'submitLabel' => 'Save Page',
            ])

            {{-- Revision history: every save keeps the state it replaced. --}}
            <section class="rounded-xl border border-gray-200 bg-white dark:border-gray-200 dark:border-white/10 dark:bg-[#0A0A0F] p-5 sm:p-6">
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-gray-200 dark:border-white/10 pb-4">
                    <h2 class="text-base font-medium tracking-[-0.01em] text-gray-900 dark:text-white">Revision History</h2>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Saving the page stores the previous state here.</p>
                </div>

                @if ($page->revisions->isEmpty())
                    <p class="mt-4 text-sm text-gray-500 dark:text-gray-400">
                        No revisions yet. The first save after this one will appear here.
                    </p>
                @else
                    <ul class="mt-4 divide-y divide-gray-200 dark:divide-white/10">
                        @foreach ($page->revisions as $revision)
                            <li class="flex flex-wrap items-center justify-between gap-3 py-3">
                                <div>
                                    <p class="text-sm font-medium text-gray-900 dark:text-white">{{ $revision->label() }}</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">
                                        {{ $revision->creator?->name ?? 'Unknown user' }}
                                        · {{ count($revision->snapshot['blocks'] ?? []) }} blocks
                                    </p>
                                </div>
                                <form method="POST" action="{{ route('admin.pages.revisions.restore', [$page, $revision]) }}" onsubmit="return confirm('Restore this revision? The current state is kept in the history.');">
                                    @csrf
                                    <button type="submit" class="rounded-lg border border-gray-200 bg-[#f5f6f6] dark:border-gray-200 dark:border-white/10 dark:bg-white/5 px-3 py-1.5 text-xs font-medium text-gray-700 dark:text-gray-300 transition-colors hover:border-[var(--accent)] hover:text-gray-900 dark:text-white">
                                        Restore
                                    </button>
                                </form>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>
        </div>
    </div>
</x-layouts::admin>
