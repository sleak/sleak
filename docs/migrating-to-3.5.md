# Migrating to 3.5

Sleak 3.5 gives every component its own folder. The class, the Blade view, the Alpine script, and any component CSS sit together in `app/View/Components/{Category}/{Name}/`. Scripts and styles in those folders are discovered by Vite. Nothing is registered by hand.

Tags do not change. `<x-ui.dialog>` resolves to `Ui\Dialog\Dialog` the same way it resolved to `Ui\Dialog`, so templates, block `render.php` files, and Livewire views keep working.

## Packages

Component folders need the `sleak/parity` release that adds sibling views and safe discovery. Older Parity versions do not find a view next to the class, and their discovery loads `.blade.php` files in component folders as PHP.

## Layout

```text
app/View/Components/Ui/Dialog/
├── Dialog.php          # App\View\Components\Ui\Dialog\Dialog
├── dialog.blade.php    # the view
├── dialog.js           # Alpine component, registered automatically
└── dialog.css          # optional, imported into app.css and editor.css
```

The class is `{Name}.php`. Every other file is named after the tag in kebab case. A child component (AccordionItem, VerticalMenuItem) has its own folder. Blade cannot find `Organizers\Accordion\AccordionItem` from `<x-organizers.accordion-item>`.

## Rename table

| 3.4 | 3.5 |
| --- | --- |
| `app/View/Components/{Category}/{Name}.php` | `app/View/Components/{Category}/{Name}/{Name}.php` |
| `App\View\Components\{Category}\{Name}` | `App\View\Components\{Category}\{Name}\{Name}` |
| `resources/views/components/{category}/{tag}.blade.php` | `app/View/Components/{Category}/{Name}/{tag}.blade.php` |
| `resources/js/components/{category}/{module}.js` | `app/View/Components/{Category}/{Name}/{tag}.js` |
| `resources/js/components/index.js` | `resources/js/core/components/modules.js` |
| `resources/js/core/alpine/` | `resources/js/core/components/` |
| `@core/alpine/registry.js` | `@core/components/registry.js` |
| `@components` alias | removed |
| `forms/switch.blade.php`, `switch.js` | `Forms/SwitchControl/switch-control.blade.php`, `switch-control.js` |
| `content/imageSlider.js` | `Content/ImageSlider/image-slider.js` |
| `resources/css/partials/_field.css` | `Forms/Field/field.css` and `Forms/SwitchControl/switch-control.css` |
| `resources/css/partials/_lightgallery.css` and the lightGallery imports | `Content/ImageSlider/image-slider.css` |
| Accordion rules in `_interactions.css` | `Organizers/AccordionItem/accordion-item.css` |
| `@include('components.navigation.vertical-menu-item')` | `<x-navigation.vertical-menu-item :item="$item" />` |
| Anonymous `ui.theme-switcher` | Parity component `Ui/ThemeSwitcher` |
| Anonymous `navigation.breadcrumb`, `ui.video-play-toggle` | Class components with the same tags |
| `<x-styleguide.example>` | `<x-styleguide::example>` in `resources/views/styleguide/` |
| `window.openDialog` and friends set in `app.js` | Set by the component script (`dialog.js`, `drawer.js`) |
| `make:component` | `make:view-component` (Blade) or `parity:make` (Parity) |

`resources/views/components/` and `resources/js/components/` no longer exist.

## Views

A Blade component renders the view next to its class with `App\View\Concerns\RendersSiblingView` and has no `render()` method:

```php
namespace App\View\Components\Ui\Dialog;

use App\View\Concerns\RendersSiblingView;
use Roots\Acorn\View\Component;

class Dialog extends Component
{
    use RendersSiblingView;
}
```

A component that passes extra data renders the same file itself: `view()->file($this->siblingViewPath(), [...])`. A Parity component finds `{name}.blade.php` next to its class without a trait.

## Scripts

`resources/js/core/components/modules.js` registers every `*.js` file in a component folder and every file under `resources/js/features/`. A module exports `descriptor` or `descriptors`. Delete the import and the list entry for each moved module.

`focus`, `mask`, and `collapse` stay global. Declare a plugin with `definePlugin()` only when a single component needs it. See [alpine.md](alpine.md).

A module that needs another component's exports imports it from the theme root:

```js
import { closeAllDrawers } from '/app/View/Components/Ui/Drawer/drawer.js';
```

## Styles

Vite imports `{tag}.css` from every component folder into `app.css` and `editor.css`, and `resources/css/features/**.css` into `app.css`. Move CSS that only one component uses into its folder. `resources/css/partials` keeps site-wide styles: WordPress content, default links and buttons, press, shadows, and the Parity selection rule.

## Moving a site's own components

1. Create the folder and move the class, view, script, and component CSS into it. Update the namespace.
2. Replace `render()` with `use RendersSiblingView;`.
3. Remove the module from `resources/js/core/components/modules.js`, and any `window.*` globals from `app.js`.
4. Update `use` statements, such as in `App\Styleguide\Catalog`.
5. Rebuild the caches. The optimized classmap and the Parity schema cache still hold the old class names, and a stale classmap entry fails with `Failed opening required`.

```bash
composer dump-autoload -o
wp acorn parity:clear
wp acorn view:clear
wp acorn parity:manifest
npm run build
```

Commit the regenerated `resources/js/parity/manifest.json`.

## New components

```bash
wp acorn make:view-component Ui/Panel --script
wp acorn parity:make Ui/Badge --view
```

`parity:make` writes the folder layout by default. `--flat` keeps the 3.4 layout.
