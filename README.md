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
themes/sane/   # → Root of your Sane based theme
├── app/                            # → Theme PHP
│   ├── Providers/                  # → Service providers
│   ├── View/                       # → View models
│   └── app.php                     # → Theme setup class
├── config/                         # → Config files
│   ├── acf.php                     # → ACF fields configuration
│   ├── logging.php                 # → Logging configuration
├── composer.json                   # → Autoloading for `app/` files
├── composer.lock                   # → Composer lock file (never edit)
├── public/                         # → Built theme assets (never edit)
├── functions.php                   # → Theme bootloader
├── index.php                       # → Theme template wrapper
├── node_modules/                   # → Node.js packages (never edit)
├── package.json                    # → Node.js dependencies and scripts
├── resources/                      # → Theme assets and templates
│   ├── fonts/                      # → Theme fonts
│   ├── images/                     # → Theme images
│   ├── js/                         # → Theme javascript
│   ├── styles/                     # → Theme stylesheets
│   └── views/                      # → Theme templates
│       ├── components/             # → Component templates
│       ├── layouts/                # → Layout templates
│       ├── templates/              # → Base templates
│       └── partials/               # → Partial templates
├── screenshot.png                  # → Theme screenshot for WP admin
├── phpcs.xml                       # → PHP standards configuration file
├── .stylelintrc                    # → CSS stylint configuration file
├── style.css                       # → Theme meta information
├── vendor/                         # → Composer packages (never edit)
└── vite.config.js                   # → Vite configuration file
```

## Theme development

- Run `npm install` from the theme directory to install dependencies
- Update `vite.config.js` with your local dev URL

### Build commands

- `npm run dev` — Compile assets when file changes are made, start Browsersync session
- `npm run build` — Compile assets for production

## Documentation

- [Sage documentation](https://roots.io/sage/docs/)