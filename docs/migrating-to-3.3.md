# Migrating to 3.3

3.3 moves shared theme utilities into `sleak/support`, boots Alpine from a registry, and resolves loop and single templates through `entry_views()` / `single_views()`.

## Utilities

Replace these imports:

| 3.2 | 3.3 |
|-----|-----|
| `App\Utilities\AttributeFactory` | `Sleak\Support\AttributeFactory` |
| `App\Utilities\ClassFactory` | `Sleak\Support\ClassFactory` |
| `App\Utilities\InlineStyleFactory` | `Sleak\Support\InlineStyleFactory` |
| `App\Utilities\Slug` | `Sleak\Support\Slug` |
| `App\Utilities\General` | `Sleak\Support\General` |
| `App\Utilities\Color` | `Sleak\Support\Color` |

`hexToRgb()` now returns `['r' => int, 'g' => int, 'b' => int]`. The comma-separated CSS channel string is `hexToRgbString()`.

`wp acorn sleak:legacy` reports any remaining `App\Utilities` references for those classes.

Require the package:

```bash
composer require sleak/support:^1.0
```

This theme's `composer.json` also has a path repository for local development, pinned to `1.0.0`, pointing at `Packages/support` next to the Valet directory. Publishing `sleak/support` to Packagist is a separate step. Until that publish, `composer install` in CI needs the same checkout path, or the path repository removed once Packagist has the tag.

`PostQuery`, `PostFactory`, and `TaxonomyFactory` stayed in `app/Utilities` until they moved to `sleak/query`. `MenuItemEntityEnrichment` lives in `App\View\Navigation`. `Color` is `Sleak\Support\Color`. `ClassFactory::get()` still calls WordPress `esc_attr()`.

Parity keeps its own factories. The differences are written up in the support package's `docs/parity-overlap.md`. Converging them waits until the remaining Acorn components use `compose()`.

## Entry templates

`resources/views/partials/post-types/*` moved:

| 3.2 | 3.3 |
|-----|-----|
| `partials/post-types/content.blade.php` | `entries/default.blade.php` |
| `partials/post-types/content-single.blade.php` | `entries/single.blade.php` |
| `partials/post-types/content-single-page.blade.php` | `entries/page/single.blade.php` |

Archives, the home page, and search results use `entry_views()`. Singles, pages, and the document template use `single_views()`. The resolver still lists the old `partials.post-types.content*` names after the new ones, so a child theme file at the old path keeps working for one release.

See [entries.md](entries.md).

## Alpine

`resources/js/app.js` no longer registers Alpine data by hand. Components export a descriptor and `resources/js/components/index.js` registers them. Inits re-run after Livewire navigation. See [alpine.md](alpine.md).
