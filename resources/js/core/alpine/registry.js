/**
 * Alpine registration list. Boot reads plugins, then data components, then inits.
 */

export function createRegistry() {
    const plugins = [];
    const data = [];
    const inits = [];

    return {
        plugin(fn) {
            plugins.push(fn);

            return this;
        },
        data(name, factory) {
            data.push({ name, factory });

            return this;
        },
        init(name, fn) {
            inits.push({ name, fn });

            return this;
        },
        plugins() {
            return plugins.slice();
        },
        dataComponents() {
            return data.slice();
        },
        inits() {
            return inits.slice();
        },
    };
}

/**
 * @param {string} name
 * @param {Function} factory
 */
export function defineComponent(name, factory) {
    return { kind: 'data', name, factory };
}

/**
 * An init receives a root node and may return a cleanup function.
 * It must be safe to call again for the same element.
 *
 * @param {string} name
 * @param {(root: ParentNode) => (Function|void)} fn
 */
export function defineInit(name, fn) {
    return { kind: 'init', name, fn };
}

/**
 * @param {ReturnType<typeof createRegistry>} registry
 * @param {{ kind: string, name?: string, factory?: Function, fn?: Function }} descriptor
 */
export function register(registry, descriptor) {
    if (descriptor.kind === 'data') {
        registry.data(descriptor.name, descriptor.factory);

        return;
    }

    if (descriptor.kind === 'init') {
        registry.init(descriptor.name, descriptor.fn);
    }
}

export const registry = createRegistry();
