/**
 * Block preview initialization
 *
 * Alpine.js, carousels, image sliders, and icons for server-rendered block previews.
 * Used by both editor.js (parent window, non-iframe mode) and editor-iframe.js
 * (inside iframe, all-v3 mode). Single source of truth for what to register.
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

export function initBlockPreview() {
    // In iframe mode: sleak is injected via inline script (with icons+svg).
    // In parent mode: sleak comes from wp_localize_script on editor-js.
    if (window.parent && window.parent !== window) {
        if (!window.sleak) {
            window.sleak = window.parent.sleak;
        }

        if (!window.sprout?.config && window.parent.sprout?.config) {
            window.sprout = window.sprout || {};
            window.sprout.config = window.parent.sprout.config;
        }
    }
    initializeIcons();

    Alpine.data('accordion', accordion);
    Alpine.data('tabs', tabs);
    Alpine.data('video', video);
    Alpine.data('segment', segment);

    Alpine.plugin(focus);
    Alpine.plugin(mask);
    Alpine.plugin(collapse);

    window.Alpine = Alpine;
    Alpine.start();

    initCarousels();
    initImageSliders();
}

/**
 * Re-initialize carousels/sliders when DOM changes (blocks re-rendered).
 * Alpine handles its own re-initialization via internal MutationObserver.
 */
export function observeBlockPreviewUpdates() {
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
}
