# AI Agent Documentation - Sleak WordPress Theme

This document provides comprehensive guidance for AI agents working with the Sleak WordPress theme. It is built with Roots Acorn and started from Roots Sage. Sage and Acorn are MIT licensed, copyright Roots Software LLC. Sleak is MIT licensed. See `LICENSE`.

## Table of Contents

- [Project Architecture](#project-architecture)
- [Command Usage](#command-usage)
- [Project Structure](#project-structure)
- [Service Providers](#service-providers)
- [Query lanes](#query-lanes)
- [How to add a feature](#how-to-add-a-feature)
- [Components](#components)
- [ACF Composer](#acf-composer)
- [Native Blocks](#native-blocks)
- [Asset Building](#asset-building)
- [Localization](#localization)
- [Testing](#testing)
- [Best Practices](#best-practices)

## Project Architecture

### Framework Stack

- **Started from**: Roots Sage (MIT, copyright Roots Software LLC)
- **Laravel integration**: Acorn (MIT, copyright Roots Software LLC)
- **PHP Standard**: PSR12
- **Autoloading**: PSR4
- **Namespace Root**: `App\`

### Key Concepts

This theme uses Laravel's service container and service providers pattern, but all Laravel commands must be run through WordPress CLI using `wp acorn` instead of `php artisan`. The theme follows a structured, namespace-based organization where different types of functionality are separated into logical folders and namespaces.

## Command Usage

### ⚠️ CRITICAL: Always Use `wp acorn`

**NEVER use `php artisan`** - This is a WordPress theme, not a standalone Laravel application. All Laravel commands must be prefixed with `wp acorn`.

**Correct:**
```bash
wp acorn make:livewire ExampleComponent
wp acorn tinker
wp acorn make:posttype Example
```

**Incorrect:**
```bash
php artisan make:livewire ExampleComponent  # ❌ WRONG
php artisan tinker  # ❌ WRONG
```

## Project Structure

### App Folder (`app/`)

The `app/` folder contains all autoloading classes organized by namespace:

#### `App\Admin`
- **Location**: `app/Admin/`
- **Purpose**: Admin-specific implementations
- **Registration**: Registered in `AdminServiceProvider`
- **Usage**: Code that only runs in the WordPress admin area

#### `App\Editor`
- **Location**: `app/Editor/`
- **Purpose**: Editor config and render filters
- **Classes**:
  - `Config.php` - `window.sleak` payload
  - `Filters/CoreImage.php` - core/image render_block filter (focal point, Image component)
  - `Filters/Tabs.php` - sleak/tabs render_block_data filter

#### `App\Styleguide`
- **Location**: `app/Styleguide/`
- **Purpose**: The component styleguide. Core theme code, registered from `ThemeServiceProvider`
- **Classes**:
  - `Catalog.php` - Groups, entries, and the example anchors the sidebar and the page share
  - `Props.php` - Prop tables from the component constructor and Parity `compose()` matches
- **Route**: `/styleguide`, outside production. `wp_get_environment_type()` must not be `production`. Views live in `resources/views/styleguide/`
- **Docs**: [docs/components.md](docs/components.md)

#### `App\View`
- **Location**: `app/View/`
- **Purpose**: Roots Sage default namespace for view-related classes

##### `App\View\Components`
- **Location**: `app/View/Components/`
- **Purpose**: Laravel Blade component controllers
- **Organization**: Organized into sub-namespaces:
  - `Ui/` - UI components (Button, Dialog, Drawer, Alert, Chip, etc.)
  - `Forms/` - Form components (Input, Select, Textarea, etc.)
  - `Navigation/` - Navigation components (Menu, VerticalMenu)
  - `Content/` - Content components (Card, Media)
  - `Organizers/` - Layout components (Grid, Section, Accordion, Carousel)
- **Layout**: One folder per component: `{Category}/{Name}/{Name}.php`, plus `{tag}.blade.php` and `{tag}.js` when the component needs them. See [docs/components.md](docs/components.md#component-folders)
- **Connection**: Alpine scripts sit next to the class and are registered automatically

##### `App\View\Chrome`
- **Location**: `app/View/Chrome/`
- **Purpose**: View chrome that is not a Blade component
- **Classes**:
  - `Header.php` - Header settings resolver
  - `Breadcrumbs.php` - Breadcrumb trail
  - `RouteMeta.php` - Document title and meta tags for named Laravel routes

##### `App\View\Navigation`
- **Location**: `app/View/Navigation/`
- **Purpose**: Menu preparation that is not a Blade component
- **Classes**:
  - `MenuItemEntityEnrichment.php` - Copies icon and color from the linked entity onto a menu item

##### `App\View\Composers`
- **Location**: `app/View/Composers/`
- **Purpose**: Provides data to views
- **Usage**: Each composer specifies which templates should receive the data
- **Best Practice**: Use for passing data to post type archive and single pages

#### `App\Features`
- **Location**: `app/Features/{Name}/`
- **Purpose**: A self-contained product feature. Search and TableOfContents are the references.
- **Registration**: `FeaturesServiceProvider` loads `{Name}/Init.php` when it extends a service provider
- **Creation**: `wp acorn make:feature {Name}`
- **Rule**: Shared UI and blocks stay in `app/View` and `resources/js/gutenberg`. Third-party clients stay in `app/Integrations`.

#### `App\Models`
- **Location**: `app/Models/`
- **Purpose**: Eloquent models for WordPress tables (`posts`, `postmeta`, `terms`, `term_taxonomy`, `term_relationships`)
- **Connection**: `wordpress` in `config/database.php` (same database and `$table` prefix as WordPress)

#### `App\Utilities`
- **Location**: `app/Utilities/`
- **Purpose**: Theme utilities that need WordPress. The folder is added with the first utility.
- **Shared helpers**: `AttributeFactory`, `ClassFactory`, `InlineStyleFactory`, `Color`, `Slug`, and `General` live in `sleak/support` (`Sleak\Support`).

#### `App\Integrations`
- **Location**: `app/Integrations/`
- **Purpose**: Third-party integrations (WordPress plugins, business systems, etc.)
- **Registration**: Auto-loaded via `IntegrationsServiceProvider`
- **Structure**: Each integration has its own folder with an `Init.php` service provider
- **Creation**: Use `wp acorn make:integration {Name}`
- **Example**: `app/Integrations/AdvancedCustomFields/`

#### `App\PostTypes`
- **Location**: `app/PostTypes/`
- **Purpose**: Entity classes, plus registration classes for custom types
- **Layout**: A custom type lives in `app/PostTypes/{Plural}/`. `{Name}.php` extends `Sleak\Query\PostEntity`. `PostType.php` extends `Sleak\Query\Registration\PostType`, carries `#[Entity(Name::class)]`, and is discovered by `sleak/query`. `Post`, `Page`, and `Attachment` stay as files directly in `app/PostTypes` because WordPress already registers those types. Built-in slugs are listed in `config/query.php`.
- **Creation**: Use `wp acorn make:posttype {Name}`

#### `App\Taxonomies`
- **Location**: `app/Taxonomies/`
- **Purpose**: Custom taxonomies
- **Base Class**: A custom taxonomy lives in `app/Taxonomies/{Plural}/`. `{Name}.php` extends `Sleak\Query\TermEntity`. `Taxonomy.php` extends `Sleak\Query\Registration\Taxonomy` and carries `#[Entity(Name::class)]`.
- **Registration**: Discovered by `sleak/query` from `config/query.php` paths. `Category` and `Tag` stay as files directly in `app/Taxonomies`.
- **Creation**: Use `wp acorn make:taxonomy {Name}`
- **Never**: Manually create taxonomy files - always use the command

### Resources Folder (`resources/`)

#### `resources/css/`
- **Structure**:
  - `app.css` - Main theme styles (built with Tailwind)
  - `features/` - Feature styles, imported into `app.css` by Vite
  - `editor.css` - Gutenberg editor styles
  - `admin.scss` - Admin area styles
  - `admin/` - Admin SCSS partials
  - `editor/` - Editor CSS partials
  - `partials/` - Site-wide styles: WordPress content, default links and buttons, press, shadows. Component-only CSS lives in the component folder (`{tag}.css`)
  - `theme/` - Design tokens (`_primitives.css`, `_semantic.css`)

#### `resources/js/`
- **Structure**:
  - `app.js` - Main frontend JavaScript (Alpine.js components)
  - `admin.js` - Admin area JavaScript
  - `editor.js` - Gutenberg editor JavaScript (loads blocks)
  - `blocks/` - Native Gutenberg blocks
  - `features/` - Feature scripts, next to `resources/css/features`. A module that exports `descriptor` is registered automatically. Import from other modules with `@features`. The folder is created with the first script
  - `core/` - General core implementations. `core/components/` is the component runtime: `registry.js` (descriptors), `modules.js` (core modules plus discovery of component and feature scripts), and `boot.js` / `index.js` (Alpine and Livewire lifecycle). Component scripts live in their component folder in `app/View/Components`
  - `utilities/` - General utilities across all JS files

#### `resources/views/`
- **Purpose**: Blade templates
- **Structure**:
  - `layouts/` - Layout templates
  - `blocks/` - Block templates
  - `partials/` - Reusable partials
  - `templates/` - Page templates
  - Standard WordPress templates (index.blade.php, single.blade.php, etc.)

#### `resources/lang/`
- **Purpose**: Localization files
- **Files**:
  - `sleak.pot` - Translation template
  - `sv_SE.po` - Swedish translations
  - `sv_SE.mo` - Compiled translations
  - `sleak-sv_SE-app-js.json` - JavaScript translations (app)
  - `sleak-sv_SE-editor-js.json` - JavaScript translations (editor)

#### `resources/svg/`
- **Purpose**: Custom SVG icons and graphics
- **Structure**:
  - `icons/` - Custom icon set (configured in `config/blade-icons.php`)
  - `logotypes/` - Logo files
  - `general/` - General SVG graphics
- **Usage**: Icons are available via Blade Icons component: `<x-icon name="icon-name" />`

## Service Providers

Service providers handle registration and booting of classes. They follow Laravel's service provider pattern.

### Main Service Provider

**`App\Providers\ThemeServiceProvider`**
- Registered in `functions.php`
- Registers and boots core services (`Header`, `Breadcrumbs`, `RouteMeta`). Theme setup lives in `app/theme.php`.
- Listens for `Sleak\Query\Events\PostTypeRegistered` and registers entry views
- Feeds `sleak/editor/config` from `App\Editor\Config`
- Registers other service providers:
  - `AdminServiceProvider`
  - `IntegrationsServiceProvider`
  - `FeaturesServiceProvider`
- `sleak/query`, `sleak/gutenberg`, and `sleak/parity` register themselves through Composer `extra.acorn.providers`

### Other Service Providers

- **`AdminServiceProvider`**: Registers classes in `App\Admin` namespace
- **`IntegrationsServiceProvider`**: Auto-loads integration `Init.php` service providers
- **`FeaturesServiceProvider`**: Auto-loads `app/Features/{Name}/Init.php`

## Query lanes

Two ways to read WordPress content:

- **Entity (default).** `Sleak\Query\PostQuery`, `PostFactory`, and `app/PostTypes/*` classes that extend `Sleak\Query\PostEntity`. Use this for templates, blocks, and anything that needs permalinks, ACF, thumbnails, or language. Pass an ID into `PostFactory::make()` when you already have one. Terms use `TermEntity` and `TermFactory`.
- **Eloquent (escape hatch).** `app/Models/*` on the `wordpress` connection in `config/database.php`. Use this for relational queries across `posts`, `postmeta`, and terms. The connection uses the same database and table prefix as WordPress. These models do not hydrate ACF or permalinks. Bridge back to the façade with the post ID.

## How to add a feature

Search is the reference layout.

1. `wp acorn make:feature {Name}` creates `app/Features/{Name}/Init.php`. `FeaturesServiceProvider` registers it.
2. Keep Livewire classes in `app/Features/{Name}/Livewire`. Put Blade views in `resources/views/features/{name}`. Register the Livewire components from `Init`.
3. Leave third-party clients in `app/Integrations`. Search uses Typesense only when `TYPESENSE_ENABLED=true`, and otherwise falls back to `PostQuery`.
4. Shared UI and blocks stay in `app/View` and `resources/js/gutenberg`.

```text
app/Features/Search/
  Init.php
  Livewire/Search.php
  Livewire/AdvancedSearch.php
resources/views/features/search/
```

Header quick search is `<livewire:search />`. The results page is the `search.sv` route, which renders `features.search.page`.

Table of contents is `<x-features.table-of-contents />` on the document page template. Register a feature Blade component from `Init` with a `features.` tag. CSS in `resources/css/features` loads with the app bundle. Feature scripts go in `resources/js/features/{name}/`. A module there that exports `descriptor` is registered automatically ([docs/alpine.md](docs/alpine.md)).

## Components

Shared vocabulary, the field contract, press, and the switch live in [docs/components.md](docs/components.md). The switch tag is `<x-forms.switch-control>` (`App\View\Components\Forms\SwitchControl\SwitchControl`). The styleguide is core theme code in `App\Styleguide`, registered from `ThemeServiceProvider`.

### Blade Components

Blade components are Laravel components in `app/View/Components/`. Each one owns a folder with its class, its view and its Alpine script (`Ui/Dialog/Dialog.php`, `dialog.blade.php`, `dialog.js`). Blade components render the sibling view with `App\View\Concerns\RendersSiblingView`. There is no `resources/views/components/`. Styleguide helpers are anonymous components in `resources/views/styleguide/` (`<x-styleguide::example>`). See [docs/components.md](docs/components.md#component-folders).

**Creation**: `wp acorn make:view-component Ui/Panel [--script]` for a Blade component, `wp acorn parity:make Ui/Badge [--view]` for a Parity component. Never `make:component`, which writes the old split layout.

**Organization**: Components are organized by namespace/category:
- `Ui/` - User interface components
- `Forms/` - Form elements
- `Navigation/` - Navigation components
- `Content/` - Content display components
- `Organizers/` - Layout and organization components

**Usage**: Components are used in Blade templates:
```blade
<x-ui.button>Click me</x-ui.button>
<x-forms.input name="email" />
```

### Livewire Components

Livewire components provide reactive functionality without writing custom JavaScript.

Feature Livewire classes live with the feature. Search is the reference: `app/Features/Search/Livewire/` and `resources/views/features/search/`. `Init` registers the component names, so the header still uses `<livewire:search />`.

`wp acorn make:livewire {Name}` remains available for a one-off component. Prefer a feature when the component owns routes, config, or views.

## ACF Composer

This theme uses the `log1x/acf-composer` package to register ACF fields, options, blocks, and widgets using PHP classes.

### Available Commands

```bash
# Create a field group
wp acorn acf:field ExampleField

# Create an options page
wp acorn acf:options ExampleOptions
wp acorn acf:options Options --full

# Create a partial (reusable field group)
wp acorn acf:partial ListItems

# Create a block
wp acorn acf:block ExampleBlock
wp acorn acf:block Example --localize

# Create a widget
wp acorn acf:widget ExampleWidget

# Cache ACF fields and blocks for performance
wp acorn acf:cache [--status]

# Clear ACF cache
wp acorn acf:clear
```

### Location

ACF Composer classes are located in `app/Integrations/AdvancedCustomFields/`.

**Never manually create ACF Composer files** - always use the commands above.

## Native Blocks

Native Gutenberg blocks are created with `sleak/gutenberg`.

### Creation Command

```bash
wp acorn make:block example
```

### Location

Native blocks are located in `resources/js/gutenberg/blocks/` and include:
- Block registration JavaScript
- Block editor JavaScript/JSX
- Block styles (CSS)
- Block template (PHP/Blade)

## Asset Building

### Build Tool: Vite

Assets are built using Vite, configured in `vite.config.js`.

### Entry Points

- `resources/css/app.css` - Main theme styles
- `resources/js/app.js` - Main frontend JavaScript
- `resources/css/editor.css` - Editor styles
- `resources/js/editor.js` - Editor JavaScript
- `resources/css/admin.scss` - Admin styles
- `resources/js/admin.js` - Admin JavaScript

### Build Commands

```bash
npm run dev      # Development build with hot reload
npm run build    # Production build
```

### Output

Built assets are output to `public/build/` directory.

## Localization

### Translation Files

Translation files are located in `resources/lang/`:
- `sleak.pot` - Translation template (source)
- `sv_SE.po` - Swedish translations
- `sv_SE.mo` - Compiled translations
- `sleak-sv_SE-app-js.json` - JavaScript translations (app)
- `sleak-sv_SE-editor-js.json` - JavaScript translations (editor)

### Translation Commands

```bash
# Generate translation template
npm run translate:pot

# Update translation files
npm run translate:update

# Generate JavaScript translations
npm run translate:js

# Compile all translations
npm run translate:compile
```

### Usage in Code

**PHP/Blade:**
```php
__('Text to translate', 'sleak')
_e('Text to translate', 'sleak')
```

**JavaScript:**
```javascript
// Translations are available via wp.i18n
wp.i18n.__('Text to translate', 'sleak')
```

## Testing

### Use Tinker for Testing

**Always use `wp acorn tinker`** for testing implementations and verifying code works.

**Never create random test files** - Tinker is the preferred method for interactive testing.

### Example Usage

```bash
wp acorn tinker
```

Then in Tinker:
```php
>>> $post = App\PostTypes\Example::first();
>>> $post->title
>>> // Test your code here
```

## Best Practices

### 1. Always Use Commands for Scaffolding

**DO:**
```bash
wp acorn make:posttype Example
wp acorn make:livewire Search
wp acorn acf:field ExampleField
```

**DON'T:**
- Manually create boilerplate files
- Copy-paste existing files and modify them
- Create files without using the appropriate command

### 2. Respect Namespace Organization

- Admin code → `App\Admin`
- Theme setup → `app/theme.php`
- View chrome → `App\View\Chrome` (`Header`, `Breadcrumbs`, `RouteMeta`)
- Menu preparation → `App\View\Navigation` (`MenuItemEntityEnrichment`)
- View components → `App\View\Components\{Category}\{Name}` (one folder per component)
- Features → `App\Features\{Name}`
- Shared helpers → `sleak/support` (`Sleak\Support`)
- Theme utilities that need WordPress → `App\Utilities`
- Integrations → `App\Integrations\{Name}`

### 3. Use Service Providers for Registration

- Register services in the appropriate service provider
- Use dependency injection via service container
- Follow Laravel service provider patterns

### 4. Component Organization

- One folder per component, grouped by category: class, view, script, and styles together
- Create components with `make:view-component` or `parity:make`
- Keep component logic in component classes, not views

### 5. Indentation

**Always use 4 spaces** for indentation across all file types:
- PHP
- Blade templates
- JavaScript/JSX
- SCSS/CSS

### 6. Code Style

- **PHP**: PSR12 standard
- **JavaScript**: Single quotes, 4 spaces, semicolons
- **SCSS**: 4 spaces, single quotes

### 7. Dark Mode

**Never add `dark:` classes** - Dark mode is handled by an automatic color swapping system. The theme will automatically handle dark mode without explicit dark mode classes.

### 8. Testing Workflow

1. Write code
2. Test in `wp acorn tinker`
3. Verify functionality
4. Commit changes

### 9. Asset Management

- Use Vite for all asset building
- Keep entry points organized
- Use npm scripts for build commands

### 10. Localization

- Always use translation functions for user-facing text
- Run translation commands after adding new translatable strings
- Keep translation keys consistent

## Quick Reference

### Common Commands

```bash
# Livewire
wp acorn make:feature Search

# Post Types
wp acorn make:posttype {Name}

# Taxonomies
wp acorn make:taxonomy {Name}

# Integrations
wp acorn make:integration {Name}

# ACF
wp acorn acf:field {Name}
wp acorn acf:block {Name}
wp acorn acf:options {Name}

# Native Blocks
wp acorn make:block {name}

# Components (one folder each, see docs/components.md)
wp acorn parity:make Ui/Badge --view
wp acorn make:view-component Ui/Panel --script

# Parity
wp acorn parity:doctor
wp acorn parity:manifest

# Testing
wp acorn tinker

# Translations
npm run translate:pot
npm run translate:update
npm run translate:js

# Assets
npm run dev
npm run build
```
### File Locations

- **PHP Classes**: `app/{Namespace}/`
- **Shared helpers**: `sleak/support` (`Sleak\Support`)
- **Blade Views**: `resources/views/`
- **Entry templates**: `resources/views/entries/` ([docs/entries.md](docs/entries.md))
- **Component runtime** (registry, discovery, Alpine boot): `resources/js/core/components` ([docs/alpine.md](docs/alpine.md))
- **JavaScript**: `resources/js/`
- **Styles**: `resources/css/`
- **Translations**: `resources/lang/`
- **SVG Icons**: `resources/svg/`
- **Built Assets**: `public/build/`

### Parity components

Install from Packagist. The theme requires `sleak/parity:^1.2`, and `sleak/support`, `sleak/query`, and `sleak/gutenberg` at `^1.0`. Optional: publish root config with `wp acorn vendor:publish --tag=parity`, and additive presets with `--tag=parity-presets`.

`composer.json` has no path repositories. The committed lock records GitHub zipballs, and releases install the package tags from Packagist.

#### Local package development

On the Valet site, `~/.zshenv` points `COMPOSER_HOME` at the site `.composer` home while the shell is inside that site. That home maps the four packages to `~/Packages` as path repositories. Nothing in the theme repository changes, so a release never sees it.

Each path repository needs a `versions` alias. A path repository otherwise reports `dev-main` or `dev-<branch>`, which does not satisfy `^1.x`, and Composer refuses to install. With `1.x-dev` it works for whatever branch is checked out:

```json
{
    "name": "sleak-parity",
    "type": "path",
    "url": "/Users/<you>/Packages/parity",
    "options": {
        "symlink": true,
        "versions": { "sleak/parity": "1.x-dev" }
    }
}
```

Repeat it for `support`, `query` and `gutenberg`. Raise the alias to `2.x-dev` when the theme moves to a new major.

Link the local checkouts:

```bash
composer update sleak/support sleak/query sleak/gutenberg sleak/parity
```

`vendor/sleak/*` becomes symlinks to `~/Packages`, and the theme runs the branch checked out in each package. This rewrites `composer.lock` to path packages. Do not commit or deploy that lock: `scripts/check-composer-lock.sh` rejects it, and CI runs it.

Go back to the committed lock before a commit that touches `composer.lock`, or before a deploy:

```bash
git checkout composer.lock
composer install
```

`composer install` follows the lock, so it reinstalls the GitHub zipballs even with the site home. To move the published lock to new package tags, refresh it with a Composer home that has no path repositories:

```bash
COMPOSER_HOME="$HOME/.composer" composer update sleak/support sleak/query sleak/gutenberg sleak/parity
```

Run the `composer update` above again to link the local packages afterwards.

Wire the editor with the Vite plugins:

```js
import parity from './vendor/sleak/parity/vite.js';
import gutenberg from './vendor/sleak/gutenberg/vite.js';
// plugins: [parity(), gutenberg(), ...]
```

Regenerate the committed manifest before builds: `npm run parity:manifest` (hooked via `predev` / `prebuild`).

Schema-driven components use native `Sleak\Parity\View\Component` / `Sleak\Parity\Node` via `compose()` on classes extending `Sleak\Parity\View\Component`. Shared class maps: `config/parity/presets/`. The JavaScript ids `@parity` and `window.parity` stay.

Theme-specific transforms live in `app/Integrations/Parity/` (`Transforms.php`), auto-loaded by `IntegrationsServiceProvider`.

Parity editor schemas are injected as `window.parity.config`. Import blocks from `@parity/components` (virtual module from the Vite plugin). Canvas helpers: `bridgeCanvasConfig` / `bootAlpine` from `@parity/canvas`. Icon and AJAX config for the editor are built by `App\Editor\Config` and injected as `window.sleak` (filter: `sleak/editor/config`).

**Dual-driver interactivity:** the published frontend uses Alpine from the PHP schema. The Gutenberg canvas keeps `editor.alpine = suppress` — interactive state lives in block attributes and context, driven from `editor.jsx`. Never sync Alpine from the editor (`Alpine.$data`, mirroring clicks into `x-data`).

Recipe for future interactive organizers:

1. Persist editor-visible state in block attributes and/or parent context.
2. Drive visibility/ARIA from those values in `editor.jsx` (`blockProps`, editor CSS, or React props).
3. Wire controls with React `onClick` / event delegation — never Alpine.
4. Leave full Alpine bindings in the PHP schema for the published frontend.

```bash
wp acorn parity:doctor
wp acorn parity:cache
wp acorn parity:manifest
```

## Design tokens

Markup uses semantic roles (`bg-page`, `text-primary`, `bg-brand-primary`, `ring-accent`, `rounded-default`), not raw palette utilities. Do not add `dark:` color utilities. Dark mode rebinds color roles in `resources/css/theme/_semantic.css`. The theme has no `dark:` utilities. `dark` in the Section and Plain Card editors is a block attribute.

Primitives live in `resources/css/theme/_primitives.css`: palette, containers, `--text-xs` through `--text-9xl`, and the radius scale. Semantic roles point at those. Radius roles are `rounded-subtle`, `rounded-default`, `rounded-large`, and `rounded-pill`. `accent` is brand primary and is the focus ring. Component roles (`button`, `icon`, `alert`, `input`, `modal`) alias the color roles. The editor palette comes from `theme.json`.

Type roles (`text-caption`, `text-interface`, `text-body`, `text-preamble`, `text-heading-*`, `text-display-*`) are for content that is that role. Component chrome uses `text-xs` through `text-9xl`. `text-primary` and `text-secondary` are colors. Space roles stay on gap and stack. Padding stays on the numeric scale.

See `docs/design-tokens.md`.

## Summary

This theme follows a structured, Laravel-inspired architecture within WordPress. Key principles:

1. **Always use `wp acorn`** instead of `php artisan`
2. **Use commands for scaffolding** - never manually create boilerplate
3. **Respect namespace organization** - keep code in appropriate folders
4. **Use service providers** for registration
5. **Test with Tinker** - don't create test files
6. **4 spaces indentation** everywhere
7. **Follow PSR12** for PHP code style

When in doubt, check this document or use the appropriate `wp acorn` command to scaffold what you need.

