## About Sleak

WordPress starter theme with Laravel Blade components, templates and a modern development workflow.

## Features

- 🔧 Clean, efficient theme templating with Laravel Blade
- ⚡️ Modern front-end development workflow powered by Vite
- 🎨 A clean starting point for theme styles using [Sass](https://sass-lang.com/)
- 🚀 Harness the power of Laravel with [Acorn integration](https://github.com/roots/acorn)
- 📦 Block editor support built-in
- 🎯 Structured namespace-based organization
- 🔌 Service provider pattern for clean code organization
- 🧩 Component-based architecture with Blade and Livewire

## Requirements

Make sure all dependencies have been installed before moving on:

- [Acorn](https://docs.roots.io/acorn/docs/installation/) v6
- [WordPress](https://wordpress.org/) >= 5.9
- [PHP](https://secure.php.net/manual/en/install.php) >= 8.4 (with [`php-mbstring`](https://secure.php.net/manual/en/book.mbstring.php) enabled)
- [Composer](https://getcomposer.org/download/)
- [Node.js](http://nodejs.org/) ^20.19 or >= 22.12
- [NPM](https://www.npmjs.com/)
- [Alpine.js](https://alpinejs.dev/) (included)
- [Advanced Custom Fields PRO](https://www.advancedcustomfields.com/pro/) for theme options, page and menu fields, and the ACF blocks. The theme runs without it. Those fields stay empty until ACF Pro is active.

## Project Architecture

Sleak is its own theme. It is built with [Roots Acorn](https://roots.io/acorn/) and started from [Roots Sage](https://roots.io/sage/). Sage and Acorn are MIT licensed, copyright Roots Software LLC.

### Framework Stack

- **Started from**: [Roots Sage](https://roots.io/sage/)
- **Laravel integration**: [Acorn](https://roots.io/acorn/) (Laravel for WordPress)
- **PHP Standard**: PSR12
- **Autoloading**: PSR4
- **Namespace Root**: `App\`

### Key Concepts

This theme uses Laravel's service container and service providers pattern. All Laravel commands must be run through WordPress CLI using `wp acorn` instead of `php artisan`. The theme follows a structured, namespace-based organization where different types of functionality are separated into logical folders and namespaces.

**⚠️ Important**: Always use `wp acorn` instead of `php artisan` for all Laravel commands.

```bash
# ✅ Correct
wp acorn make:livewire Search
wp acorn tinker
wp acorn make:posttype Product

# ❌ Incorrect
php artisan make:livewire Search  # This won't work!
```

## Theme Structure

```sh
themes/sleak/   # → Root of your Sleak based theme
├── app/                            # → Theme PHP (autoloaded classes)
│   ├── Admin/                      # → Admin-specific functionality
│   ├── Console/                    # → Console commands
│   │   └── Commands/               # → Custom artisan commands
│   ├── Editor/                     # → Editor config and render filters
│   │   ├── Config.php              # → window.sleak payload
│   │   └── Filters/                # → Render filters (e.g. core/image)
│   │       └── CoreImage.php       # → core/image → Image component
│   ├── theme.php                   # → Theme setup (supports, menus, assets)
│   ├── Features/                   # → Product features (Search, TableOfContents)
│   ├── Models/                     # → Eloquent models on the wordpress connection
│   ├── Integrations/                # → Third-party integrations
│   │   └── AdvancedCustomFields/   # → ACF integration
│   │       ├── Init.php            # → Integration initialization
│   │       ├── Acf.php             # → ACF wrapper methods
│   │       ├── Console/            # → ACF console commands
│   │       ├── Fields/             # → ACF field groups
│   │       └── FieldTypes/         # → Custom ACF field types
│   ├── PostTypes/                  # → Built-ins, plus {Plural}/PostType.php for custom types
│   ├── Taxonomies/                 # → Custom taxonomies (use command to generate)
│   ├── Providers/                  # → Service providers
│   │   ├── ThemeServiceProvider.php
│   │   ├── AdminServiceProvider.php
│   │   ├── IntegrationsServiceProvider.php
│   │   └── FeaturesServiceProvider.php
│   └── View/                       # → View components and composers
│       ├── Chrome/                 # → Header, breadcrumbs
│       ├── Navigation/             # → Menu preparation (not Blade components)
│       ├── Components/             # → Blade component controllers
│       │   ├── Ui/                 # → UI components (Button, Dialog, Drawer, Chip, etc.)
│       │   ├── Forms/              # → Form components (Input, Select, etc.)
│       │   ├── Navigation/         # → Navigation components
│       │   ├── Content/            # → Content components
│       │   └── Organizers/         # → Layout components
│       └── Composers/              # → View composers (provide data to views)
├── config/                         # → Config files
│   ├── acf.php                     # → ACF fields configuration
│   └── components/                 # → Component configurations
├── routes/                         # → Route definitions
│   ├── api.php                     # → API routes
│   └── web.php                     # → Web routes
├── stubs/                          # → Code generation stubs
│   └── integration/                # → Integration stubs
├── composer.json                   # → Autoloading for `app/` files
├── composer.lock                   # → Composer lock file (never edit)
├── public/                         # → Built theme assets (never edit)
├── functions.php                   # → Theme bootloader
├── index.php                       # → Theme template wrapper
├── node_modules/                   # → Node.js packages (never edit)
├── package.json                    # → Node.js dependencies and scripts
├── resources/                      # → Theme assets and templates
│   ├── css/                        # → Theme stylesheets
│   │   ├── app.css                 # → Main theme styles (Tailwind)
│   │   ├── editor.css              # → Gutenberg editor styles
│   │   ├── admin.scss              # → Admin area styles
│   │   ├── admin/                  # → Admin SCSS partials
│   │   ├── editor/                 # → Editor CSS partials
│   │   ├── partials/               # → Site-wide styles (content, links, buttons)
│   │   └── theme/                  # → Design tokens
│   ├── fonts/                      # → Theme fonts
│   ├── images/                     # → Theme images
│   ├── js/                         # → Theme javascript
│   │   ├── app.js                  # → Main frontend (Alpine.js components)
│   │   ├── admin.js               # → Admin area JavaScript
│   │   ├── editor.js              # → Gutenberg editor (loads blocks)
│   │   ├── gutenberg/                # → Native Gutenberg blocks
│   │   ├── components/            # → Alpine.js components (connected to Blade)
│   │   ├── core/                  # → General core implementations
│   │   └── utilities/              # → General utilities across JS files
│   ├── lang/                       # → Translation files
│   │   ├── sleak.pot              # → Translation template
│   │   ├── sv_SE.po               # → Swedish translations
│   │   └── *.json                 # → JavaScript translations
│   ├── svg/                        # → Custom SVG icons and graphics
│   │   ├── icons/                 # → Custom icon set
│   │   ├── logotypes/             # → Logo files
│   │   └── general/               # → General SVG graphics
│   └── views/                      # → Theme templates (Blade)
│       ├── components/             # → Component templates
│       ├── layouts/                # → Layout templates
│       ├── partials/               # → Partial templates
│       ├── templates/              # → Base templates
│       └── livewire/               # → Livewire component views
├── screenshot.png                  # → Theme screenshot for WP admin
├── style.css                       # → Theme meta information
├── vendor/                         # → Composer packages (never edit)
└── vite.config.js                  # → Vite configuration file
```

## Folder Structure & Namespaces

### App Folder Organization

The `app/` folder contains all autoloading classes organized by namespace. Each namespace serves a specific purpose:

#### `App\Admin`
**Location**: `app/Admin/`  
**Purpose**: Admin-specific implementations that only run in the WordPress admin area  
**Registration**: Registered in `AdminServiceProvider`

**Example**: Admin assets, cleanup, custom admin functionality

#### `App\Editor`
**Location**: `app/Editor/`  
**Purpose**: Editor config and render filters  
**Classes**:
- `Config.php` - `window.sleak` payload
- `Filters/CoreImage.php` - core/image render_block filter
- `Filters/Tabs.php` - sleak/tabs render_block_data filter

#### `app/theme.php`
**Location**: `app/theme.php`  
**Purpose**: Theme setup (supports, menus, assets). Loaded from `functions.php`, not a class.

#### `App\View\Chrome`
**Location**: `app/View/Chrome/`  
**Purpose**: Header settings, breadcrumbs, and route meta tags  
**Classes**:
- `Header.php` - Header settings resolver
- `Breadcrumbs.php` - Breadcrumb trail
- `RouteMeta.php` - Document title and meta tags for named Laravel routes

#### `App\View\Navigation`
**Location**: `app/View/Navigation/`  
**Purpose**: Menu preparation that is not a Blade component  
**Classes**:
- `MenuItemEntityEnrichment.php` - Copies icon and color from the linked entity onto a menu item

#### `App\Features`
**Location**: `app/Features/{Name}/`  
**Purpose**: A self-contained product feature. Search and TableOfContents are the references.  
**Registration**: `FeaturesServiceProvider` loads `Init.php`  
**Creation**: `wp acorn make:feature {Name}`

#### `App\Models`
**Location**: `app/Models/`  
**Purpose**: Eloquent models for the WordPress tables  
**Connection**: `wordpress` in `config/database.php`, same database and table prefix as WordPress

#### `App\View\Components`
**Location**: `app/View/Components/`  
**Purpose**: Laravel Blade component controllers  
**Organization**: Organized into sub-namespaces for better structure:
- `Ui/` - User interface components (Button, Dialog, Drawer, Alert, Chip, etc.)
- `Forms/` - Form elements (Input, Select, Textarea, CheckboxRadio, etc.)
- `Navigation/` - Navigation components (Menu, VerticalMenu)
- `Content/` - Content display components (Card, Media)
- `Organizers/` - Layout and organization components (Grid, Section, Accordion, Carousel)

**Connection**: Each component owns a folder in `app/View/Components/{Category}/{Name}/` with its class, Blade view and Alpine script. See `docs/components.md`.

**Usage Example**:
```blade
<x-ui.button>Click me</x-ui.button>
<x-forms.input name="email" type="email" />
<x-navigation.menu :items="$menuItems" />
```

#### `App\View\Composers`
**Location**: `app/View/Composers/`  
**Purpose**: Provides data to views  
**Usage**: Each composer specifies which templates should receive the data  
**Best Practice**: Use for passing data to post type archive and single pages

**Example**: A composer that provides data to all single post templates

#### `App\Livewire`
Feature Livewire classes live inside the feature. Search is `app/Features/Search/Livewire/`. `wp acorn make:livewire` still scaffolds a one-off component. Prefer a feature when the UI owns routes, config, or views.

**Usage in Blade**:
```blade
<livewire:search />
```

`AttributeFactory`, `ClassFactory`, `InlineStyleFactory`, `Color`, `Slug`, and `General` are `Sleak\Support` in the `sleak/support` package.

#### `App\Integrations`
**Location**: `app/Integrations/`  
**Purpose**: Third-party integrations (WordPress plugins, business systems, etc.)  
**Registration**: Auto-loaded via `IntegrationsServiceProvider`  
**Structure**: Each integration has its own folder with an `Init.php` service provider  
**Creation**: Use `wp acorn make:integration {Name}`

**Example**: `app/Integrations/AdvancedCustomFields/`

#### `App\PostTypes`
**Location**: `app/PostTypes/`  
**Purpose**: Façade models, and registration classes for custom types  
**Layout**: `app/PostTypes/{Plural}/{Name}.php` extends `Sleak\Query\PostEntity`. `app/PostTypes/{Plural}/PostType.php` extends `Sleak\Query\Registration\PostType` and is discovered by `sleak/query`. `Post`, `Page`, and `Attachment` stay directly in `app/PostTypes`.  
**Creation**: Use `wp acorn make:posttype {Name}`  
**⚠️ Never**: Manually create post type files or nest them in a directory

#### `App\Taxonomies`
**Location**: `app/Taxonomies/`  
**Purpose**: Custom taxonomies  
**Base Class**: `app/Taxonomies/{Plural}/{Name}.php` extends `Sleak\Query\TermEntity`. `app/Taxonomies/{Plural}/Taxonomy.php` extends `Sleak\Query\Registration\Taxonomy`.  
**Registration**: Discovered by `sleak/query`. `Category` and `Tag` stay directly in `app/Taxonomies`.  
**Creation**: Use `wp acorn make:taxonomy {Name}`  
**⚠️ Never**: Manually create taxonomy files - always use the command

## Service Providers

Service providers handle registration and booting of classes. They follow Laravel's service provider pattern.

### Main Service Provider

**`App\Providers\ThemeServiceProvider`**
- Registered in `functions.php`
- Registers and boots core services (Header, Breadcrumbs, RouteMeta). Theme setup lives in `app/theme.php`.
- Registers other service providers:
  - `AdminServiceProvider`
  - `IntegrationsServiceProvider`
  - `FeaturesServiceProvider`

### Other Service Providers

- **`AdminServiceProvider`**: Registers classes in `App\Admin` namespace
- **`IntegrationsServiceProvider`**: Auto-loads integration `Init.php` service providers
- **`FeaturesServiceProvider`**: Auto-loads `app/Features/{Name}/Init.php`

## Available Commands

### ⚠️ Important: Always Use `wp acorn`

All Laravel commands must be prefixed with `wp acorn` instead of `php artisan`.

### Theme Commands

Generate custom post types, taxonomies, integrations, and Livewire components:

```bash
# Create a new post type (Events/Event.php and Events/PostType.php)
wp acorn make:posttype Product

# Create a new taxonomy
wp acorn make:taxonomy ProductCategory

# Create a new integration
wp acorn make:integration PaymentGateway

# Create a feature (Search is the reference)
wp acorn make:feature Search

# Create a one-off Livewire component
wp acorn make:livewire ExampleComponent
```

### ACF Composer Commands

Create ACF fields, blocks, widgets, and option pages using [ACF Composer](https://github.com/Log1x/acf-composer):

```bash
# Create a field group
wp acorn acf:field ProductFields

# Create an options page
wp acorn acf:options ThemeOptions
wp acorn acf:options Options --full

# Create a partial (reusable field group)
wp acorn acf:partial ListItems

# Create a block
wp acorn acf:block HeroBlock
wp acorn acf:block Hero --localize

# Create a widget
wp acorn acf:widget RecentPosts

# Cache ACF fields and blocks for performance
wp acorn acf:cache [--status]

# Clear ACF cache
wp acorn acf:clear
```

### Native block commands

```bash
wp acorn make:block hero
wp acorn make:block hero --template=innerblocks
```

### Testing with Tinker

Use Laravel Tinker for testing implementations:

```bash
# Start Tinker
wp acorn tinker
```

**Example Tinker Session**:
```php
>>> $post = App\PostTypes\Product::first();
=> App\PostTypes\Product {#1234}
>>> $post->title
=> "Example Product"
>>> // Test your code here
```

**⚠️ Never create random test files** - Tinker is the preferred method for interactive testing.

## Components

### Blade Components

Blade components are Laravel components in `app/View/Components/{Category}/{Name}/`. The view (`{tag}.blade.php`) and Alpine script (`{tag}.js`) sit next to the class.

**Organization**: Components are organized by namespace/category for better structure.

**Usage Examples**:
```blade
{{-- UI Components --}}
<x-ui.button>Click me</x-ui.button>
<x-ui.dialog data-ref="example">Content</x-ui.dialog>
<x-ui.alert type="success">Success message</x-ui.alert>

{{-- Form Components --}}
<x-forms.input name="email" type="email" label="Email" />
<x-forms.select name="country" :options="$countries" />
<x-forms.textarea name="message" />

{{-- Navigation Components --}}
<x-navigation.menu :items="$menuItems" />
<x-navigation.vertical-menu :items="$menuItems" />

{{-- Layout Components --}}
<x-organizers.grid columns="3">
    <x-organizers.grid-column>Content</x-organizers.grid-column>
</x-organizers.grid>
```

**Connection**: A `{tag}.js` file in the component folder is registered with Alpine automatically. See `docs/alpine.md`.

### Livewire Components

Livewire components provide reactive functionality without writing custom JavaScript.

**Creation**: `wp acorn make:feature Search` for a feature. `wp acorn make:livewire` is only for a one-off component.

**Location**: 
- Classes: `app/Features/Search/Livewire/`
- Views: `resources/views/features/search/`

**Usage in Blade**:
```blade
<livewire:search />
```

## Query lanes

- **Entity, default.** `Sleak\Query\PostQuery`, `PostFactory`, and `app/PostTypes` classes that extend `Sleak\Query\PostEntity`. Use these in templates and blocks. `PostFactory::make($id)` turns an ID into an entity. Terms use `TermEntity` and `TermFactory`.
- **Eloquent, escape hatch.** `app/Models` on the `wordpress` connection. Same database and table prefix as WordPress. Use it for relational queries. It does not load ACF fields or permalinks.

## How to add a feature

1. Run `wp acorn make:feature {Name}`.
2. Put Livewire classes in `app/Features/{Name}/Livewire` and Blade views in `resources/views/features/{name}`. Register the Livewire components from `Init.php`.
3. Keep third-party clients in `app/Integrations`. Search talks to Typesense only when `TYPESENSE_ENABLED=true`, and uses `PostQuery` otherwise.
4. Keep shared components and blocks outside the feature.

See `app/Features/Search`.

## ACF Composer

This theme uses the `log1x/acf-composer` package to register ACF fields, options, blocks, and widgets using PHP classes with a functional approach.

### Available Commands

```bash
# Create a field group
wp acorn acf:field ProductFields

# Create an options page
wp acorn acf:options ThemeOptions
wp acorn acf:options Options --full

# Create a partial (reusable field group)
wp acorn acf:partial ListItems

# Create a block
wp acorn acf:block HeroBlock
wp acorn acf:block Hero --localize

# Create a widget
wp acorn acf:widget RecentPosts

# Cache ACF fields and blocks for performance
wp acorn acf:cache [--status]

# Clear ACF cache
wp acorn acf:clear
```

### Location

ACF Composer classes are located in `app/Integrations/AdvancedCustomFields/`.

**⚠️ Never manually create ACF Composer files** - always use the commands above.

## Native Blocks

Native Gutenberg blocks are created with `sleak/gutenberg`.

### Creation Command

```bash
wp acorn make:block hero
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

- `resources/css/app.css` - Main theme styles (Tailwind)
- `resources/js/app.js` - Main frontend JavaScript (Alpine.js)
- `resources/css/editor.css` - Editor styles
- `resources/js/editor.js` - Editor JavaScript
- `resources/css/admin.scss` - Admin styles
- `resources/js/admin.js` - Admin JavaScript

### Build Commands

```bash
# Development build with hot reload
npm run dev

# Production build
npm run build
```

On a Bedrock site the public asset path is `/app/themes/<theme directory>/public/build/`. Vite reads the theme directory name, so renaming the folder updates the path. Set `APP_URL` to the local site. When it is unset, the dev server uses `https://sleak.test`.

The Parity editor source imports `tailwind-merge`. It is a theme dev dependency, so `npm install` provides it for a Packagist install as well as a local checkout.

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

**PHP/Blade**:
```php
__('Text to translate', 'sleak')
_e('Text to translate', 'sleak')
```

**JavaScript**:
```javascript
// Translations are available via wp.i18n
wp.i18n.__('Text to translate', 'sleak')
```

## Theme Development

### Initial Setup

Place the theme in a Bedrock themes directory, `web/app/themes/<name>`. The directory name is the theme slug and the Vite asset path.

1. Run `composer install` from the theme directory
2. Run `npm install`
3. Set `APP_URL` to the local site, for example `https://example.test`
4. Run `npm run dev` or `npm run build`
5. Open `/styleguide` when the WordPress environment is not `production`. `wp_get_environment_type()` must be `local`, `development`, or `staging`. The page lists the components that ship with the theme.

Without ACF Pro you can use the Blade components, templates, native Gutenberg blocks, Livewire, search, and the styleguide. Theme options, the header and footer fields, page settings, menu icons and colors, and the Posts, Video, and Image gallery blocks register when ACF Pro is active.

### Development Workflow

1. **Start development server**:
   ```bash
   npm run dev
   ```
   This compiles assets when file changes are made and starts a Browsersync session.

2. **Build for production**:
   ```bash
   npm run build
   ```
   This compiles and minifies assets for production.

### Testing Code

Use `wp acorn tinker` for testing implementations:

```bash
wp acorn tinker
```

**Example**:
```php
>>> $product = App\PostTypes\Product::first();
>>> $product->title
>>> // Test your code here
```

**⚠️ Never create random test files** - Tinker is the preferred method for interactive testing.

## Best Practices

### 1. Always Use Commands for Scaffolding

**✅ DO**:
```bash
wp acorn make:posttype Product
wp acorn make:feature Search
wp acorn acf:field ProductFields
```

**❌ DON'T**:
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

**Never add `dark:` classes.** Dark mode rebinds color roles in `resources/css/theme/_semantic.css`. The theme has no `dark:` utilities. `dark` on Section and Plain Card is a block attribute.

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
# Features
wp acorn make:feature {Name}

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
- **Blade Views**: `resources/views/`
- **JavaScript**: `resources/js/`
- **Styles**: `resources/css/`
- **Translations**: `resources/lang/`
- **SVG Icons**: `resources/svg/`
- **Built Assets**: `public/build/`

## Documentation

- [Components](docs/components.md) — shared props, component folders, and press
- [Design tokens](docs/design-tokens.md) — semantic color, type, and container roles
- [Component runtime](docs/alpine.md) — Alpine boot and script discovery
- [Entry templates](docs/entries.md) — loop and single view resolution
- [AGENTS.md](AGENTS.md) — AI agent / contributor guide
- [Sage documentation](https://roots.io/sage/docs/)
- [Acorn](https://roots.io/acorn/docs/installation/)
- [Tinker](https://github.com/laravel/tinker)
- [Livewire](https://livewire.laravel.com/docs/3.x/quickstart)
- [Sage Directives](https://github.com/Log1x/sage-directives)
- [ACF Composer documentation](https://github.com/Log1x/acf-composer)
- [Sage HTML Forms](https://github.com/Log1x/sage-html-forms)
- [Pagi](https://github.com/Log1x/pagi)
- [Navi](https://github.com/Log1x/navi)

## License

Sleak is MIT licensed. See [LICENSE](LICENSE).

## Summary

This theme follows a structured, Laravel-inspired architecture within WordPress. Key principles:

1. **Always use `wp acorn`** instead of `php artisan`
2. **Use commands for scaffolding** - never manually create boilerplate
3. **Respect namespace organization** - keep code in appropriate folders
4. **Use service providers** for registration
5. **Test with Tinker** - don't create test files
6. **4 spaces indentation** everywhere
7. **Follow PSR12** for PHP code style

When in doubt, check this README or use the appropriate `wp acorn` command to scaffold what you need.
