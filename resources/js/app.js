import { header } from '@core/header.js'
import { ThemeManager } from '@core/themeManager.js'
import { themeSwitcher } from '@components/ui/themeSwitcher.js'
import { offcanvas, openOffcanvas, closeAllOffcanvases } from '@components/ui/offcanvas.js'
import { modal, openModal, confirmModal } from '@components/ui/modal.js'
import { combobox } from '@components/forms/combobox.js'
import { dropdown } from '@components/ui/dropdown.js'
import { segment } from '@components/ui/segment.js'
import { accordion } from '@components/organizers/accordion.js'
import { tabs } from '@components/organizers/tabs.js'
import { initCarousels } from '@components/organizers/carousel.js'
import { initImageSliders } from '@components/content/imageSlider.js'
import { video } from '@components/content/video.js'
import { initSmoothScroll } from '@core/smoothScroll.js'
import { initScrollSpy } from '@core/scrollSpy.js'
import focus from '@alpinejs/focus';
import mask from '@alpinejs/mask';
import collapse from '@alpinejs/collapse';

import.meta.glob([
    '../images/**',
    '../fonts/**',
]);

// Initialize theme manager
window.themeManager = new ThemeManager();

// Make helper functions available globally for Alpine templates
window.openOffcanvas = openOffcanvas;
window.closeAllOffcanvases = closeAllOffcanvases;
window.openModal = openModal;
window.confirmModal = confirmModal;

// Initialize carousels (non-Alpine dependent)
initCarousels();
initImageSliders();
initSmoothScroll();
initScrollSpy();

// Function to register Alpine components and plugins
function registerAlpineComponents() {
    // Get Alpine instance (Livewire exposes it globally)
    const Alpine = window.Alpine;
    
    if (!Alpine) {
        console.warn('Alpine.js not available. Make sure Livewire is loaded.');
        return false;
    }

    // Register core
    Alpine.data('header', header);
    Alpine.data('themeSwitcher', themeSwitcher);

    // Register components
    Alpine.data('offcanvas', offcanvas);
    Alpine.data('modal', modal);
    Alpine.data('combobox', combobox);
    Alpine.data('dropdown', dropdown);
    Alpine.data('segment', segment);
    Alpine.data('accordion', accordion);
    Alpine.data('tabs', tabs);
    Alpine.data('video', video);

    // Register Alpine plugins
    Alpine.plugin(focus);
    Alpine.plugin(mask);
    Alpine.plugin(collapse);
    
    return true;
}

// Register Alpine components when Livewire initializes
// The 'livewire:init' event fires before Alpine starts processing the DOM
document.addEventListener('livewire:init', () => {
    registerAlpineComponents();
});

// Also register if Livewire is already initialized (for cases where script loads after Livewire)
// This handles the case where app.js loads after @livewireScripts
if (window.Livewire && window.Alpine) {
    registerAlpineComponents();
}