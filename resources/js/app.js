import { ThemeManager } from '@core/themeManager.js';
import { openOffcanvas, closeAllOffcanvases } from '@components/ui/offcanvas.js';
import { openModal, confirmModal } from '@components/ui/modal.js';
import { bootAlpine } from '@core/alpine/index.js';
import { register, registry } from '@core/alpine/registry.js';

const featureModules = import.meta.glob('./features/**/*.js', { eager: true });

window.themeManager = new ThemeManager();

window.openOffcanvas = openOffcanvas;
window.closeAllOffcanvases = closeAllOffcanvases;
window.openModal = openModal;
window.confirmModal = confirmModal;

Object.values(featureModules).forEach((module) => {
    if (module.descriptor) {
        register(registry, module.descriptor);
    }
});

bootAlpine();
