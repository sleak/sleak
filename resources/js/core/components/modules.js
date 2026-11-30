/**
 * Fills the shared Alpine registry. Imported by bootAlpine() on the frontend
 * and by the editor canvas preview, so both get the same components.
 */
import focus from '@alpinejs/focus';
import mask from '@alpinejs/mask';
import collapse from '@alpinejs/collapse';
import { parityInteractions } from '@parity/alpine';
import { register, registerModules, registry } from './registry.js';
import { descriptor as header } from '@core/header.js';
import { descriptor as smoothScroll } from '@core/smoothScroll.js';
import { descriptor as press } from '@core/press.js';
import { descriptor as pill } from '@core/pill.js';
import { descriptor as scrollSpy } from '@core/scrollSpy.js';

// Plugins any markup may use: components, layouts, partials, and block views.
// A plugin that only one component needs is declared in that component's
// script with definePlugin() instead.
registry.plugin(focus); // x-trap, $focus
registry.plugin(mask); // x-mask
registry.plugin(collapse); // x-collapse
registry.plugin(parityInteractions);

[
    header,
    smoothScroll,
    press,
    pill,
    scrollSpy,
].forEach((descriptor) => register(registry, descriptor));

/**
 * Component and feature scripts register themselves. A `*.js` file next to a
 * component class (app/View/Components/Ui/Dialog/dialog.js) or in
 * resources/js/features/{name}/ (next to resources/css/features) is picked up
 * when it exports `descriptor` or `descriptors`. Nothing else needs to import
 * it. The features folder does not need to exist.
 *
 * The list above holds core modules that do not belong to a component.
 */
registerModules(registry, import.meta.glob(
    [
        '/app/View/Components/**/*.js',
        '/resources/js/features/**/*.js',
        '!**/*.test.js',
    ],
    { eager: true },
));

export { registry };
