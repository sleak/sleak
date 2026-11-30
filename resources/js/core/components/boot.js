import { registry as sharedRegistry } from './registry.js';

const booted = new WeakSet();
const livewireBound = new WeakSet();
let cleanups = [];

/**
 * Install plugins, then register data components. Once per Alpine instance.
 *
 * @param {object} Alpine
 * @param {ReturnType<import('./registry.js').createRegistry>} source
 * @returns {boolean} false when this Alpine instance was already booted
 */
export function boot(Alpine, source = sharedRegistry) {
    if (!Alpine || booted.has(Alpine)) {
        return false;
    }

    booted.add(Alpine);

    source.plugins().forEach((plugin) => {
        Alpine.plugin(plugin);
    });

    source.dataComponents().forEach(({ name, factory }) => {
        Alpine.data(name, factory);
    });

    return true;
}

/**
 * Run every init against root. Cleanup functions are kept until the next navigation.
 *
 * @param {ParentNode} root
 * @param {ReturnType<import('./registry.js').createRegistry>} source
 * @returns {Function[]}
 */
export function runInits(root = document, source = sharedRegistry) {
    const created = [];

    source.inits().forEach((init) => {
        const cleanup = init.fn(root);

        if (typeof cleanup === 'function') {
            created.push(cleanup);
            cleanups.push(cleanup);
        }
    });

    return created;
}

/**
 * Run and drop stored init cleanups.
 */
export function runCleanups() {
    const pending = cleanups;
    cleanups = [];
    pending.forEach((cleanup) => cleanup());
}

/**
 * Re-run inits after a Livewire navigation or morph, and clean up before navigating away.
 *
 * @param {object} Livewire
 * @param {ReturnType<import('./registry.js').createRegistry>} source
 * @returns {boolean}
 */
export function bindLivewire(Livewire, source = sharedRegistry) {
    if (!Livewire || livewireBound.has(Livewire)) {
        return false;
    }

    livewireBound.add(Livewire);

    const onNavigated = () => {
        runInits(document, source);
    };
    const onNavigating = () => {
        runCleanups();
    };

    document.addEventListener('livewire:navigated', onNavigated);
    document.addEventListener('livewire:navigating', onNavigating);

    if (typeof Livewire.hook === 'function') {
        Livewire.hook('morph.added', ({ el }) => {
            runInits(el, source);
        });
    }

    return true;
}
