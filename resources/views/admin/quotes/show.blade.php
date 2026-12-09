<x-layouts::admin title="Quote Details">
    <div class="min-h-screen bg-[#f6f7f7] text-gray-900 dark:bg-transparent dark:text-white">
        <div class="mx-auto w-full max-w-[1440px] space-y-6 px-4 py-6 sm:px-6 sm:py-8 lg:px-8">
            <!-- Top Navigation / Breadcrumb Bar -->
            <div class="flex flex-col gap-4 border-b border-gray-200 pb-6 sm:flex-row sm:items-center sm:justify-between dark:border-white/10">
                <div class="space-y-2">
                    <div class="flex items-center gap-2 text-xs font-medium tracking-[0.04em] text-gray-500 dark:text-gray-400">
                        <a
                            href="{{ route('admin.quotes.index') }}"
                            class="inline-flex items-center gap-1.5 rounded-md px-2 py-1 text-gray-500 transition-colors hover:bg-gray-100 hover:text-gray-900 dark:text-gray-400 dark:hover:bg-white/10 dark:hover:text-white"
                        >
                            <svg class="h-3.5 w-3.5" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5">
                                <path d="M10 12L6 8l4-4" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            Quotes
                        </a>
                        <span class="text-gray-400 dark:text-gray-500">/</span>
                        <span class="text-gray-700 dark:text-gray-300">Details</span>
                        <span class="ml-1 inline-flex items-center rounded-full border border-gray-200 bg-[#f5f6f6] px-2 py-0.5 font-mono text-[11px] text-gray-500 dark:border-white/10 dark:bg-white/5 dark:text-gray-400">
                            #{{ $quote->id }}
                        </span>
                    </div>

                    <div class="flex flex-wrap items-center gap-3">
                        <h1 class="text-[28px] font-semibold leading-[1.2] tracking-[-0.02em] text-gray-900 dark:text-white">
                            Quote #{{ $quote->id }}
                        </h1>
                        @php
                            $statusColors = [
                                'pending' => 'border-blue-500/30 bg-blue-500/10 text-blue-600 dark:text-blue-400',
                                'contacted' => 'border-amber-500/30 bg-amber-500/10 text-amber-600 dark:text-amber-400',
                                'completed' => 'border-emerald-500/30 bg-emerald-500/10 text-emerald-600 dark:text-emerald-400',
                                'cancelled' => 'border-gray-200 bg-[#f5f6f6] text-gray-600 dark:border-white/10 dark:bg-white/5 dark:text-gray-400',
                            ];
                        @endphp
                        <span class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-medium {{ $statusColors[$quote->status] ?? 'border-gray-200 bg-[#f5f6f6] text-gray-600 dark:border-white/10 dark:bg-white/5 dark:text-gray-400' }}">
                            {{ ucfirst($quote->status) }}
                        </span>
                    </div>

                    <p class="text-sm leading-relaxed text-gray-500 dark:text-gray-400">
                        Received on {{ $quote->created_at->format('F j, Y \a\t g:i A') }}
                    </p>
                </div>

                <div class="flex items-center gap-3">
                    <a
                        href="{{ route('admin.quotes.index') }}"
                        class="inline-flex items-center justify-center rounded-lg border border-gray-200 bg-white px-3.5 py-2 text-sm font-medium text-gray-700 transition-colors hover:border-gray-300 hover:bg-gray-100 hover:text-gray-900 dark:border-white/10 dark:bg-[#0A0A0F] dark:text-gray-300 dark:hover:border-white/20 dark:hover:bg-white/10 dark:hover:text-white"
                    >
                        Back to Quotes
                    </a>
                </div>
            </div>

            <!-- Content -->
            <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
                <div class="space-y-6 lg:col-span-8">
                    <!-- Customer Info -->
                    <section class="rounded-xl border border-gray-200 bg-white p-5 sm:p-6 dark:border-white/10 dark:bg-[#0A0A0F]">
                        <div class="mb-5 flex items-center justify-between border-b border-gray-200 pb-4 dark:border-white/10">
                            <h2 class="text-base font-medium tracking-[-0.01em] text-gray-900 dark:text-white">Customer Information</h2>
                            <span class="rounded-full border border-gray-200 bg-[#f5f6f6] px-2.5 py-0.5 text-[11px] font-medium text-gray-500 dark:border-white/10 dark:bg-white/5 dark:text-gray-400">
                                Contact
                            </span>
                        </div>
                        {{-- Same masked-chip treatment as the booking desk: covered by CSS default,
                             click or Enter reveals for a few seconds, the group counts what is hidden. --}}
                        <x-ui.pii-group label="Customer personal data">
                            <div class="flex flex-wrap items-center gap-3">
                                <x-ui.pii-field type="name" :value="$quote->name" label="Customer name" />
                                <x-ui.pii-field type="phone" :value="$quote->phone" label="Customer phone number" />
                                @if ($quote->email)
                                    <x-ui.pii-field type="email" :value="$quote->email" label="Customer email address" />
                                @endif
                            </div>
                        </x-ui.pii-group>
                    </section>

                    <!-- Asset Specs -->
                    <section class="rounded-xl border border-gray-200 bg-white p-5 sm:p-6 dark:border-white/10 dark:bg-[#0A0A0F]">
                        <div class="mb-5 flex items-center justify-between border-b border-gray-200 pb-4 dark:border-white/10">
                            <h2 class="text-base font-medium tracking-[-0.01em] text-gray-900 dark:text-white">Project Specifications</h2>
                            <span class="rounded-full border border-gray-200 bg-[#f5f6f6] px-2.5 py-0.5 text-[11px] font-medium text-gray-500 dark:border-white/10 dark:bg-white/5 dark:text-gray-400">
                                Vehicle
                            </span>
                        </div>
                        <dl class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                            <div class="space-y-1">
                                <dt class="text-xs font-medium uppercase tracking-[0.04em] text-gray-500 dark:text-gray-400">Vehicle Type</dt>
                                <dd class="text-sm font-medium text-gray-900 dark:text-white">
                                    {{ $quote->vehicle_type }}
                                </dd>
                            </div>
                            <div class="space-y-1">
                                <dt class="text-xs font-medium uppercase tracking-[0.04em] text-gray-500 dark:text-gray-400">Make & Model</dt>
                                <dd class="text-sm font-medium text-gray-900 dark:text-white">
                                    {{ $quote->make_model ?? '—' }}
                                </dd>
                            </div>
                            <div class="space-y-1">
                                <dt class="text-xs font-medium uppercase tracking-[0.04em] text-gray-500 dark:text-gray-400">Glass Material</dt>
                                <dd class="text-sm font-medium text-gray-900 dark:text-white">
                                    {{ $quote->glassType->name ?? 'Unspecified' }}
                                </dd>
                            </div>
                            <div class="space-y-1">
                                <dt class="text-xs font-medium uppercase tracking-[0.04em] text-gray-500 dark:text-gray-400">Service Type</dt>
                                <dd class="text-sm font-medium text-gray-900 dark:text-white">
                                    {{ $quote->serviceType->name ?? 'Unspecified' }}
                                </dd>
                            </div>
                        </dl>
                    </section>
                </div>

                <div class="space-y-6 lg:col-span-4">
                    <!-- Update Status -->
                    <section class="rounded-xl border border-gray-200 bg-white p-5 sm:p-6 dark:border-white/10 dark:bg-[#0A0A0F]">
                        <div class="mb-5 flex items-center justify-between border-b border-gray-200 pb-4 dark:border-white/10">
                            <h2 class="text-base font-medium tracking-[-0.01em] text-gray-900 dark:text-white">Update Status</h2>
                            <span class="rounded-full border border-gray-200 bg-[#f5f6f6] px-2.5 py-0.5 text-[11px] font-medium text-gray-500 dark:border-white/10 dark:bg-white/5 dark:text-gray-400">
                                Workflow
                            </span>
                        </div>
                        <form action="{{ route('admin.quotes.updateStatus', $quote) }}" method="POST" class="space-y-4">
                            @csrf
                            @method('PUT')
                            <select
                                name="status"
                                class="w-full rounded-lg border border-gray-200 bg-[#f5f6f6] px-3.5 py-2.5 text-sm text-gray-900 transition-colors outline-none focus:border-[var(--accent)] focus:ring-2 focus:ring-[var(--accent)]/25 dark:border-white/10 dark:bg-white/5 dark:text-white"
                            >
                                @foreach (['pending', 'contacted', 'completed', 'cancelled'] as $s)
                                    <option value="{{ $s }}" {{ $quote->status === $s ? 'selected' : '' }}>
                                        {{ ucfirst($s) }}
                                    </option>
                                @endforeach
                            </select>
                            <button
                                type="submit"
                                class="w-full rounded-lg bg-[var(--accent)] px-4 py-2.5 text-sm font-medium text-white shadow-sm transition-all hover:bg-[var(--accent-hover)] focus:outline-none focus:ring-2 focus:ring-[var(--accent)]/50"
                            >
                                Save Status
                            </button>
                        </form>
                    </section>
                        <button
                            type="submit"
                            class="w-full rounded-full bg-gray-900 px-6 py-2.5 text-sm font-medium text-white shadow-sm transition-all hover:bg-gray-800 active:scale-[0.98] dark:bg-white dark:text-gray-900 dark:hover:bg-gray-100"
                        >
                            Update Status
                        </button>
                    </form>
                </div>

                <!-- Delete -->
                <form
                    action="{{ route('admin.quotes.destroy', $quote) }}"
                    method="POST"
                    onsubmit="return confirm('Are you sure you want to delete this quote request?');"
                >
                    @csrf
                    @method('DELETE')
                    <button
                        type="submit"
                        class="w-full text-sm font-medium text-red-600 transition-opacity hover:opacity-75 dark:text-red-400"
                    >
                        Delete Request
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-layouts::admin>
