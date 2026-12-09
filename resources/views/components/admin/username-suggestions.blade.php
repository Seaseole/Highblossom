@props([
    'ignoreUserId' => null,
])

@if (config('ai.enabled'))
    {{-- Shared by the staff create/edit forms and the profile username field.
         Only names that passed the server-side availability check are shown.
         Results render through the shared <x-ui.suggestions> chips kit; the
         ai-suggestion:selected event bubbles to this root and fills the form's
         username input via apply(). --}}
    <div
        x-data="usernameSuggestions('{{ route('admin.username-suggestions') }}', {{ $ignoreUserId ? (int) $ignoreUserId : 'null' }})"
        x-on:ai-suggestion:selected="apply($event.detail.label)"
        class="mt-2"
    >
        <button
            type="button"
            x-on:click="suggest()"
            :disabled="loading"
            class="inline-flex items-center gap-1.5 rounded-full border border-gray-200 bg-white px-3 py-1.5 text-xs font-medium text-gray-700 transition-colors hover:border-gray-900 disabled:opacity-50 dark:border-white/10 dark:bg-white/5 dark:text-gray-300 dark:hover:border-white"
        >
            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3l1.8 5.2L19 10l-5.2 1.8L12 17l-1.8-5.2L5 10l5.2-1.8L12 3z" />
            </svg>
            <span x-show="! loading">Suggest available usernames with AI</span>
            <span x-show="loading" x-cloak>Suggesting…</span>
        </button>

        <p
            x-show="loading"
            x-cloak
            role="status"
            aria-live="polite"
            class="mt-2 text-xs text-gray-500 dark:text-gray-400"
        >
            <x-ui.ai-thinking :lines="[
                'Checking which handles are free…',
                'Sharpening candidates…',
                'Testing against the roster…',
            ]" />
        </p>

        <p
            x-show="message"
            x-cloak
            x-text="message"
            role="status"
            aria-live="polite"
            class="mt-1.5 text-xs font-medium text-amber-600 dark:text-amber-400"
        ></p>

        <div x-show="usernames.length" x-cloak class="mt-2">
            <x-ui.suggestions variant="chips" bind="usernames" run="run" label="Available usernames" />
        </div>

        <p class="mt-1.5 text-xs text-gray-500 dark:text-gray-400">
            Only usernames not already in use are shown. Availability is checked again when you save.
        </p>
    </div>
@endif
