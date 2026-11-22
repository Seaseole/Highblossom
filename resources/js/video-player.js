/**
 * Video player bootstrap — the only player code in the main bundles. It watches
 * for [data-hb-player] placeholders and lazy-loads ./video-player/runtime.js on
 * first use, so pages without video never fetch the player or its adapters.
 *
 * Imperative by design: it works in server HTML, Alpine x-if templates, and
 * x-html-injected modal HTML alike, with no Alpine component to initialize.
 *
 * Container contract (rendered by the player Blade partial):
 *   data-hb-player          marker
 *   data-hb-src             resolved browser URL of the media
 *   data-hb-kind            file (default) | hls | dash
 *   data-hb-poster          optional poster URL
 *   data-hb-title           optional content title
 *   data-hb-muted           start muted
 *   data-hb-autoplay        request autoplay (runtime forces muted)
 *   data-hb-player-eager    mount without waiting for a click (admin previews)
 *   [data-hb-player-facade] poster/play-button layer, hidden while mounted
 *   [data-hb-player-play]   facade button that mounts and plays on click
 */

const mounted = new Map();
const mounting = new Set();
let runtimePromise = null;

function loadRuntime() {
    runtimePromise ??= import('./video-player/runtime.js');

    return runtimePromise;
}

async function mountContainer(container, { play = false } = {}) {
    if (mounted.has(container) || mounting.has(container)) return;
    if (! container.getAttribute('data-hb-src')) return;

    mounting.add(container);

    try {
        const runtime = await loadRuntime();

        // The placeholder may have been removed while the chunk was loading.
        if (! container.isConnected) return;

        const handle = await runtime.mount(container, { play });

        if (handle) mounted.set(container, handle);
    } finally {
        mounting.delete(container);
    }
}

function destroyContainer(container) {
    const handle = mounted.get(container);

    if (! handle) return;

    mounted.delete(container);
    handle.destroy();
}

function eagerPlaceholders(root) {
    return root.querySelectorAll('[data-hb-player][data-hb-player-eager]');
}

function scan(root = document) {
    eagerPlaceholders(root).forEach((container) => mountContainer(container));
}

/**
 * Mount every placeholder under root, remounting ones already playing. Explicit
 * call for Livewire/Alpine flows (admin detect/upload, modal open).
 */
function refresh(root = document) {
    root.querySelectorAll('[data-hb-player]').forEach((container) => {
        destroyContainer(container);
        mountContainer(container);
    });
}

function destroyAll(root = document) {
    mounted.forEach((handle, container) => {
        if (! container.isConnected || root.contains(container)) destroyContainer(container);
    });
}

document.addEventListener('click', (event) => {
    const button = event.target.closest?.('[data-hb-player-play]');

    if (! button) return;

    const container = button.closest('[data-hb-player]');

    if (! container || mounted.has(container) || mounting.has(container)) return;

    event.preventDefault();
    mountContainer(container, { play: true });
});

const observer = new MutationObserver((mutations) => {
    for (const mutation of mutations) {
        if (mutation.type === 'attributes') {
            if (mounted.has(mutation.target)) {
                destroyContainer(mutation.target);
                mountContainer(mutation.target);
            }

            continue;
        }

        mutation.removedNodes.forEach((node) => {
            if (node.nodeType !== Node.ELEMENT_NODE) return;
            if (node.matches('[data-hb-player]')) destroyContainer(node);
            node.querySelectorAll('[data-hb-player]').forEach(destroyContainer);
        });

        mutation.addedNodes.forEach((node) => {
            if (node.nodeType !== Node.ELEMENT_NODE) return;
            if (node.matches('[data-hb-player][data-hb-player-eager]')) mountContainer(node);
            eagerPlaceholders(node).forEach((container) => mountContainer(container));
        });
    }
});

observer.observe(document.body, {
    childList: true,
    subtree: true,
    attributes: true,
    attributeFilter: ['data-hb-src'],
});

// wire:navigate swaps the body: tear every player down, then mount the new page's
// eager placeholders. Facade placeholders wait for a click as usual.
document.addEventListener('livewire:navigated', () => {
    destroyAll();
    scan();
});

window.HBVideoPlayer = { refresh, destroyAll };

scan();