# Migrating to 3.2

3.2 keeps the public templates and the header search markup. A few defaults and class locations change.

## Namespaces

| Was | Is |
| --- | --- |
| `App\Core\RouteSeo` | `App\Routing\RouteSeo` |
| `App\Core\Header` | `App\View\Chrome\Header` |
| `App\Core\Breadcrumbs` | `App\View\Chrome\Breadcrumbs` |
| `App\Core\DocumentSidebar` | `App\View\Chrome\DocumentSidebar` |

`App\Core\Theme` and `App\Core\Widgets` stay where they are.

## Search

`App\Livewire\Search` and `App\Livewire\AdvancedSearch` are now `App\Features\Search\Livewire\Search` and `App\Features\Search\Livewire\AdvancedSearch`. The header tag is still `<livewire:search />`. The results route is still `search.sv` (`/sok/{query?}`), registered by `App\Features\Search\Init`.

## Typesense is opt-in

`TYPESENSE_ENABLED` defaults to false. Set it to `true` to keep Typesense. With it off, header search and the results page use `PostQuery`.

## Admin cleanup is opt-in

Dashboard removal and comment disabling are off unless you set:

```
SLEAK_REMOVE_DASHBOARD=true
SLEAK_DISABLE_COMMENTS=true
```

## Styleguide

The `styleguide` route is not registered when `wp_get_environment_type()` is `production`. Header links are unchanged.

## Post types

`wp acorn make:posttype` writes flat files:

- `app/PostTypes/{Name}.php` — façade model
- `app/PostTypes/{Name}Type.php` — registration class

Nested `app/PostTypes/{Plural}/PostType.php` classes are no longer booted. Move a custom type to the flat names if you generated one with an older command.

## Block allowlist

The inserter list lives in `config/blocks.php`. Filter it with `sleak/blocks/allowed`. Set `allowed` to `null` to leave WordPress's list alone.

## Eloquent

`app/Models/*` use the `wordpress` connection in `config/database.php`. It is the same database and table prefix as WordPress. There is no migrations directory.
