import { ThemeManager } from '@core/themeManager.js';
import { openOffcanvas, closeAllOffcanvases } from '@components/ui/offcanvas.js';
import { openModal, confirmModal } from '@components/ui/modal.js';
import { bootAlpine } from '@core/alpine/index.js';

window.themeManager = new ThemeManager();

window.openOffcanvas = openOffcanvas;
window.closeAllOffcanvases = closeAllOffcanvases;
window.openModal = openModal;
window.confirmModal = confirmModal;

bootAlpine();
