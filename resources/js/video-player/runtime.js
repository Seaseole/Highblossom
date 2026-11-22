/**
 * Lazy player runtime. Loaded on demand by resources/js/video-player.js — never
 * on pages without a video placeholder. Registers the Video.js 10 elements and
 * the Highblossom skin, then mounts one <video-player> per placeholder.
 *
 * Mount pattern follows the skin workbench (tools/video-skin): the skin template
 * carries a media placeholder comment that is replaced with the media element
 * matching the source kind. The template's workbench IDs are re-prefixed per
 * instance so several players on one page never share trigger/commandfor IDs.
 */
import '@videojs/html/video/player';
import '@videojs/html/media/hlsjs-video';
import { selectError } from '@videojs/html';
import './skin/video/skin';
import skinTemplate from './skin/video/skin.html?raw';
import './player.css';

const MEDIA_PLACEHOLDER = '<!-- Add a compatible media component here. -->';

let instanceCount = 0;
let dashRegistration = null;

function mediaMarkup(kind) {
    const tag = kind === 'hls' ? 'hlsjs-video' : kind === 'dash' ? 'dash-video' : 'video';

    return `<${tag} playsinline preload="metadata"></${tag}>`;
}

function errorHint(error, src) {
    if (window.location.protocol === 'https:' && /^http:\/\//i.test(src)) {
        return 'This source uses http:// but the page is https://, so the browser blocks it. Use an https:// URL.';
    }

    switch (error?.code) {
        case 2:
            return 'The video could not be downloaded. Check the URL, your connection, and that the server allows cross-origin requests (CORS).';
        case 3:
            return 'The video could not be decoded. The file may be corrupt or use an unsupported codec.';
        case 4:
            return 'This source cannot be played here. Check the URL and that the server allows cross-origin requests (CORS).';
        default:
            return error?.message || 'Playback failed.';
    }
}

/**
 * The skin's error dialog presents and dismisses the failure; recovery is the
 * application's job (playback-errors.md). These actions are appended to the
 * dialog popup on the first error and updated on later ones.
 */
function createErrorActions(player, media, src) {
    const popup = player.querySelector('.media-dialog-popup');

    if (! popup) return null;

    const wrap = document.createElement('div');
    wrap.className = 'hb-player-error-actions';

    const hint = document.createElement('p');
    hint.className = 'hb-player-error-hint';

    const retry = document.createElement('button');
    retry.type = 'button';
    retry.className = 'hb-player-error-retry';
    retry.textContent = 'Try again';
    retry.addEventListener('click', () => {
        // A fresh load clears the error state and closes the dialog.
        media.src = src;
        media.play()?.catch(() => {});
    });

    const link = document.createElement('a');
    link.className = 'hb-player-error-source';
    link.target = '_blank';
    link.rel = 'noopener';
    link.textContent = 'Open source';
    link.setAttribute('href', src);

    wrap.append(hint, retry, link);
    popup.appendChild(wrap);

    return hint;
}

/**
 * Mount a player into a [data-hb-player] container.
 *
 * @param {HTMLElement} container
 * @param {{ play?: boolean }} options play starts playback (facade click); the
 *   container's data-hb-autoplay attribute independently requests muted autoplay.
 * @returns {Promise<{ player: HTMLElement, media: HTMLElement, destroy: () => void } | null>}
 */
export async function mount(container, { play = false } = {}) {
    const src = container.getAttribute('data-hb-src');

    if (! src) return null;

    const kind = container.getAttribute('data-hb-kind') || 'file';

    if (kind === 'dash') {
        dashRegistration ??= import('@videojs/html/media/dash-video');
        await dashRegistration;
    }

    const player = document.createElement('video-player');
    const poster = container.getAttribute('data-hb-poster');
    const title = container.getAttribute('data-hb-title');

    if (poster) player.setAttribute('poster', poster);
    if (title) player.setAttribute('content-title', title);

    player.innerHTML = skinTemplate
        .replaceAll('vjs-', `hb-${++instanceCount}-`)
        .replace(MEDIA_PLACEHOLDER, mediaMarkup(kind));

    const media = player.querySelector('video, hlsjs-video, dash-video');
    const facade = container.querySelector('[data-hb-player-facade]');
    const store = player.store;

    // Attributes set before connect: the media element requests autoplay itself
    // once it has enough data (autoplay.md), avoiding a play()/load() race.
    // The muted property must be set too — the content attribute only seeds
    // defaultMuted at element creation, and this element was parsed without it.
    if (container.hasAttribute('data-hb-muted') || container.hasAttribute('data-hb-autoplay')) {
        media.setAttribute('muted', '');
        media.muted = true;
    }
    if (container.hasAttribute('data-hb-autoplay')) media.setAttribute('autoplay', '');

    if (facade) facade.hidden = true;
    container.setAttribute('data-hb-mounted', '');
    container.appendChild(player);

    // Assign the source only after the store attaches to the media, so startup
    // failures reach the error feature (playback-errors.md).
    let assigned = false;
    let unsubscribeAttach = () => {};
    const assignWhenAttached = () => {
        if (assigned || ! store.target) return;

        assigned = true;
        unsubscribeAttach();
        media.src = src;

        // Facade click: play once data is ready; a blocked play stays paused
        // with the controls available.
        if (play && ! container.hasAttribute('data-hb-autoplay')) {
            const start = () => media.play()?.catch(() => {});

            if (media.readyState >= HTMLMediaElement.HAVE_FUTURE_DATA) start();
            else media.addEventListener('canplay', start, { once: true });
        }
    };
    unsubscribeAttach = store.subscribe(assignWhenAttached);
    assignWhenAttached();

    let errorActions = null;
    let previousError = null;
    const unsubscribeError = store.subscribe(() => {
        const error = selectError(store.state)?.error ?? null;

        if (error === previousError) return;
        previousError = error;

        if (! error) return;

        console.warn('[HBVideoPlayer] playback error', { src, code: error.code, message: error.message });

        errorActions ??= createErrorActions(player, media, src);
        if (errorActions) errorActions.textContent = errorHint(error, src);
    });

    return {
        player,
        media,
        destroy() {
            unsubscribeAttach();
            unsubscribeError();
            media.pause();
            // Destroying the player destroys its UI; removing the media element
            // tears down its playback engine (player.md, Lifecycle).
            player.destroy();
            player.remove();
            container.removeAttribute('data-hb-mounted');
            if (facade) facade.hidden = false;
        },
    };
}