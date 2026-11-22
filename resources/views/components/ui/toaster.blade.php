{{-- Production toaster, shared by the public site and admin layouts.
    Styled entirely with the design-language "ui" tokens from app.css, so it renders
    identically in both shells and adapts to the light/dark theme automatically
    (both layouts toggle `.dark` on <html> and load the same token definitions).
    Supports title/description/actions payloads alongside the legacy (type, message, duration) API. --}}
<div
    x-data="{
    toasts: [],
    max: 5,
    nextId: 1,
    presets: {
        success: { label: 'Success', duration: 5000 },
        error: { label: 'Error' },
        info: { label: 'Info', duration: 5000 },
        warning: { label: 'Warning', duration: 7000 },
    },
    push(raw) {
        const detail = Array.isArray(raw) ? (raw[0] ?? {}) : (raw ?? {});
        const type = this.presets[detail.type] ? detail.type : 'info';
        const preset = this.presets[type];

        let title = detail.title ?? null;
        let description = detail.description ?? null;
        let message = detail.message ?? '';
        let actions = Array.isArray(detail.actions) ? detail.actions : [];

        // Allow message to carry a { title, description, actions } object (e.g. array session flashes).
        if (message && typeof message === 'object') {
            title = message.title ?? title;
            description = message.description ?? description;
            if (Array.isArray(message.actions)) actions = message.actions;
            message = message.message ?? '';
        }

        if (! title) title = message || preset.label;
        if (title === message) message = '';

        const toast = {
            id: this.nextId++,
            type,
            label: preset.label,
            title,
            description,
            errors: Array.isArray(detail.errors) ? detail.errors : [],
            actions,
            // Errors and action toasts persist until dismissed (WCAG 2.2.2); duration 0 means no timer.
            duration: (type === 'error' || actions.length) ? 0 : (Number(detail.duration) || preset.duration),
            remaining: 0,
            progress: 100,
            paused: false,
            raf: null,
            lastTick: 0,
        };

        toast.remaining = toast.duration;
        this.toasts.unshift(toast);

        // Keep the stack bounded so a busy page never floods the viewport.
        if (this.toasts.length > this.max) {
            const dropped = this.toasts.pop();
            if (dropped && dropped.raf) cancelAnimationFrame(dropped.raf);
        }

        if (toast.duration > 0) this.startTimer(toast);
    },
    dismissToast(id) {
        const index = this.toasts.findIndex((t) => t.id === id);
        if (index === -1) return;
        const [toast] = this.toasts.splice(index, 1);
        if (toast && toast.raf) cancelAnimationFrame(toast.raf);
    },
    dismissAll() {
        [...this.toasts].forEach((t) => this.dismissToast(t.id));
    },
    dismissNewest() {
        if (this.toasts.length) this.dismissToast(this.toasts[0].id);
    },
    startTimer(toast) {
        // requestAnimationFrame keeps the countdown in sync with the visible progress bar,
        // auto-pauses while the tab is hidden, and respects the paused flag on hover/focus.
        toast.lastTick = performance.now();
        const step = (now) => {
            const delta = Math.min(now - toast.lastTick, 100);
            toast.lastTick = now;
            if (! toast.paused) {
                toast.remaining = Math.max(0, toast.remaining - delta);
                toast.progress = (toast.remaining / toast.duration) * 100;
                if (toast.remaining <= 0) {
                    this.dismissToast(toast.id);
                    return;
                }
            }
            toast.raf = requestAnimationFrame(step);
        };
        toast.raf = requestAnimationFrame(step);
    },
    addToast(type, message, duration = null, extra = {}) {
        this.push({ type, message, duration, ...extra });
    },
    init() {
        @php
            $flashToasts = collect(['success', 'error', 'info', 'warning'])
                ->filter(fn ($type) => ! blank(session($type)))
                ->map(fn ($type) => ['type' => $type, 'message' => session($type)])
                ->values()
                ->all();
        @endphp

        @foreach($flashToasts as $flash)
            this.push(@js($flash));
        @endforeach

        @if($errors->any())
            {{-- One grouped toast instead of one per validation error. --}}
            this.push(@js([
                'type' => 'error',
                'title' => 'Fix the following before continuing',
                'errors' => $errors->all(),
            ]));
        @endif

        // Livewire-dispatched toast events (from PHP components).
        if (typeof Livewire !== 'undefined') {
            Livewire.on('toast', (payload) => this.push(payload));
        }
    }
}"
    @toast.window="push($event.detail)"
    @keydown.escape.window="dismissNewest()"
    data-toaster
    {{-- Physically pinned to the top-right in both directions (see App\Support\Locale):
         the reading-direction flip applies to the page, not to notifications. --}}
    class="pointer-events-none fixed left-4 right-4 top-4 z-[9999] flex w-auto flex-col gap-3 sm:top-6 sm:left-auto sm:right-6 sm:w-full sm:max-w-md"
>
    {{-- Dismiss all, only when several toasts are stacked --}}
    <div x-show="toasts.length > 1" class="pointer-events-auto flex justify-end">
        <button
            type="button"
            @click="dismissAll()"
            class="inline-flex items-center rounded-ui-sm bg-ui-surface px-3 py-1.5 text-ui-xs font-semibold text-ui-muted shadow-ui-xs transition-colors duration-300 hover:text-ui-text"
        >
            Dismiss all
        </button>
    </div>

    <template x-for="toast in toasts" :key="toast.id">
        <div
            x-show="true"
            x-transition:enter="duration-500"
            x-transition:enter-start="opacity-0 motion-safe:translate-x-8 motion-safe:scale-95"
            x-transition:enter-end="opacity-100 motion-safe:translate-x-0 motion-safe:scale-100"
            x-transition:leave="duration-300"
            x-transition:leave-start="opacity-100 motion-safe:translate-x-0"
            x-transition:leave-end="opacity-0 motion-safe:translate-x-8"
            style="transition-timing-function: var(--ease-ui-out)"
            class="pointer-events-auto relative overflow-hidden rounded-ui-md border bg-ui-surface shadow-ui-card"
            :class="{
                'border-ui-success/30': toast.type === 'success',
                'border-ui-danger/30': toast.type === 'error',
                'border-ui-info/30': toast.type === 'info',
                'border-ui-warning/30': toast.type === 'warning',
            }"
            :role="toast.type === 'error' || toast.type === 'warning' ? 'alert' : 'status'"
            :aria-label="toast.label + ': ' + toast.title"
            @mouseenter="toast.paused = true"
            @mouseleave="toast.paused = false"
            @focusin="toast.paused = true"
            @focusout="toast.paused = false"
        >
            <div class="flex items-start gap-3 p-4">
                {{-- Tinted icon chip --}}
                <div
                    class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-ui-sm"
                    :class="{
                        'bg-ui-success-soft text-ui-success': toast.type === 'success',
                        'bg-ui-danger-soft text-ui-danger': toast.type === 'error',
                        'bg-ui-info-soft text-ui-info': toast.type === 'info',
                        'bg-ui-warning-soft text-ui-warning': toast.type === 'warning',
                    }"
                >
                    <template x-if="toast.type === 'success'">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                    </template>
                    <template x-if="toast.type === 'error'">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </template>
                    <template x-if="toast.type === 'info'">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </template>
                    <template x-if="toast.type === 'warning'">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                        </svg>
                    </template>
                </div>

                {{-- Label, title, description, error details --}}
                <div class="min-w-0 flex-1">
                    <p
                        class="text-ui-xs font-semibold uppercase tracking-wide"
                        :class="{
                            'text-ui-success': toast.type === 'success',
                            'text-ui-danger': toast.type === 'error',
                            'text-ui-info': toast.type === 'info',
                            'text-ui-warning': toast.type === 'warning',
                        }"
                        x-text="toast.label"
                    ></p>
                    <p class="mt-0.5 text-ui-sm font-semibold text-ui-text" x-text="toast.title"></p>
                    <template x-if="toast.description">
                        <p class="mt-1 text-ui-sm font-normal text-ui-muted" x-text="toast.description"></p>
                    </template>
                    <template x-if="toast.errors.length">
                        <ul class="mt-2 space-y-1.5">
                            <template x-for="(error, index) in toast.errors.slice(0, 4)" :key="index">
                                <li class="flex items-start gap-2 text-ui-sm font-normal text-ui-muted">
                                    <span class="mt-2 h-1 w-1 flex-shrink-0 rounded-full bg-ui-danger" aria-hidden="true"></span>
                                    <span x-text="error"></span>
                                </li>
                            </template>
                            <li
                                x-show="toast.errors.length > 4"
                                class="text-ui-xs font-medium text-ui-muted"
                                x-text="'and ' + (toast.errors.length - 4) + ' more'"
                            ></li>
                        </ul>
                    </template>

                    {{-- Action buttons: routes to follow (e.g. View) + Dismiss --}}
                    <template x-if="toast.actions.length">
                        <div class="mt-3 flex flex-wrap items-center gap-2">
                            <template x-for="(action, index) in toast.actions.slice(0, 2)" :key="index">
                                <a
                                    :href="action.url || '#'"
                                    @click="dismissToast(toast.id)"
                                    class="inline-flex items-center gap-1.5 rounded-ui-sm bg-ui-accent px-3 py-2 text-ui-xs font-semibold text-ui-accent-ink transition-colors duration-300 hover:bg-ui-accent-hover"
                                >
                                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                    </svg>
                                    <span x-text="action.label"></span>
                                </a>
                            </template>
                            <button
                                type="button"
                                @click="dismissToast(toast.id)"
                                class="inline-flex items-center gap-1.5 rounded-ui-sm px-3 py-2 text-ui-xs font-semibold text-ui-muted transition-colors duration-300 hover:bg-ui-line hover:text-ui-text"
                            >
                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                                <span>Dismiss</span>
                            </button>
                        </div>
                    </template>
                </div>

                {{-- Close button --}}
                <button
                    type="button"
                    @click="dismissToast(toast.id)"
                    aria-label="Dismiss notification"
                    class="flex h-7 w-7 flex-shrink-0 items-center justify-center rounded-ui-sm text-ui-muted transition-colors duration-300 hover:bg-ui-line hover:text-ui-text"
                >
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            {{-- Progress bar: transform only, so it never triggers layout.
                 It drains from the reading direction: left in LTR, right in RTL. --}}
            <template x-if="toast.duration > 0">
                <div class="h-1 bg-ui-line">
                    <div
                        class="h-full w-full origin-left rtl:origin-right"
                        :class="{
                            'bg-ui-success': toast.type === 'success',
                            'bg-ui-danger': toast.type === 'error',
                            'bg-ui-info': toast.type === 'info',
                            'bg-ui-warning': toast.type === 'warning',
                        }"
                        :style="'transform: scaleX(' + toast.progress / 100 + ')'"
                    ></div>
                </div>
            </template>
        </div>
    </template>
</div>
