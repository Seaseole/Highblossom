{{-- Rendered inside the RecordTable component: $records is the current page,
     $table is the component itself, for reading the sort state. --}}
<div class="overflow-x-auto rounded-xl border border-gray-200/80 bg-white shadow-xs dark:border-[#23252a] dark:bg-[#0f1011]">
    <table class="w-full min-w-[800px]">
        <thead>
            <tr class="border-b border-gray-200/80 bg-[#f5f6f6]/70 dark:border-[#23252a] dark:bg-[#141516]/80">
                <x-admin.sort-th :table="$table" column="client_name" label="Client" />
                <x-admin.sort-th :table="$table" column="scheduled_at" label="Scheduled" />
                <th scope="col" class="px-6 py-3.5 text-left text-[11px] font-medium tracking-wider text-[#62666d] uppercase dark:text-[#8a8f98]">
                    Contact
                </th>
                <th scope="col" class="px-6 py-3.5 text-left text-[11px] font-medium tracking-wider text-[#62666d] uppercase dark:text-[#8a8f98]">
                    Vehicle
                </th>
                <x-admin.sort-th :table="$table" column="total_price" label="Price" />
                <x-admin.sort-th :table="$table" column="status" label="Status" />
                <th scope="col" class="px-6 py-3.5 text-right text-[11px] font-medium tracking-wider text-[#62666d] uppercase dark:text-[#8a8f98]">
                    Actions
                </th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100 dark:divide-[#23252a]">
            @forelse ($records as $booking)
                <tr class="transition-colors duration-150 hover:bg-[#f5f6f6]/70 dark:hover:bg-[#18191a]/80" wire:key="booking-{{ $booking->id }}">
                    <td class="px-6 py-4">
                        <div class="text-sm font-medium text-gray-900 dark:text-white">
                            {{ $booking->client_name }}
                        </div>
                        <div class="font-mono text-xs text-gray-500 dark:text-gray-400">
                            {{ $booking->displayReference() }}
                        </div>
                        @if ($booking->user)
                            <div class="mt-1">
                                <x-ui.pii-field type="email" :value="$booking->user->email" label="Account email" :seconds="0" :hover="true" />
                            </div>
                        @endif
                        @if ($booking->inspection)
                            <div class="mt-1.5">
                                <span class="inline-flex items-center gap-1.5 rounded-full border border-indigo-500/25 bg-indigo-500/10 px-2.5 py-0.5 text-[11px] font-medium tracking-tight text-indigo-700 dark:border-indigo-400/20 dark:bg-indigo-400/10 dark:text-indigo-300">
                                    <span class="h-1.5 w-1.5 rounded-full bg-indigo-500 dark:bg-indigo-400" aria-hidden="true"></span>
                                    Has Appointment
                                </span>
                            </div>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-sm tabular-nums text-gray-600 dark:text-[#d0d6e0]">
                        {{ $booking->scheduled_at ? $booking->scheduled_at->format('M j, Y g:i A') : 'TBC' }}
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-300">
                        {{-- Table mode of the PII chips: no countdown in rows — hover peeks,
                             click pins, click again hides. --}}
                        <div class="flex flex-col items-start gap-1.5">
                            <div class="inline-flex flex-wrap items-center gap-1.5">
                                <x-ui.pii-field type="phone" :value="$booking->client_phone" label="Client phone number" :seconds="0" :hover="true" />
                                @if ($booking->prefers_whatsapp)
                                    <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-500/25 bg-emerald-500/10 px-2.5 py-0.5 text-[11px] font-medium tracking-tight text-emerald-700 dark:border-emerald-400/20 dark:bg-emerald-400/10 dark:text-emerald-300">
                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500 dark:bg-emerald-400" aria-hidden="true"></span>
                                        WhatsApp
                                    </span>
                                @endif
                            </div>
                            <x-ui.pii-field type="email" :value="$booking->client_email" label="Client email address" :seconds="0" :hover="true" />
                        </div>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-300">
                        <div class="font-medium text-gray-900 dark:text-white">
                            {{ $booking->service_type?->label() ?? '—' }}
                        </div>
                        <div>{{ $booking->vehicleSummary() ?: '—' }}</div>
                        @if ($booking->damage_type)
                            <div class="text-xs text-gray-500 dark:text-gray-400">{{ $booking->damage_type->label() }}</div>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-sm font-medium tabular-nums text-gray-900 dark:text-[#f7f8f8]">
                        {{ number_format($booking->total_price, 2) }}
                    </td>
                    <td class="px-6 py-4">
                        @php
                            $statusStyles = [
                                'completed' => [
                                    'pill' => 'border-emerald-500/25 bg-emerald-500/10 text-emerald-700 dark:border-emerald-400/20 dark:bg-emerald-400/10 dark:text-emerald-300',
                                    'dot' => 'bg-emerald-500 dark:bg-emerald-400',
                                ],
                                'confirmed' => [
                                    'pill' => 'border-[#5e6ad2]/30 bg-[#5e6ad2]/10 text-[#5e6ad2] dark:border-[#828fff]/25 dark:bg-[#828fff]/10 dark:text-[#828fff]',
                                    'dot' => 'bg-[#5e6ad2] dark:bg-[#828fff]',
                                ],
                                'pending' => [
                                    'pill' => 'border-amber-500/25 bg-amber-500/10 text-amber-700 dark:border-amber-400/20 dark:bg-amber-400/10 dark:text-amber-300',
                                    'dot' => 'bg-amber-500 dark:bg-amber-400',
                                ],
                                'cancelled' => [
                                    'pill' => 'border-gray-300 bg-gray-100 text-gray-700 dark:border-[#34343a] dark:bg-[#191a1b] dark:text-[#8a8f98]',
                                    'dot' => 'bg-gray-400 dark:bg-[#62666d]',
                                ],
                            ];
                            $statusStyle = $statusStyles[$booking->status] ?? $statusStyles['cancelled'];
                        @endphp
                        <span class="inline-flex items-center gap-1.5 rounded-full border px-2.5 py-0.5 text-[11px] font-medium tracking-tight {{ $statusStyle['pill'] }}">
                            <span class="h-1.5 w-1.5 rounded-full {{ $statusStyle['dot'] }}" aria-hidden="true"></span>
                            {{ ucfirst($booking->status) }}
                        </span>
                    </td>
                    <td class="whitespace-nowrap px-6 py-4 text-right">
                        <x-admin.row-actions
                            :view="route('admin.bookings.show', $booking)"
                            :delete="route('admin.bookings.destroy', $booking)"
                            :delete-ability="'update bookings'"
                            :id="'booking-'.$booking->id"
                            :confirm-title="'Delete booking '.$booking->displayReference().'?'"
                            :confirm-note="'The booking, its appointment and its quote history are removed. This cannot be undone.'"
                        />
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="px-6 py-12 text-center text-gray-500 dark:text-gray-400">
                        No bookings match these filters.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
