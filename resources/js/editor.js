
/**
 * Import editor blocks
 */
import.meta.glob('./blocks/**/index.js', { eager: true });
import.meta.glob('./blocks/filters/**/*.jsx', { eager: true });
import domReady from '@wordpress/dom-ready';
import Alpine from 'alpinejs';
import focus from '@alpinejs/focus';
import mask from '@alpinejs/mask';
import { initCarousels } from '@components/organizers/carousel.js';
import { initializeIcons } from '@utilities/icons.jsx';

domReady(() => {
    Alpine.plugin(focus);
    Alpine.plugin(mask);
    window.Alpine = Alpine;
    Alpine.start();

    // Initialize icons from componentConfig
    initializeIcons();

    setTimeout(() => {
        initCarousels();
    }, 2000);
});