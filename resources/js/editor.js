
/**
 * Import editor blocks
 */
import.meta.glob('./blocks/**/index.js', { eager: true });
import.meta.glob('./blocks/filters/**/*.jsx', { eager: true });
import domReady from '@wordpress/dom-ready';
import Alpine from 'alpinejs';
import focus from '@alpinejs/focus';
import mask from '@alpinejs/mask';
import { initCarousels } from './components/carousel.js';

domReady(() => {
    Alpine.plugin(focus);
    Alpine.plugin(mask);
    window.Alpine = Alpine;
    Alpine.start();

    setTimeout(() => {
        initCarousels();
    }, 2000);
});