# Component runtime and Alpine boot

`resources/js/core/components` is the client-side component runtime. It registers Alpine data components, Alpine plugins, and imperative inits (carousel, image slider, press, scroll spy), then runs them through the Livewire lifecycle. `resources/js/app.js` starts it with `bootAlpine()`. Livewire still owns the Alpine instance. The theme registers onto it.

## Order

1. Plugins: `focus`, `mask`, `collapse`, and the Parity interactions, then any plugin a single component declares.
2. `Alpine.data` components.
3. Imperative inits (`carousel`, `imageSlider`, `press`, `smoothScroll`, `scrollSpy`).

`bootAlpine()` starts once, even when both `livewire:init` and the already-loaded check fire. Boot runs once per Alpine instance. Inits run again after `livewire:navigated`, and on `morph.added` for the new element. `livewire:navigating` runs the cleanups those inits returned. Each init must be safe to call twice for the same element.

## Discovery

`resources/js/core/components/modules.js` fills the registry. `bootAlpine()` and the editor canvas preview both import it. It registers two sets of modules:

1. A hand-written list for code that does not belong to a component: `resources/js/core` (header, press, smoothScroll, scrollSpy).
2. Every `*.js` file in a component folder under `app/View/Components/**` and every feature script under `resources/js/features/**` (not `*.test.js`). Nothing imports these by hand. The features folder does not need to exist.

A module registers what it exports as `descriptor`, `descriptors` (an array), or both. Registration is idempotent: a plugin is installed once per function, and a data component or init once per name. A second registration of the same name with a different function is ignored and warns in dev.

A component that has its own folder keeps its script next to the class:

```text
app/View/Components/Ui/Dialog/
├── Dialog.php
├── dialog.blade.php
└── dialog.js        # export const descriptor = defineComponent('dialog', dialog);
```

Another module that needs a component's exports imports it with a path from the theme root, e.g. `import { closeAllDrawers } from '/app/View/Components/Ui/Drawer/drawer.js';`.

## Add a data component

Export a descriptor from `{tag}.js` in the component folder. Nothing else needs to change:

```js
import { defineComponent } from '@core/components/registry.js';

export function panel() {
    return { open: false };
}

export const descriptor = defineComponent('panel', panel);
```

## Add an init

An init receives the root being scanned and may return a cleanup function.

```js
import { defineInit } from '@core/components/registry.js';
import { queryWithin } from '@core/components/query.js';

export function initPanels(root = document) {
    const mounted = [];

    queryWithin(root, '[data-component="panel"]').forEach((element) => {
        if (element.dataset.panelInitialized) {
            return;
        }

        element.dataset.panelInitialized = 'true';
        mounted.push(element);
    });

    return () => {
        mounted.forEach((element) => {
            delete element.dataset.panelInitialized;
        });
    };
}

export const descriptor = defineInit('panel', initPanels);
```

## Add a plugin

`focus` (`x-trap`, `$focus`), `mask` (`x-mask`), `collapse` (`x-collapse`), and the Parity interactions are registered globally in `modules.js`. Any markup can use them: components, layouts, partials, and block views. Add a plugin there when more than one place uses it.

A plugin that only one component needs is declared in that component's script. The registry installs each plugin once, before data components:

```js
import intersect from '@alpinejs/intersect';
import { definePlugin, defineComponent } from '@core/components/registry.js';

export const descriptors = [
    definePlugin(intersect),
    defineComponent('panel', panel),
];
```

The editor canvas calls `runInits(document)` for those mounts. It does not boot this registry's Alpine data. Preview components stay on the canvas `bootAlpine()` call. Do not read Alpine state from the parent editor.
