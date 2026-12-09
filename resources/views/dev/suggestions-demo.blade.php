{{--
    Developer showcase for <x-ui.suggestions> — all three variants on one page.

    Local/testing only (the route guards on environment). The whole page lives in
    one Alpine scope so the chips section can swap its bound array at will:
      - cards: server-rendered, shown once wide (container ≥ 480px, two columns)
               and once narrow (one column) to prove the container query.
      - chips: bound to `followUps`; "New answer" replaces the array and the CSS
               entrance replays, "Clear" empties it.
      - list:  server-rendered side-panel rows, one with an x-ui.icon override.

    Every click bubbles an ai-suggestion:selected event; the log panel on the
    right is a plain x-on listener — the same contract a future chat component
    would use. Inline Alpine stays quote-safe (single quotes, no arrow
    functions) per the truncation incident guard in SuggestionsComponentTest.
--}}
@php
    $starters = [
        ['label' => 'Request a quote', 'description' => 'Tell us about the glazing job and we reply same day.'],
        ['label' => 'See recent work', 'description' => 'Shopfronts, splashboard glass and shower screens, fitted.'],
        ['label' => 'Book a site visit', 'description' => 'A fitter measures on site before anything is cut.'],
        ['label' => 'Ask about insurance', 'description' => 'We handle the claim paperwork for windscreen repairs.'],
    ];

    $initialFollowUps = [
        'Do you offer a warranty on installations?',
        'How long does a typical replacement take?',
        'Can I book a same-week slot?',
    ];

    $nextQuestions = [
        ['label' => 'Which areas do you cover?'],
        ['label' => 'Do you work on weekends?', 'icon' => 'calendar'],
        ['label' => 'Ask about the warranty', 'icon' => 'shield-check'],
    ];
@endphp

<x-layouts::site title="AI Suggestions demo">
    <div
        x-data="{ followUps: @js($initialFollowUps), events: [] }"
        x-on:ai-suggestion:selected="events.unshift($event.detail.label)"
        class="mx-auto w-full max-w-[1100px] px-6 py-16"
    >
        <header class="mb-12 flex items-start justify-between gap-6">
            <div>
                <h1 class="text-ui-2xl font-semibold text-ui-text">x-ui.suggestions</h1>
                <p class="mt-2 max-w-prose text-ui-sm text-ui-muted">
                    Cards on an empty chat, chips under an answer, a list in a side panel.
                    Click anything — the log shows the ai-suggestion:selected events the kit dispatches.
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

        <div class="grid grid-cols-1 items-start gap-10 lg:grid-cols-[1fr_280px]">
            <div class="space-y-12">
                {{-- Cards: the empty chat. --}}
                <section>
                    <h2 class="mb-1 text-ui-lg font-semibold text-ui-text">Cards — an empty chat</h2>
                    <p class="mb-4 text-ui-sm text-ui-muted">Server-rendered; two columns once the container has room.</p>
                    <x-ui.suggestions variant="cards" :items="$starters" label="Start a conversation" />

                    <p class="mt-8 mb-4 text-ui-sm text-ui-muted">Same component in a narrow container — the query is on the container, not the screen:</p>
                    <div class="max-w-[400px]">
                        <x-ui.suggestions variant="cards" :items="$starters" label="Start a conversation (narrow)" />
                    </div>
                </section>

                {{-- Chips: follow-ups under an answer, reactive. --}}
                <section>
                    <h2 class="mb-1 text-ui-lg font-semibold text-ui-text">Chips — follow-ups under an answer</h2>
                    <p class="mb-4 text-ui-sm text-ui-muted">Bound to an Alpine array; swapping it re-staggers the entrance.</p>

                    <div class="rounded-ui-lg border border-ui-line bg-ui-surface p-5 shadow-ui-card">
                        <p class="text-ui-md text-ui-text">
                            Yes — every installation carries a 5-year workmanship warranty, and the glass
                            itself keeps the manufacturer cover.
                        </p>
                        <div class="mt-4 flex flex-wrap gap-2">
                            <button
                                type="button"
                                x-on:click="followUps = ['Is the warranty transferable?', 'What voids the warranty?', 'How do I make a claim?']"
                                class="rounded-ui-pill border border-ui-line px-3 py-1 text-ui-xs text-ui-muted hover:bg-ui-surface-raised"
                            >
                                New answer
                            </button>
                            <button
                                type="button"
                                x-on:click="followUps = []"
                                class="rounded-ui-pill border border-ui-line px-3 py-1 text-ui-xs text-ui-muted hover:bg-ui-surface-raised"
                            >
                                Clear
                            </button>
                        </div>
                        <div class="mt-4">
                            <x-ui.suggestions variant="chips" bind="followUps" :items="$initialFollowUps" label="Follow-up questions" />
                            <p x-show="! followUps.length" class="text-ui-sm text-ui-faint">No follow-ups for this answer.</p>
                        </div>
                    </div>
                </section>
            </div>

            {{-- List: the side panel. --}}
            <aside class="space-y-10">
                <section class="rounded-ui-lg border border-ui-line bg-ui-surface p-4 shadow-ui-xs">
                    <x-ui.suggestions variant="list" title="Next things to ask" :items="$nextQuestions" label="Next things to ask" />
                </section>

                <section>
                    <h2 class="mb-3 text-ui-xs font-medium uppercase tracking-[0.08em] text-ui-muted">Event log</h2>
                    <ol class="space-y-1 text-ui-sm text-ui-text" aria-live="polite">
                        <template x-for="(name, i) in events" :key="i + ':' + name">
                            <li class="rounded-ui-sm bg-ui-surface-raised px-3 py-1.5">
                                <span x-text="name"></span>
                            </li>
                        </template>
                    </ol>
                    <p x-show="! events.length" class="text-ui-sm text-ui-faint">Click a suggestion to see it arrive here.</p>
                </section>
            </aside>
        </div>
    </div>
</x-layouts::site>
