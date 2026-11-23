import { ThemeManager } from '@core/themeManager.js';
import { openDrawer, closeAllDrawers } from '@components/ui/drawer.js';
import { openDialog, confirmDialog } from '@components/ui/dialog.js';
import { bootAlpine } from '@core/alpine/index.js';
import { register, registry } from '@core/alpine/registry.js';

const featureModules = import.meta.glob('./features/**/*.js', { eager: true });

window.themeManager = new ThemeManager();

window.openDrawer = openDrawer;
window.closeAllDrawers = closeAllDrawers;
window.openDialog = openDialog;
window.confirmDialog = confirmDialog;

Object.values(featureModules).forEach((module) => {
    if (module.descriptor) {
        register(registry, module.descriptor);
    }
});

bootAlpine();
