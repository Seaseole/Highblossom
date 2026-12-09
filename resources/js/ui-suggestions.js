/**
 * Selection events for <x-ui.suggestions>.
 *
 * The component stays presentational: it renders data-ai-* attributes and this
 * one delegated listener turns a click into a bubbling CustomEvent named by the
 * group's data-ai-suggestion-event. Vanilla on purpose — the auth screens boot
 * no Alpine, so the click path must not depend on it (see submit-pending.js for
 * the same reasoning).
 *
 * detail: { label, value, index } — value falls back to label, index is the
 * item's position so hosts can tell a repeated label from its twin.
 */
document.addEventListener('click', (event) => {
    if (! (event.target instanceof Element)) {
        return;
    }

    const button = event.target.closest('[data-ai-suggestion-button]');
    const group = button ? button.closest('[data-ai-suggestion-event]') : null;

    if (! group) {
        return;
    }

    const label = button.dataset.aiLabel ?? '';

    button.dispatchEvent(new CustomEvent(group.dataset.aiSuggestionEvent, {
        bubbles: true,
        composed: true,
        detail: {
            label,
            value: button.dataset.aiValue ?? label,
            index: Number.parseInt(button.dataset.aiIndex ?? '0', 10) || 0,
        },
    }));
});
