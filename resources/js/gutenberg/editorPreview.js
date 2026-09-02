/**
 * Block preview initialization (iframe canvas only)
 *
 * Alpine.js, carousels, image sliders, and icons for server-rendered block
 * previews. Loaded by editor-iframe.js inside the WordPress 7.1+ canvas.
 * Do not call from the parent editor.js — that document is never the canvas.
 *
 * Keep this module free of @wordpress/* imports — the iframe canvas does not
 * provide the `wp` global that Vite's WordPress plugin expects.
 */
import Alpine from 'alpinejs';
import { accordion } from '@components/organizers/accordion.js';
import { tabs } from '@components/organizers/tabs.js';
import { video } from '@components/content/video.js';
import { segment } from '@components/ui/segment.js';
import focus from '@alpinejs/focus';
import mask from '@alpinejs/mask';
import collapse from '@alpinejs/collapse';
import { initCarousels } from '@components/organizers/carousel.js';
import { initImageSliders } from '@components/content/imageSlider.js';
import { initializeIcons } from '@gutenberg/utilities/iconsInit.js';
import { bridgeCanvasConfig, bootAlpine } from '@parity/canvas';

/**
 * Gutenberg 7.1 builds the canvas from a blob document. Scripts in <head>
 * run while document.body is still null; React then portals
 * <body class="block-editor-iframe__body"> after load.
 *
 * @param {Function} callback
 * @returns {void}
 */
export function whenCanvasBodyReady(callback) {
    const isCanvasBody = () =>
        document.body?.classList.contains('block-editor-iframe__body');

    if (isCanvasBody()) {
        callback();
        return;
    }

    const observer = new MutationObserver(() => {
        if (isCanvasBody()) {
            observer.disconnect();
            callback();
        }
    });

    observer.observe(document.documentElement, { childList: true });
}

export function initBlockPreview() {
    // The iframe has no wp_localize_script; config is injected as window.sleak.
    if (window.parent && window.parent !== window && ! window.sleak) {
        window.sleak = window.parent.sleak;
    }

    bridgeCanvasConfig();
    initializeIcons(document);

    bootAlpine(Alpine, {
        data: {
            accordion,
            tabs,
            video,
            segment,
        },
        plugins: [focus, mask, collapse],
    });

    initCarousels();
    initImageSliders();
}

/**
 * Re-initialize carousels/sliders when DOM changes (blocks re-rendered).
 * Alpine handles its own re-initialization via internal MutationObserver.
 * Must run after the canvas body exists.
 *
 * @returns {void}
 */
export function observeBlockPreviewUpdates() {
    whenCanvasBodyReady(() => {
        let reinitTimer = null;

        const observer = new MutationObserver(() => {
            clearTimeout(reinitTimer);
            reinitTimer = setTimeout(() => {
                initCarousels();
                initImageSliders();
            }, 300);
        });

        observer.observe(document.body, {
            childList: true,
            subtree: true,
        });
    });
}
