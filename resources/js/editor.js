import domReady from '@wordpress/dom-ready';
import Alpine from 'alpinejs';
import focus from '@alpinejs/focus';

domReady(() => {
    Alpine.plugin(focus);
    window.Alpine = Alpine;
    Alpine.start();
});
