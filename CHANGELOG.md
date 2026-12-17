# Changelog

## 3.7.0 - 2026-12-17

### Changed

- The theme installs Parity 1.4.0 and Query 1.2.0, and requires at least those versions.
- Icon, Chip, Link, Media and ImageCard derive their computed props in the schema, so the block editor gets the same values as the frontend. ImageCard's no-ratio min height now applies in the editor too.
- Grid and Separator read their conditions straight from the schema, and Chip sets its hidden parts through the builder.
- The accordion's collapse uses the theme's standard duration and smooth easing.
- The Parity manifest no longer carries a timestamp, so it only changes when a component changes.

### Added

- `AGENTS.md` and the release skill cover how to run the packages from `~/Packages` without committing a linked `composer.lock`.

## 3.6.2 - 2026-12-02

### Added

- A tag with no `v` prefix opens the GitHub release from that version's changelog section. The release waits for the same checks as CI.

### Changed

- The release skill lives in `.agents/skills`. Claude Code reads it through `.claude/skills`.

## 3.6.1 - 2026-12-02

### Added

- The theme ships its own MIT license, and credits Roots Sage and Acorn as MIT, copyright Roots Software LLC.

### Changed

- The card's default slot uses the same compact spacing as its inner wrapper.

## 3.6.0 - 2026-12-02

### Changed

- The theme installs Support 1.1.0, Query 1.1.0, Gutenberg 1.1.0, and Parity 1.3.0. Those packages require PHP 8.4 and Laravel 13.
- Frontend dependencies move to the current Vite, Tailwind, Alpine, Sass, and lightgallery releases. `fast-uri`, `picomatch`, and `terser` are pinned past the published advisories.

## 3.5.3 - 2026-12-02

### Changed

- Continuous integration builds the frontend, and the theme installs `tailwind-merge` so a Packagist checkout can compile the Parity editor.
- Vite publishes assets at `/app/themes/<directory>/public/build/`.
- The tabs track uses the subtle surface.

### Added

- The setup guide covers ACF Pro, `/styleguide`, and the current package constraints.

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
