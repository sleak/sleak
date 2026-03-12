
/**
 * Import editor blocks
 */
import.meta.glob('./blocks/**/index.js', { eager: true });

/**
 * Import editor blocks
 */
import.meta.glob('./gutenberg/blocks/**/index.js', { eager: true });
import.meta.glob('./gutenberg/filters/**/*.jsx', { eager: true });
import domReady from '@wordpress/dom-ready';
import Alpine from 'alpinejs';
import focus from '@alpinejs/focus';
import mask from '@alpinejs/mask';
import collapse from '@alpinejs/collapse';
import { accordion } from '@components/organizers/accordion.js';
import { tabs } from '@components/organizers/tabs.js';
import { initCarousels } from '@components/organizers/carousel.js';
import { initImageSliders } from '@components/content/imageSlider.js';
import { video } from '@components/content/video.js'
import { initializeIcons } from '@gutenberg/utilities/icons.jsx';

domReady(() => {
    Alpine.data('accordion', accordion);
    Alpine.data('tabs', tabs);
    Alpine.data('video', video);

    Alpine.plugin(focus);
    Alpine.plugin(mask);
    Alpine.plugin(collapse);
    window.Alpine = Alpine;
    Alpine.start();

    // Initialize icons from componentConfig
    initializeIcons();

    setTimeout(() => {
        initCarousels();
        initImageSliders();
    }, 2000);
});