import domReady from '@wordpress/dom-ready';
import Alpine from 'alpinejs';

domReady(() => {
    window.Alpine = Alpine;
    Alpine.start();
});
