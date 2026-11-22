// Bridge Reverb broadcast events into the admin panel.
//
// The notification bell in components/admin/topbar/notifications.blade.php is
// deliberately a 60-second cached snapshot rendered with the page, so this
// module does NOT mutate its count. It raises a toast and emits a namespaced
// browser event plus a Livewire event that individual components can opt into
// (e.g. #[On('reverb:notification')] to $this->dispatch('$refresh')).

const ADMIN_CHANNELS = [
    { channel: 'admin.bookings', event: '.booking.created', label: 'New booking', kind: 'bookings' },
    { channel: 'admin.contacts', event: '.contact.received', label: 'New contact message', kind: 'contacts' },
    { channel: 'admin.quotes', event: '.quote.requested', label: 'New quote request', kind: 'quotes' },
];

/**
 * Turn a broadcast payload into a short human-readable line.
 *
 * @param {Object} payload
 * @returns {string}
 */
function summary(payload) {
    const value = payload.reference ?? payload.subject ?? payload.vehicle ?? payload.name;

    return value ? String(value) : 'a new entry arrived';
}

/**
 * Announce an incoming event through the existing toaster and event bus.
 *
 * @param {string} label
 * @param {string} kind
 * @param {Object} payload
 * @returns {void}
 */
function announce(label, kind, payload) {
    const detail = { kind, label, payload, at: Date.now() };

    window.dispatchEvent(new CustomEvent('toast', {
        detail: { type: 'info', message: `${label}: ${summary(payload)}` },
    }));

    window.dispatchEvent(new CustomEvent('reverb:notification', { detail }));

    if (window.Livewire && typeof window.Livewire.dispatch === 'function') {
        window.Livewire.dispatch('reverb:notification', detail);
    }
}

/**
 * Subscribe once to the admin channels. Echo lives on window and survives
 * Livewire navigation, so this must not run again on livewire:navigated.
 *
 * @returns {void}
 */
export function bootReverbAdmin() {
    if (!window.Echo) {
        return;
    }

    ADMIN_CHANNELS.forEach(({ channel, event, label, kind }) => {
        window.Echo.private(channel).listen(event, (payload) => {
            announce(label, kind, payload ?? {});
        });
    });
}
