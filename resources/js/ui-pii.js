/**
 * Timed-reveal chips for <x-ui.pii-field> and <x-ui.pii-group>.
 *
 * The masking model, in one paragraph: each chip's value sits in the DOM as
 * `color: transparent` text over a solid soft bar — the chip's own CSS default
 * — so the server-rendered first paint is already covered and a page without
 * JavaScript never uncovers it; Alpine only ADDS `is-revealed`. The bar IS the
 * text, so revealing never reflows the row. That is shoulder-surfing and
 * drive-by-screenshot masking, not devtools protection; the product accepted
 * that trade deliberately, because a server-side fetch would break the width
 * promise.
 *
 * - A chip owns its reveal state. Inside a `data-pii-group` scope it also
 *   registers itself, which is what lets the group count hidden values, draw
 *   the legend and drive Reveal all / Hide all.
 * - The countdown is driven from `Date.now()` on an interval, never from a CSS
 *   animation end event, so reduced-motion users (whose bar is collapsed by
 *   app.css) still get the re-blur exactly on time, carried by the numeric
 *   seconds instead.
 * - Registration waits for `alpine:init` because Livewire 4 boots the one
 *   Alpine instance both admin.js and the site bundle run on (the same
 *   reasoning and the same guard as site-alpine.js).
 */
document.addEventListener('alpine:init', () => {
    /**
     * Group scope: counting, legend, and the two bulk actions.
     *
     * `fields` holds live chip instances (reactive proxies), so the getters
     * below re-evaluate whenever any chip flips `revealed` — that is the whole
     * contract between the two factories. Chips are never unregistered: on a
     * wire:navigate the group element itself is replaced along with them.
     */
    window.Alpine.data('piiGroup', () => ({
        isPiiGroup: true,
        fields: [],
        announcement: '',

        register(field) {
            if (! this.fields.some((entry) => entry.id === field.id)) {
                this.fields.push(field);
            }
        },

        get hiddenCount() {
            return this.fields.filter((field) => ! field.revealed).length;
        },

        get allRevealed() {
            return this.fields.length > 0 && this.hiddenCount === 0;
        },

        get legend() {
            const entries = [];

            this.fields.forEach((field) => {
                let entry = entries.find((item) => item.type === field.type);

                if (! entry) {
                    entry = { type: field.type, label: field.typeLabel, hidden: 0 };
                    entries.push(entry);
                }

                entry.hidden += field.revealed ? 0 : 1;
            });

            return entries;
        },

        revealAll() {
            this.fields.forEach((field) => field.reveal());
            this.say('All ' + this.fields.length + ' values revealed');
        },

        hideAll() {
            this.fields.forEach((field) => field.dismiss());
            this.say('All values hidden');
        },

        say(message) {
            this.announcement = message;
        },
    }));

    /**
     * One masked value.
     *
     * @param {string} id        Stable key for the group registry.
     * @param {string} type      Machine type (name|email|phone|address|card|text).
     * @param {string} typeLabel Printed kind on the chip ("Email").
     * @param {string} label     Screen-reader label ("Client email address").
     * @param {number} seconds   Reveal duration; 0 keeps the value until dismissed.
     * @param {boolean} hover    Pointer devices may reveal by hovering (table mode).
     */
    window.Alpine.data('piiField', (id, type, typeLabel, label, seconds, hover) => ({
        id,
        type,
        typeLabel,
        label,
        seconds: Number(seconds) || 0,
        hover: Boolean(hover),
        revealed: false,
        viaHover: false,
        remaining: 0,
        group: null,
        timer: null,

        init() {
            const scope = Alpine.$data(this.$el.parentElement);

            this.group = scope && scope.isPiiGroup ? scope : null;
            this.group?.register(this);
        },

        destroy() {
            this.stop();
        },

        get timed() {
            return this.seconds > 0;
        },

        get secondsLeft() {
            return Math.ceil(this.remaining);
        },

        progress() {
            return this.timed ? Math.max(0, (this.remaining / this.seconds) * 100) : 100;
        },

        ariaLabel() {
            return this.label + ', ' + (this.revealed ? 'showing. Activate to hide.' : 'hidden. Activate to reveal.');
        },

        toggle() {
            this.viaHover = false;
            this.revealed ? this.dismiss() : this.reveal();
        },

        reveal() {
            if (this.revealed) {
                if (this.timed) {
                    this.start();
                }

                return;
            }

            this.revealed = true;
            this.group?.say(this.label + ' revealed' + (this.timed ? ' for ' + this.seconds + ' seconds' : ''));

            if (this.timed) {
                this.start();
            }
        },

        dismiss(reason) {
            if (! this.revealed) {
                return;
            }

            this.revealed = false;
            this.viaHover = false;
            this.stop();
            this.remaining = 0;

            if (reason !== 'hover') {
                this.group?.say(reason === 'expired' ? this.label + ' hidden again' : this.label + ' hidden');
            }
        },

        start() {
            this.stop();

            const deadline = Date.now() + this.seconds * 1000;
            this.remaining = this.seconds;
            this.timer = setInterval(() => {
                this.remaining = Math.max(0, (deadline - Date.now()) / 1000);

                if (this.remaining <= 0) {
                    this.dismiss('expired');
                }
            }, 100);
        },

        stop() {
            if (this.timer) {
                clearInterval(this.timer);
                this.timer = null;
            }
        },

        hoverIn() {
            if (this.hover && ! this.revealed) {
                this.revealed = true;
                this.viaHover = true;
            }
        },

        hoverOut() {
            if (this.viaHover) {
                this.dismiss('hover');
            }
        },
    }));
});
