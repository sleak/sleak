/**
 * Alpine registration list. Boot reads plugins, then data components, then inits.
 *
 * Registration is idempotent: a plugin is kept once per function, and a data
 * component or init once per name. Several components can declare the same
 * plugin, and a module that is both listed and discovered registers once.
 */

export function createRegistry() {
    const plugins = [];
    const data = new Map();
    const inits = new Map();

    const warnConflict = (kind, name) => {
        if (import.meta.env?.DEV) {
            console.warn(`[sleak] Alpine ${kind} "${name}" is registered twice with different functions. The first one is kept.`);
        }
    };

    return {
        plugin(fn) {
            if (!plugins.includes(fn)) {
                plugins.push(fn);
            }

            return this;
        },
        data(name, factory) {
            if (!data.has(name)) {
                data.set(name, { name, factory });
            } else if (data.get(name).factory !== factory) {
                warnConflict('data component', name);
            }

            return this;
        },
        init(name, fn) {
            if (!inits.has(name)) {
                inits.set(name, { name, fn });
            } else if (inits.get(name).fn !== fn) {
                warnConflict('init', name);
            }

            return this;
        },
        plugins() {
            return plugins.slice();
        },
        dataComponents() {
            return [...data.values()];
        },
        inits() {
            return [...inits.values()];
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
 * An Alpine plugin a component needs (directive, magic, or a package like
 * @alpinejs/focus). Installed once, however many components declare it.
 *
 * @param {Function} fn
 */
export function definePlugin(fn) {
    return { kind: 'plugin', fn };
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

        return;
    }

    if (descriptor.kind === 'plugin') {
        registry.plugin(descriptor.fn);
    }
}

/**
 * Register every descriptor exported by a set of modules, e.g. the result of
 * import.meta.glob(..., { eager: true }). A module may export `descriptor`,
 * `descriptors` (an array), or both. Modules are read in path order.
 *
 * @param {ReturnType<typeof createRegistry>} registry
 * @param {Record<string, { descriptor?: object, descriptors?: object[] }>} modules
 */
export function registerModules(registry, modules) {
    Object.keys(modules).sort().forEach((path) => {
        const module = modules[path];
        const descriptors = [module.descriptor, ...(module.descriptors ?? [])];

        descriptors.filter(Boolean).forEach((descriptor) => register(registry, descriptor));
    });
}

export const registry = createRegistry();
