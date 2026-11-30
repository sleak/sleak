import './modules.js';
import { bindLivewire, boot, runInits } from './boot.js';
import { registry } from './registry.js';

/**
 * Boot Alpine from Livewire, then run imperative inits.
 * Handles both livewire:init and a script that loads after Livewire.
 *
 * app.js is a module that runs after the Livewire script but before
 * DOMContentLoaded, so both paths can fire. Only the first one starts.
 */
export function bootAlpine() {
    let started = false;

    const start = () => {
        if (started) {
            return true;
        }

        const Alpine = window.Alpine;

        if (!Alpine) {
            console.warn('Alpine.js not available. Make sure Livewire is loaded.');

            return false;
        }

        started = true;

        boot(Alpine, registry);
        runInits(document, registry);

        if (window.Livewire) {
            bindLivewire(window.Livewire, registry);
        }

        return true;
    };

    document.addEventListener('livewire:init', start);

    if (window.Livewire && window.Alpine) {
        start();
    }
}

export { registry, runInits };
