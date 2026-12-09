{{-- Rendered inside the RecordTable component: $records is the current page,
     $table is the component itself, for reading the sort state. --}}
<div class="overflow-x-auto rounded-xl border border-gray-200/80 bg-white shadow-xs dark:border-[#23252a] dark:bg-[#0f1011]">
    <table class="w-full min-w-[800px]">
        <thead>
            <tr class="border-b border-gray-200/80 bg-[#f5f6f6]/70 dark:border-[#23252a] dark:bg-[#141516]/80">
                <x-admin.sort-th :table="$table" column="name" label="Sender" />
                <x-admin.sort-th :table="$table" column="subject" label="Subject" />
                <th scope="col" class="px-6 py-3.5 text-left text-[11px] font-medium tracking-wider text-[#62666d] uppercase dark:text-[#8a8f98]">
                    Status
                </th>
                <x-admin.sort-th :table="$table" column="created_at" label="Received" />
                <th scope="col" class="px-6 py-3.5 text-right text-[11px] font-medium tracking-wider text-[#62666d] uppercase dark:text-[#8a8f98]">
                    Actions
                </th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100 dark:divide-[#23252a]">
            @forelse ($records as $message)
                <tr class="transition-colors duration-150 hover:bg-[#f5f6f6]/70 dark:hover:bg-[#18191a]/80 {{ ! $message->is_read ? 'bg-gray-50/50 dark:bg-white/[0.02]' : '' }}" wire:key="message-{{ $message->id }}">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            @if (! $message->is_read)
                                <div class="h-2 w-2 shrink-0 rounded-full bg-gray-900 dark:bg-white"></div>
                            @endif
                            <div>
                                <div class="text-sm font-medium text-gray-900 dark:text-white">
                                    {{ $message->name }}
                                </div>
                                <div class="mt-1">
                                    {{-- Table-mode PII chip: hover peeks, click pins. --}}
                                    <x-ui.pii-field type="email" :value="$message->email" label="Sender email address" :seconds="0" :hover="true" />
                                </div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="text-sm font-medium text-gray-900 dark:text-white">
                            {{ $message->subject }}
                        </div>
                        <div class="max-w-xs truncate text-xs text-gray-500 dark:text-gray-400">
                            {{ Str::limit($message->message, 50) }}
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-medium {{ ! $message->is_read ? 'bg-amber-100 text-amber-800 dark:bg-amber-900/30 dark:text-amber-400' : 'bg-gray-100 text-gray-800 dark:bg-gray-800 dark:text-gray-400' }}">
                            {{ $message->is_read ? 'Read' : 'Unread' }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-xs text-gray-500 dark:text-gray-400">
                        {{ $message->created_at->format('M j, Y') }}
                    </td>
                    <td class="whitespace-nowrap px-6 py-4 text-right">
                        <x-admin.row-actions
                            :view="route('admin.contact-messages.show', $message)"
                            :delete="route('admin.contact-messages.destroy', $message)"
                            :delete-ability="'view contact messages'"
                            :id="'message-'.$message->id"
                            :confirm-title="'Delete the message from '.$message->name.'?'"
                            :confirm-note="'The message and the sender\'s details are removed. This cannot be undone.'"
                        />
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center text-gray-500 dark:text-gray-400">
                        No messages match these filters.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
