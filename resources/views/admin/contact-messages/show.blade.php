<x-layouts::admin title="Message Details">
    <div class="min-h-screen bg-[#f6f7f7] text-gray-900 dark:bg-transparent dark:text-white">
        <div class="mx-auto w-full max-w-[1440px] space-y-6 px-4 py-6 sm:px-6 sm:py-8 lg:px-8">
            <!-- Top Navigation / Breadcrumb Bar -->
            <div class="flex flex-col gap-4 border-b border-gray-200 pb-6 sm:flex-row sm:items-center sm:justify-between dark:border-white/10">
                <div class="space-y-2">
                    <div class="flex items-center gap-2 text-xs font-medium tracking-[0.04em] text-gray-500 dark:text-gray-400">
                        <a
                            href="{{ route('admin.contact-messages.index') }}"
                            class="inline-flex items-center gap-1.5 rounded-md px-2 py-1 text-gray-500 transition-colors hover:bg-gray-100 hover:text-gray-900 dark:text-gray-400 dark:hover:bg-white/10 dark:hover:text-white"
                        >
                            <svg class="h-3.5 w-3.5" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5">
                                <path d="M10 12L6 8l4-4" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            Messages
                        </a>
                        <span class="text-gray-400 dark:text-gray-500">/</span>
                        <span class="text-gray-700 dark:text-gray-300">Details</span>
                    </div>

                    <div class="flex flex-wrap items-center gap-3">
                        <h1 class="text-[28px] font-semibold leading-[1.2] tracking-[-0.02em] text-gray-900 dark:text-white">
                            {{ $message->subject }}
                        </h1>
                        <span class="inline-flex items-center gap-1.5 rounded-full border px-2.5 py-0.5 text-xs font-medium {{ $message->is_read ? 'border-gray-200 bg-[#f5f6f6] text-gray-600 dark:border-white/10 dark:bg-white/5 dark:text-gray-400' : 'border-amber-500/30 bg-amber-500/10 text-amber-600 dark:text-amber-400' }}">
                            <span class="h-1.5 w-1.5 rounded-full {{ $message->is_read ? 'bg-gray-400' : 'bg-amber-500' }}"></span>
                            {{ $message->is_read ? 'Read' : 'Unread' }}
                        </span>
                    </div>

                    <p class="text-sm leading-relaxed text-gray-500 dark:text-gray-400">
                        Received {{ $message->created_at->format('F j, Y \a\t g:i A') }}
                    </p>
                </div>

                <div class="flex items-center gap-3">
                    <a
                        href="{{ route('admin.contact-messages.index') }}"
                        class="inline-flex items-center justify-center rounded-lg border border-gray-200 bg-white px-3.5 py-2 text-sm font-medium text-gray-700 transition-colors hover:border-gray-300 hover:bg-gray-100 hover:text-gray-900 dark:border-white/10 dark:bg-[#0A0A0F] dark:text-gray-300 dark:hover:border-white/20 dark:hover:bg-white/10 dark:hover:text-white"
                    >
                        Back to Messages
                    </a>
                </div>
            </div>

            <!-- Content Grid -->
            <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
                <div class="space-y-6 lg:col-span-8">
                    <!-- Sender Information -->
                    <section class="rounded-xl border border-gray-200 bg-white p-5 sm:p-6 dark:border-white/10 dark:bg-[#0A0A0F]">
                        <div class="mb-5 flex items-center justify-between border-b border-gray-200 pb-4 dark:border-white/10">
                            <h2 class="text-base font-medium tracking-[-0.01em] text-gray-900 dark:text-white">Sender Information</h2>
                            <span class="rounded-full border border-gray-200 bg-[#f5f6f6] px-2.5 py-0.5 text-[11px] font-medium text-gray-500 dark:border-white/10 dark:bg-white/5 dark:text-gray-400">
                                Contact
                            </span>
                        </div>
                        {{-- The mailto:/tel: anchors became masked chips (plain-chip decision): mailing
                             is still one click through the Reply via Email button beside this card. --}}
                        <x-ui.pii-group label="Sender personal data">
                            <div class="flex flex-wrap items-center gap-3">
                                <x-ui.pii-field type="name" :value="$message->name" label="Sender name" />
                                <x-ui.pii-field type="email" :value="$message->email" label="Sender email address" />
                                @if ($message->phone)
                                    <x-ui.pii-field type="phone" :value="$message->phone" label="Sender phone number" />
                                @endif
                            </div>
                        </x-ui.pii-group>
                    </section>

                    <!-- Message Content -->
                    <section class="rounded-xl border border-gray-200 bg-white p-5 sm:p-6 dark:border-white/10 dark:bg-[#0A0A0F]">
                        <div class="mb-5 flex items-center justify-between border-b border-gray-200 pb-4 dark:border-white/10">
                            <h2 class="text-base font-medium tracking-[-0.01em] text-gray-900 dark:text-white">Message</h2>
                            <span class="rounded-full border border-gray-200 bg-[#f5f6f6] px-2.5 py-0.5 text-[11px] font-medium text-gray-500 dark:border-white/10 dark:bg-white/5 dark:text-gray-400">
                                Body
                            </span>
                        </div>
                        <p class="rounded-lg border border-gray-200 bg-[#f5f6f6] p-4 text-sm leading-relaxed text-gray-700 dark:border-white/10 dark:bg-white/5 dark:text-gray-300">
                            {{ $message->message }}
                        </p>
                    </section>
                </div>

                <div class="space-y-6 lg:col-span-4">
                    <!-- Actions Card -->
                    <section class="rounded-xl border border-gray-200 bg-white p-5 sm:p-6 dark:border-white/10 dark:bg-[#0A0A0F]">
                        <div class="mb-5 flex items-center justify-between border-b border-gray-200 pb-4 dark:border-white/10">
                            <h2 class="text-base font-medium tracking-[-0.01em] text-gray-900 dark:text-white">Actions</h2>
                            <span class="rounded-full border border-gray-200 bg-[#f5f6f6] px-2.5 py-0.5 text-[11px] font-medium text-gray-500 dark:border-white/10 dark:bg-white/5 dark:text-gray-400">
                                Quick
                            </span>
                        </div>

                        <div class="space-y-3">
                            @if (! $message->is_read)
                                <form action="{{ route('admin.contact-messages.mark-read', $message) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button
                                        type="submit"
                                        class="w-full rounded-lg bg-[var(--accent)] px-4 py-2.5 text-sm font-medium text-white shadow-sm transition-all hover:bg-[var(--accent-hover)] focus:outline-none focus:ring-2 focus:ring-[var(--accent)]/50"
                                    >
                                        Mark as Read
                                    </button>
                                </form>
                            @endif

                            <a
                                href="mailto:{{ $message->email }}?subject=Re: {{ $message->subject }}"
                                class="inline-flex w-full items-center justify-center rounded-lg border border-gray-200 bg-[#f5f6f6] px-4 py-2.5 text-sm font-medium text-gray-900 transition-colors hover:border-gray-300 hover:bg-gray-100 dark:border-white/10 dark:bg-white/5 dark:text-white dark:hover:border-white/20 dark:hover:bg-white/10"
                            >
                                Reply via Email
                            </a>
                        </div>
                    </section>

                    <!-- Danger Zone -->
                    <section class="rounded-xl border border-gray-200 bg-white p-5 sm:p-6 dark:border-white/10 dark:bg-[#0A0A0F]">
                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="text-sm font-medium text-gray-900 dark:text-white">Danger Zone</h3>
                                <p class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">Permanently delete this message.</p>
                            </div>
                            <form
                                action="{{ route('admin.contact-messages.destroy', $message) }}"
                                method="POST"
                                onsubmit="return confirm('Are you sure you want to delete this message?');"
                            >
                                @csrf
                                @method('DELETE')
                                <button
                                    type="submit"
                                    class="rounded-lg border border-red-500/30 bg-red-500/10 px-3 py-1.5 text-xs font-medium text-red-600 transition-colors hover:bg-red-500/20 dark:text-red-400"
                                >
                                    Delete Message
                                </button>
                            </form>
                        </div>
                    </section>
                </div>
            </div>
        </div>
    </div>
</x-layouts::admin>
