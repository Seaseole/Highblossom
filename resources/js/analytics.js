/**
 * Highblossom Visitor Analytics Beacon
 *
 * Lightweight (~1.5 KB) client-side script that fires a single page-view event
 * per navigation. Respects the existing GDPR consent gate: only sends data when
 * the visitor has accepted cookies. Uses sessionStorage for the session token
 * (no cookies, no cross-tab tracking, auto-expires on tab close).
 *
 * Loaded via Vite entry in the site layout only — never in admin.
 */

(function () {
    'use strict';

    const TRACK_URL = '/api/analytics/track';
    const SESSION_KEY = 'hb_analytics_session';
    const CONSENT_KEY = 'hb_consent';

    /**
     * Check whether the visitor has given cookie/tracking consent.
     * Hooks into the existing consent mechanism's localStorage flag.
     */
    function hasConsent() {
        try {
            const consent = localStorage.getItem(CONSENT_KEY);
            return consent === 'accepted' || consent === 'granted' || consent === 'true';
        } catch {
            return false;
        }
    }

    /**
     * Get or create a session token stored in sessionStorage.
     * Expires naturally when the browser tab is closed.
     */
    function getSessionToken() {
        try {
            let token = sessionStorage.getItem(SESSION_KEY);
            if (!token) {
                const array = new Uint8Array(32);
                crypto.getRandomValues(array);
                token = Array.from(array, (b) => b.toString(16).padStart(2, '0')).join('');
                sessionStorage.setItem(SESSION_KEY, token);
            }
            return token;
        } catch {
            return null;
        }
    }

    /**
     * Extract UTM parameters from the current URL.
     */
    function getUtmParams() {
        const params = new URLSearchParams(window.location.search);
        return {
            utm_source: params.get('utm_source'),
            utm_medium: params.get('utm_medium'),
            utm_campaign: params.get('utm_campaign'),
        };
    }

    /**
     * Build and send the tracking payload.
     */
    function track() {
        if (!hasConsent()) {
            return;
        }

        const sessionToken = getSessionToken();
        const utm = getUtmParams();

        const payload = {
            path: window.location.pathname,
            referrer: document.referrer || null,
            session_token: sessionToken,
        };

        if (utm.utm_source) payload.utm_source = utm.utm_source;
        if (utm.utm_medium) payload.utm_medium = utm.utm_medium;
        if (utm.utm_campaign) payload.utm_campaign = utm.utm_campaign;

        const body = JSON.stringify(payload);

        // Prefer sendBeacon for reliability during page unload; fall back to fetch.
        if (navigator.sendBeacon) {
            const blob = new Blob([body], { type: 'application/json' });
            const sent = navigator.sendBeacon(TRACK_URL, blob);
            if (sent) return;
        }

        fetch(TRACK_URL, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            },
            body: body,
            keepalive: true,
        }).catch(function () {
            // Silently fail — analytics must never break the page.
        });
    }

    // Fire on initial load.
    if (document.readyState === 'complete') {
        track();
    } else {
        window.addEventListener('load', track, { once: true });
    }

    // Re-fire on Livewire navigations (SPA-like page transitions).
    document.addEventListener('livewire:navigated', function () {
        track();
    });
})();
