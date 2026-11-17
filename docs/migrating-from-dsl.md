# Migrating from the Sleak DSL to Parity 1.0

Sleak 2.x → 3.0 upgrade guide. For agents and humans migrating a site that still uses the theme-local `BaseComponent` + `app/Dsl` architecture onto [adamalexandersson/parity](https://packagist.org/packages/adamalexandersson/parity) 1.0.

**How / where.** This guide tells you *how* to rewrite each pattern. After merging the 3.0 theme code, run `wp acorn sleak:legacy` (or `wp acorn sleak:legacy --emit-json`) to find *where* site-specific DSL remains.

Parity itself ships no legacy surface — the old DSL was Sleak's private API. Install Parity first, then convert components.

## 1. Install Parity

Follow the package's [installation guide](https://github.com/adamalexandersson/parity/blob/main/docs/installation.md). Short version:

```bash
composer require adamalexandersson/parity
wp acorn vendor:publish --tag=parity-presets   # optional shared class maps
```

Wire the Vite plugin:

```js
import parity from './vendor/adamalexandersson/parity/vite.js';
// plugins: [parity(), ...]
```

```json
{
  "scripts": {
    "parity:manifest": "wp acorn parity:manifest",
    "predev": "npm run parity:manifest",
    "prebuild": "npm run parity:manifest"
  }
}
```

Move shared class maps from `config/components/common.php` into `config/parity/presets/` (or the published presets file). Theme-specific value casts go in `app/Integrations/Parity/Transforms.php`.

## 2. Mapping table

| Old DSL (`App\Dsl` / `BaseComponent`) | Parity 1.0 |
|--------------------------------------|------------|
| `extends BaseComponent` | `extends Parity\View\Component` |
| `compose(): ?array` → `->toConfigArray()` | `compose(): array` → `->toSchema()` |
| `parent::__construct(...func_get_args())` | Remove — lazy boot via `ComposesMarkup` |
| `Component::make('button')->meta(element: 'button')` | `Component::make('button', tag: 'button')` |
| `->meta(slot: 'content')` | `->slot()` / `->slot('name')` on the holding node |
| `->baseClasses('...')` | `->classes('...')` |
| `->attribute('size')->variant('md', '...')` | `->match('size')->case('md')->classes('...')->end()->end()` |
| `->matrix('a','b')->when(...)->and(...)` | `->match('a','b')->case(...)->classes('...')->end()->end()` |
| `->when('prop', 'classes')` | `->classes('...')->when('prop', true)` |
| `->includeCommon('justify')` | `->preset('justify')` |
| `->mapAttribute('href', 'link.href', 'string')` | `->attr('href')->from('link.href')->cast('string')->end()` |
| `->style('background-image', prop, cast, …)` | `->style('background-image')->from(...)->cast(...)->end()` |
| `Element::div('key')` / `Element::fragment('key')` | `Node::make('key', tag: 'div')` / `->fragment()` |
| `->propSlot('icon')` | `->slot('icon')` |
| Element `->slot()` | `->slot()` |
| `->link()` | `->linkable('link')` |
| `->component('icon')->map(...)` | `->component(...)->from()->map()->end()` |
| `config/components/common.php` | `config/parity/presets/` |
| `apply_filters('sleak/component_configs')` | Automatic Parity discovery |
| `window.componentConfig` | `window.parity.config` |
| `@dsl/components` / Vite alias `@dsl` | `@parity/components` / `parity()` in Vite |
| Hand-written React + Alpine in JSX | Schema Alpine for the front end; React attributes/context in the editor (dual-driver) |

Era 1 config-file components (`config/components/button.php` plus a hand-written `buildAttributes()`) are older still. Convert them straight to Parity `compose()` — do not reinvent the intermediate DSL.

## 3. Worked examples

### Simple — Button

**Before** (`BaseComponent` + DSL):

```php
return Component::make('button')
    ->meta(element: 'button', slot: 'content')
    ->link()
    ->baseClasses('inline-flex items-center …')
    ->attribute('size')
        ->variant('sm', 'px-4 py-2.5 text-sm')
        ->variant('md', 'px-6 py-3 text-sm')
        ->end()
    ->attribute('pill')
        ->variant('true', 'rounded-full')
        ->variant('false', 'rounded-lg')
        ->end()
    ->matrix('themeColor', 'themeType')
        ->when('primary')
            ->and('solid', 'bg-primary-500 text-white …')
            ->and('outline', 'border border-primary-500 …')
        ->end()
    ->toConfigArray();
```

**After** (Parity):

```php
return Component::make('button', tag: 'button')
    ->linkable('link')
    ->classes('inline-flex items-center …')
    ->match('size')
        ->case('sm')->classes('px-4 py-2.5 text-sm')->end()
        ->case('md')->classes('px-6 py-3 text-sm')->end()
        ->end()
    ->match('pill')
        ->case(true)->classes('rounded-full')->end()
        ->case(false)->classes('rounded-lg')->end()
        ->end()
    ->match('themeColor', 'themeType')
        ->case('primary', 'solid')->classes('bg-primary-500 text-white …')->end()
        ->case('primary', 'outline')->classes('border border-primary-500 …')->end()
        ->end()
    ->toSchema();
```

Note boolean cases: use `->case(true)` / `->case(false)`, not the string keys `'true'` / `'false'`. See [Pitfalls](#5-pitfalls).

### Matches and nested components — Alert

**Before:**

```php
->structure(
    Element::div('wrapper')->classes('flex …')->children(
        Element::div('icon')
            ->attribute('type')->variant('info', 'text-blue-600')->end()
            ->component('icon')->map('type', [
                'info' => 'heroicon-o-information-circle',
                // …
            ])->class('size-7')->end(),
        Element::div('content')->slot()
    )
)
```

**After:**

```php
->children([
    Node::make('wrapper', tag: 'div')
        ->classes('flex …')
        ->children([
            Node::make('icon', tag: 'div')
                ->match('type')->case('info')->classes('text-blue-600')->end()->end()
                ->component('ui.icon')
                    ->from('type')
                    ->map([
                        'info' => 'heroicon-o-information-circle',
                        // …
                    ])
                    ->class('size-7')
                    ->end(),
            Node::make('content', tag: 'div')->slot(),
        ]),
])
```

### Slots and presets — Section (excerpt)

**Before:**

```php
->includeCommon('justify', 'justify')
->includeCommon('verticalAlign')
->includeCommon('minHeight')->conditional('fullHeight', '!=', true)->end()
->style('background-image', 'backgroundImage', 'imageUrl', null, 'backgroundImage')
->structure(Element::fragment('content')->slot())
->toConfigArray() + [
    'containerBase' => 'w-full mx-auto',
    // …
];
```

**After:**

```php
->preset('justify')
->preset('verticalAlign')
->preset('minHeight') // condition via ->when / ->unless on the match or rule
->style('background-image')->from('backgroundImage')->cast('imageUrl')->asCssUrl()->end()
->children([
    Node::make('content')->fragment()->slot(),
])
->toSchema();
```

Extra keys bolted onto `toConfigArray()` (like `containerBase`) are not a Parity concept. Either express them in the schema or compose a real `Container` component in the block editor / Blade, as the current Section block does.

### Interactive — AccordionItem

**Before:** hand-written `resources/js/gutenberg/components/AccordionItem.jsx` reading `window.componentConfig`, stringifying booleans (`const boxedValue = boxed ? 'true' : 'false'`), and wiring Alpine with `x-data` / `x-on:click` in JSX.

**After:**

1. Put Alpine bindings on the **PHP schema** (`->xOn`, `->xShow`, `->xBind`, `{panel}` ID interpolation) so the published front end is interactive.
2. In the Gutenberg block `editor.jsx`, import `AccordionItem` from `@parity/components` and drive open/close from **block attributes and context** with React `onClick` — never sync Alpine from the editor.

```jsx
import { AccordionItem } from '@parity/components';

// Dual-driver: React owns editor state; Alpine attrs are suppressed in the canvas.
<AccordionItem {...attributes} editable setAttributes={setAttributes} blockProps={blockProps} />
```

See `app/View/Components/Organizers/AccordionItem.php` and `resources/js/gutenberg/blocks/accordion-item/editor.jsx` in this theme for the full pattern.

## 4. Deletion checklist

On a site still upgrading from Sleak 2.x, delete these after every consumer is migrated. The Sleak 3.0 reference theme has already removed them.

```
app/Abstracts/BaseComponent.php
app/Dsl/                          # entire directory
resources/js/gutenberg/dsl/
resources/views/dsl/component-structure.blade.php
config/components/common.php
config/components/{accordion,accordion-item,tabs,tab-item,buttons}.php   # if present
resources/js/gutenberg/components/*.jsx   # hand-written wrappers
```

Also remove:

- Vite alias `@dsl`
- `apply_filters('sleak/component_configs')` / `window.componentConfig` injection
- Thin Blade shells that only echo `{!! $content !!}` — Parity's `shell_view` covers them

**Keep while unmigrated components remain:** `app/Utilities/ClassFactory.php`, `AttributeFactory.php`, `InlineStyleFactory.php`, and `resources/js/utilities/classFactory.js`. Block gap options live in `resources/js/gutenberg/utilities/gapClasses.js`.

## 5. Pitfalls

### Boolean and enum normalization

The old DSL keyed variant maps on the **strings** `'true'` / `'false'`, and `BaseComponent::buildAttributes()` coerced:

```php
$lookupValue = is_bool($value) ? ($value ? 'true' : 'false') : $value;
```

Parity prefers real bool cases:

```php
->match('pill')
    ->case(true)->classes('rounded-full')->end()
    ->case(false)->classes('rounded-lg')->end()
    ->end()
```

Both string and bool cases can appear to work because Parity normalizes for comparison — a half-converted component looks fine and silently drifts. Convert every boolean attribute to `->case(true)` / `->case(false)`.

Optional enums: Parity treats `null` / `''` as matching a case labelled `'default'`. The old DSL simply missed the lookup and emitted nothing.

### React wrappers that stringified by hand

```js
const boxedValue = boxed ? 'true' : 'false';
config.boxed?.[boxedValue]
```

Delete that logic. Do not port it into the schema.

### Editor globals

Shrink `window.sleak` to icons and AJAX only (`App\Blocks\EditorConfig`). Component schemas live in `window.parity.config`, injected by the package.

## 6. Verify

```bash
wp acorn sleak:legacy          # must report zero findings when done
wp acorn parity:doctor
wp acorn parity:manifest
npm run build
```

Run `sleak:legacy` **after** merging 3.0 theme code so it finds custom DSL components your merge did not cover.
