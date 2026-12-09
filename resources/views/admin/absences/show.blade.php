<x-layouts::admin title="Staff Absence Details">
    <div class="min-h-screen bg-[#f6f7f7] text-gray-900 dark:bg-transparent dark:text-white">
        <div class="mx-auto w-full max-w-[1440px] space-y-6 px-4 py-6 sm:px-6 sm:py-8 lg:px-8">
            <!-- Top Navigation / Breadcrumb Bar -->
            <div class="flex flex-col gap-4 border-b border-gray-200 pb-6 sm:flex-row sm:items-center sm:justify-between dark:border-white/10">
                <div class="space-y-2">
                    <div class="flex items-center gap-2 text-xs font-medium tracking-[0.04em] text-gray-500 dark:text-gray-400">
                        <a
                            href="{{ route('admin.absences.index') }}"
                            class="inline-flex items-center gap-1.5 rounded-md px-2 py-1 text-gray-500 transition-colors hover:bg-gray-100 hover:text-gray-900 dark:text-gray-400 dark:hover:bg-white/10 dark:hover:text-white"
                        >
                            <svg class="h-3.5 w-3.5" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5">
                                <path d="M10 12L6 8l4-4" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            Staff Absences
                        </a>
                        <span class="text-gray-400 dark:text-gray-500">/</span>
                        <span class="text-gray-700 dark:text-gray-300">Details</span>
                        <span class="ml-1 inline-flex items-center rounded-full border border-gray-200 bg-[#f5f6f6] px-2 py-0.5 font-mono text-[11px] text-gray-500 dark:border-white/10 dark:bg-white/5 dark:text-gray-400">
                            #{{ $absence->id }}
                        </span>
                    </div>

                    <h1 class="text-[28px] font-semibold leading-[1.2] tracking-[-0.02em] text-gray-900 dark:text-white">
                        Staff Absence #{{ $absence->id }}
                    </h1>
                    <p class="text-sm leading-relaxed text-gray-500 dark:text-gray-400">
                        Scheduled absence window, assigned staff member, and reason.
                    </p>
                </div>

                <div class="flex items-center gap-3">
                    <a
                        href="{{ route('admin.absences.index') }}"
                        class="inline-flex items-center justify-center rounded-lg border border-gray-200 bg-white px-3.5 py-2 text-sm font-medium text-gray-700 transition-colors hover:border-gray-300 hover:bg-gray-100 hover:text-gray-900 dark:border-white/10 dark:bg-[#0A0A0F] dark:text-gray-300 dark:hover:border-white/20 dark:hover:bg-white/10 dark:hover:text-white"
                    >
                        Back to List
                    </a>
                </div>
            </div>

            <!-- Content Grid -->
            <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
                <!-- Schedule Card -->
                <section class="rounded-xl border border-gray-200 bg-white p-5 sm:p-6 lg:col-span-6 dark:border-white/10 dark:bg-[#0A0A0F]">
                    <div class="mb-5 flex items-center justify-between border-b border-gray-200 pb-4 dark:border-white/10">
                        <h2 class="text-base font-medium tracking-[-0.01em] text-gray-900 dark:text-white">Schedule</h2>
                        <span class="rounded-full border border-gray-200 bg-[#f5f6f6] px-2.5 py-0.5 font-mono text-[11px] text-gray-500 dark:border-white/10 dark:bg-white/5 dark:text-gray-400">
                            {{ $absence->starts_at->diffInDays($absence->ends_at) }} days
                        </span>
                    </div>

                    <dl class="space-y-4">
                        <div class="space-y-1">
                            <dt class="text-xs font-medium uppercase tracking-[0.04em] text-gray-500 dark:text-gray-400">Start Date</dt>
                            <dd class="text-sm font-medium text-gray-900 dark:text-white">
                                {{ $absence->starts_at->format('F j, Y g:i A') }}
                            </dd>
                        </div>
                        <div class="space-y-1">
                            <dt class="text-xs font-medium uppercase tracking-[0.04em] text-gray-500 dark:text-gray-400">End Date</dt>
                            <dd class="text-sm font-medium text-gray-900 dark:text-white">
                                {{ $absence->ends_at->format('F j, Y g:i A') }}
                            </dd>
                        </div>
                        <div class="space-y-1">
                            <dt class="text-xs font-medium uppercase tracking-[0.04em] text-gray-500 dark:text-gray-400">Duration</dt>
                            <dd class="text-sm font-medium text-gray-900 dark:text-white">
                                {{ $absence->starts_at->diffInDays($absence->ends_at) }} days
                            </dd>
                        </div>
                    </dl>
                </section>

                <!-- Staff Information Card -->
                <section class="rounded-xl border border-gray-200 bg-white p-5 sm:p-6 lg:col-span-6 dark:border-white/10 dark:bg-[#0A0A0F]">
                    <div class="mb-5 flex items-center justify-between border-b border-gray-200 pb-4 dark:border-white/10">
                        <h2 class="text-base font-medium tracking-[-0.01em] text-gray-900 dark:text-white">Staff Information</h2>
                        <span class="rounded-full border border-gray-200 bg-[#f5f6f6] px-2.5 py-0.5 text-[11px] font-medium text-gray-500 dark:border-white/10 dark:bg-white/5 dark:text-gray-400">
                            Team
                        </span>
                    </div>

                    <dl class="space-y-4">
                        @if ($absence->staff)
                            <div class="space-y-1">
                                <dt class="text-xs font-medium uppercase tracking-[0.04em] text-gray-500 dark:text-gray-400">Staff Member</dt>
                                <dd class="text-sm font-medium text-gray-900 dark:text-white">
                                    {{ $absence->staff->name }}
                                </dd>
                                <dd class="font-mono text-xs text-gray-500 dark:text-gray-400">{{ $absence->staff->email }}</dd>
                            </div>
                        @else
                            <div class="space-y-1">
                                <dt class="text-xs font-medium uppercase tracking-[0.04em] text-gray-500 dark:text-gray-400">Staff Member</dt>
                                <dd class="text-sm font-medium italic text-gray-500 dark:text-gray-400">Not assigned</dd>
                            </div>
                        @endif
                    </dl>
                </section>

                <!-- Reason Card -->
                <section class="rounded-xl border border-gray-200 bg-white p-5 sm:p-6 lg:col-span-12 dark:border-white/10 dark:bg-[#0A0A0F]">
                    <div class="mb-5 flex items-center justify-between border-b border-gray-200 pb-4 dark:border-white/10">
                        <h2 class="text-base font-medium tracking-[-0.01em] text-gray-900 dark:text-white">Reason</h2>
                        <span class="rounded-full border border-gray-200 bg-[#f5f6f6] px-2.5 py-0.5 text-[11px] font-medium text-gray-500 dark:border-white/10 dark:bg-white/5 dark:text-gray-400">
                            Notes
                        </span>
                    </div>
                    <p class="rounded-lg border border-gray-200 bg-[#f5f6f6] p-4 text-sm leading-relaxed text-gray-700 dark:border-white/10 dark:bg-white/5 dark:text-gray-300">
                        {{ $absence->reason }}
                    </p>
                </section>
            </div>
        </div>
    </div>
</x-layouts::admin>
