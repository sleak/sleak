import { ThemeManager } from './core/themeManager.js'
import { themeSwitcher } from './components/themeSwitcher.js'
import { header } from './layouts/header.js'
import { offcanvas, openOffcanvas, closeAllOffcanvases } from './components/offcanvas.js'
import { modal, openModal, confirmModal } from './components/modal.js'
import { combobox } from './components/combobox.js'
import { dropdown } from './components/dropdown.js'
import { accordion } from './components/accordion.js'
import { initCarousels } from './components/carousel.js'
import { initSmoothScroll } from './core/smoothScroll.js'
import { initScrollSpy } from './core/scrollSpy.js'
import Alpine from 'alpinejs';
import focus from '@alpinejs/focus';
import mask from '@alpinejs/mask';
import collapse from '@alpinejs/collapse';

import.meta.glob([
    '../images/**',
    '../fonts/**',
]);

// Initialize theme manager
window.themeManager = new ThemeManager();

// Register layouts
Alpine.data('header', header);

// Register components
Alpine.data('themeSwitcher', themeSwitcher);
Alpine.data('offcanvas', offcanvas);
Alpine.data('modal', modal);
Alpine.data('combobox', combobox);
Alpine.data('dropdown', dropdown);
Alpine.data('accordion', accordion);

// Initialize carousels
initCarousels();
initSmoothScroll();
initScrollSpy();

// Register Alpine plugins
Alpine.plugin(focus);
Alpine.plugin(mask);
Alpine.plugin(collapse);

// Make helper functions available globally for Alpine templates
window.openOffcanvas = openOffcanvas;
window.closeAllOffcanvases = closeAllOffcanvases;
window.openModal = openModal;
window.confirmModal = confirmModal;

// Start Alpine
window.Alpine = Alpine;
Alpine.start();