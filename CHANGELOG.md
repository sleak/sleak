# Changelog

## 3.5.2 - 2026-11-30

### Added

- Continuous integration rejects a `composer.lock` that records a local path package.

## 3.5.1 - 2026-11-30

### Changed

- The theme installs as `sleak/sleak`, and its packages come from GitHub instead of local path repositories.
- Continuous integration installs WP-CLI from its phar and runs Dependabot for Composer, npm, and GitHub Actions.

### Added

- A release skill for Cursor and Claude.

## 3.5.0 - 2026-11-30

### Added

- Panels that buttons, links, icons, cards, and media open in a dialog or drawer.
- Dialogs, drawers, and chips. A chip can carry a dot or an icon.
- A theme switcher and segmented controls with a sliding pill.
- One folder per component, with `make:view-component` for a Blade component and its Alpine script.
- Semantic color roles grouped by component, including the tint family, raised fills, and input icons.
- A table-of-contents feature, and document subpages read through the page query.
- `sleak/support`, `sleak/query`, `sleak/gutenberg`, and `sleak/parity`.

### Changed

- Footer menus come from theme options.
- Controls share `variant` and `color`.
- The styleguide is theme chrome with a scrollspy sidebar.
- Public documentation covers the current theme. Upgrade guides are not part of this release.
