# Alpine boot

`resources/js/app.js` boots Alpine through `bootAlpine()` in `resources/js/core/alpine`. Livewire still owns the Alpine instance. The theme registers onto it.

## Order

1. Plugins (`focus`, `mask`, `collapse`).
2. `Alpine.data` components.
3. Imperative inits (`carousel`, `imageSlider`, `smoothScroll`, `scrollSpy`).

Boot runs once per Alpine instance. Inits run again after `livewire:navigated`, and on `morph.added` for the new element. `livewire:navigating` runs the cleanups those inits returned. Each init must be safe to call twice for the same element.

## Add a data component

Export a descriptor from the module and register it in `resources/js/components/index.js`:

```js
import { defineComponent } from '@core/alpine/registry.js';

export function panel() {
    return { open: false };
}

export const descriptor = defineComponent('panel', panel);
```

```js
import { descriptor as panel } from '@components/ui/panel.js';

register(registry, panel);
```

## Add an init

An init receives the root being scanned and may return a cleanup function.

```js
import { defineInit } from '@core/alpine/registry.js';
import { queryWithin } from '@core/alpine/query.js';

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

The editor canvas calls `runInits(document)` for those mounts. It does not boot this registry's Alpine data. Preview components stay on the canvas `bootAlpine()` call. Do not read Alpine state from the parent editor.
