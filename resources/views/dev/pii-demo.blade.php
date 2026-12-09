{{--
    Developer showcase for <x-ui.pii-field> and <x-ui.pii-group> — the masked
    personal-data chips used on the booking and appointment desk.

    Local/testing/debug only (the route guards on environment). All sample data
    is invented: no real customer appears anywhere on this page.

    Two modes, exactly as the desk uses them:
      - detail card: timed chips inside a pii-group — header chip counts what is
        hidden, Reveal all / Hide all, and the legend of types. Click or Enter
        reveals for five seconds with a shrinking time-left line, then blurs.
      - table mode: standalone chips with :seconds="0" — hover reveals while the
        pointer rests, click pins the value open, click again hides it.

    Inline Alpine stays quote-safe (single quotes, no arrow functions) per the
    truncation guard in PiiComponentTest.
--}}
@php
    $client = [
        'name' => 'Marta Whittaker',
        'email' => 'm.whittaker@example.com',
        'phone' => '+44 7700 900412',
        'card' => '4917 6204 9931 0875',
        'address' => '14 Cranberry Row, Millbrook, Sheffield S11 8QT',
    ];
@endphp

<x-layouts::site title="PII chips demo">
    <div class="mx-auto w-full max-w-[1100px] px-6 py-16">
        <header class="mb-12 flex items-start justify-between gap-6">
            <div>
                <h1 class="text-ui-2xl font-semibold text-ui-text">x-ui.pii-field / x-ui.pii-group</h1>
                <p class="mt-2 max-w-prose text-ui-sm text-ui-muted">
                    Each value is a soft bar sized to the text, so revealing never reflows the row.
                    Click or press Enter to show one for a few seconds; a shrinking line counts it down,
                    then the value blurs out again. Sample data only.
                </p>
            </div>
            <button
                type="button"
                x-on:click="document.documentElement.classList.toggle('dark')"
                class="rounded-ui-pill border border-ui-line bg-ui-surface px-4 py-2 text-ui-sm text-ui-text hover:bg-ui-surface-raised"
            >
                Toggle theme
            </button>
        </header>

        {{-- Detail-card mode, as on /admin/bookings/{id} --}}
        <section class="mb-14 max-w-[720px]">
            <h2 class="mb-3 text-sm font-semibold uppercase tracking-wider text-ui-muted">Client detail card — timed reveal</h2>
            <div class="rounded-3xl border border-gray-200 bg-white p-6 shadow-sm dark:border-white/10 dark:bg-[#0A0A0F]">
                <x-ui.pii-group label="Client personal data" class="space-y-5">
                    <div class="flex flex-wrap items-center gap-3">
                        <x-ui.pii-field type="name" :value="$client['name']" label="Client name" :seconds="5" />
                        <x-ui.pii-field type="email" :value="$client['email']" label="Client email address" :seconds="5" />
                        <x-ui.pii-field type="phone" :value="$client['phone']" label="Client phone number" :seconds="5" />
                        <x-ui.pii-field type="card" :value="$client['card']" label="Payment card number" :seconds="8" />
                        <x-ui.pii-field type="address" :value="$client['address']" label="Client address" :seconds="8" />
                    </div>
                </x-ui.pii-group>

                <p class="mt-5 text-xs text-gray-500 dark:text-gray-400">
                    The card and address hold out eight seconds; the short fields five. Screen readers hear each
                    reveal and each re-blur through the group status line.
                </p>
            </div>
        </section>

        {{-- Table mode, as on /admin/bookings --}}
        <section class="mb-14 max-w-[720px]">
            <h2 class="mb-3 text-sm font-semibold uppercase tracking-wider text-ui-muted">Booking row — hover to peek, click to pin</h2>
            <div class="rounded-3xl border border-gray-200 bg-white p-6 shadow-sm dark:border-white/10 dark:bg-[#0A0A0F]">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-gray-100 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:border-white/10">
                            <th class="py-2 pr-4">Reference</th>
                            <th class="py-2 pr-4">Contact</th>
                            <th class="py-2">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-white/10">
                        @foreach ([
                            ['ref' => 'BK-2417', 'email' => 'd.oyelaran@example.com', 'phone' => '+44 7700 900118'],
                            ['ref' => 'BK-2418', 'email' => 's.kowalski@example.com', 'phone' => '+44 7700 900253'],
                        ] as $row)
                            <tr>
                                <td class="py-3 pr-4 font-mono text-xs text-gray-500 dark:text-gray-400">{{ $row['ref'] }}</td>
                                <td class="py-3 pr-4">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <x-ui.pii-field type="phone" :value="$row['phone']" label="Client phone number" :seconds="0" :hover="true" />
                                        <x-ui.pii-field type="email" :value="$row['email']" label="Client email address" :seconds="0" :hover="true" />
                                    </div>
                                </td>
                                <td class="py-3">
                                    <span class="rounded-full bg-blue-100 px-2.5 py-0.5 text-xs font-medium text-blue-800 dark:bg-blue-900/30 dark:text-blue-400">Confirmed</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        <p class="max-w-prose text-xs text-gray-500 dark:text-gray-400">
            Masking is visual — the value ships in the page and devtools can read it. The chips stop
            shoulder-surfing and incidental screenshots, not a determined insider.
        </p>
    </div>
</x-layouts::site>
