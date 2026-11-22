// Laravel Echo + Reverb (Pusher-compatible WebSocket client).
//
// Shared by both Vite entries: the public site loads app.js and the admin panel
// loads admin.js, so configuring Echo here is the only way both get the same
// instance. Vite dedupes the module across entries. Do not bind anything to a
// DOM element here — Livewire navigate replaces <body> without re-running it.

import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

window.Pusher = Pusher;
window.Echo = new Echo({
    broadcaster: 'reverb',
    key: import.meta.env.VITE_REVERB_APP_KEY,
    wsHost: import.meta.env.VITE_REVERB_HOST,
    wsPort: import.meta.env.VITE_REVERB_PORT ?? 80,
    wssPort: import.meta.env.VITE_REVERB_PORT ?? 443,
    forceTLS: (import.meta.env.VITE_REVERB_SCHEME ?? 'https') === 'https',
    enabledTransports: ['ws', 'wss'],
});
