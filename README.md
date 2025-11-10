## About Sleak

WordPress starter theme with Laravel Blade components, templates and a modern development workflow.

## Features

- 🔧 Clean, efficient theme templating with Laravel Blade
- ⚡️ Modern front-end development workflow powered by Vite
- 🎨 A clean starting point for theme styles using [Sass](https://sass-lang.com/)
- 🚀 Harness the power of Laravel with [Acorn integration](https://github.com/roots/acorn)
- 📦 Block editor support built-in

## Requirements

Make sure all dependencies have been installed before moving on:

- [Acorn](https://docs.roots.io/acorn/2.x/installation/) v2
- [WordPress](https://wordpress.org/) >= 5.9
- [PHP](https://secure.php.net/manual/en/install.php) >= 7.4.0 (with [`php-mbstring`](https://secure.php.net/manual/en/book.mbstring.php) enabled)
- [Composer](https://getcomposer.org/download/)
- [Node.js](http://nodejs.org/) >= 16
- [NPM](https://www.npmjs.com/)
- [Alpine](https://alpinejs.dev/)

## Theme structure

```sh
themes/sleak/   # → Root of your Sleak based theme
├── app/                            # → Theme PHP
│   ├── Abstracts/                  # → Abstract base classes
│   │   ├── BasePostType.php        # → Base post type class
│   │   ├── BaseRepository.php     # → Base repository class
│   │   └── BaseTaxonomy.php        # → Base taxonomy class
│   ├── Admin/                       # → Admin functionality
│   ├── Console/                     # → Console commands
│   │   └── Commands/               # → Custom artisan commands
│   ├── Core/                       # → Core theme classes
│   ├── Integrations/                # → Third-party integrations
│   │   └── AdvancedCustomFields/   # → ACF integration
│   │       ├── Init.php            # → Integration initialization
│   │       ├── Acf.php             # → ACF wrapper methods
│   │       ├── Console/            # → ACF console commands
│   │       ├── Fields/             # → ACF field groups
│   │       └── FieldTypes/         # → Custom ACF field types
│   ├── PostTypes/                  # → Custom post types (generated)
│   ├── Taxonomies/                 # → Custom taxonomies (generated)
│   ├── Providers/                  # → Service providers
│   ├── Support/                    # → Support classes
│   ├── Utilities/                  # → Utility classes
│   └── View/                       # → View components and composers
│       ├── Components/             # → Blade components
│       └── Composers/              # → View composers
├── config/                         # → Config files
│   ├── acf.php                     # → ACF fields configuration
│   └── components/                 # → Component configurations
├── routes/                         # → Route definitions
│   ├── api.php                     # → API routes
│   └── web.php                     # → Web routes
├── stubs/                          # → Code generation stubs
│   ├── integration/                # → Integration stubs
│   ├── post-type/                  # → Post type stubs
│   └── taxonomy/                   # → Taxonomy stubs
├── composer.json                   # → Autoloading for `app/` files
├── composer.lock                   # → Composer lock file (never edit)
├── public/                         # → Built theme assets (never edit)
├── functions.php                   # → Theme bootloader
├── index.php                       # → Theme template wrapper
├── node_modules/                   # → Node.js packages (never edit)
├── package.json                    # → Node.js dependencies and scripts
├── resources/                      # → Theme assets and templates
│   ├── css/                        # → Theme stylesheets
│   ├── fonts/                      # → Theme fonts
│   ├── images/                     # → Theme images
│   ├── js/                         # → Theme javascript
│   ├── lang/                       # → Translation files
│   └── views/                      # → Theme templates
│       ├── components/             # → Component templates
│       ├── layouts/                # → Layout templates
│       ├── partials/               # → Partial templates
│       └── templates/              # → Base templates
├── screenshot.png                  # → Theme screenshot for WP admin
├── style.css                       # → Theme meta information
├── vendor/                         # → Composer packages (never edit)
└── vite.config.js                  # → Vite configuration file
```

## Available Commands

### Theme Commands

Generate custom post types, taxonomies, and integrations:

```bash
# Create a new post type with repository class
wp acorn make:posttype ExamplePostType

# Create a new taxonomy
wp acorn make:taxonomy ExampleTaxonomy

# Create a new integration
wp acorn make:integration ExampleIntegration
```

### ACF Composer Commands

Create ACF fields, blocks, widgets, and option pages using [ACF Composer](https://github.com/Log1x/acf-composer):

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

### Sage Native Block Commands

Create native WordPress blocks using [Sage Native Block](https://github.com/imagewize/sage-native-block):

```bash
# Create a native block
wp acorn sage-native-block:create sleak/example
```

## Theme development

- Run `npm install` from the theme directory to install dependencies
- Update `vite.config.js` with your local dev URL

### Build commands

- `npm run dev` — Compile assets when file changes are made, start Browsersync session
- `npm run build` — Compile assets for production

## Documentation

- [Sage documentation](https://roots.io/sage/docs/)
- [Acorn](https://roots.io/acorn/docs/installation/)
- [Sage Directives](https://github.com/Log1x/sage-directives)
- [Sage SVG](https://github.com/Log1x/sage-svg)
- [ACF Composer documentation](https://github.com/Log1x/acf-composer)
- [Sage Native Block](https://github.com/imagewize/sage-native-block)
- [Sage HTML Forms](https://github.com/Log1x/sage-html-forms)
- [Pagi](https://github.com/Log1x/pagi)
- [Navi](https://github.com/Log1x/navi)