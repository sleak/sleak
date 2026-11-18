# Migrating to 3.4

Sleak 3.4 moves the WordPress query layer into `sleak/query`, block registration into `sleak/gutenberg`, and Parity onto `sleak/parity` with the PHP namespace `Sleak\Parity`. This is a hard break. There are no class aliases.

Concrete entities stay in the theme. `App\PostTypes\Post`, `Page`, and `Attachment`, and `App\Taxonomies\Category` and `Tag`, only change their parent class. Sites keep adding methods on those files. Eloquent models in `app/Models` stay in the theme.

## Packages

```bash
composer require sleak/query:^1.0 sleak/gutenberg:^1.0 sleak/parity:^2.0 sleak/support:^1.1
```

Remove `adamalexandersson/parity` and `imagewize/sage-native-block`.

`@parity/components`, `@parity/canvas`, and `window.parity` are unchanged.

## Rename table

| 3.3 | 3.4 |
| --- | --- |
| `App\Abstracts\BasePostModel` | `Sleak\Query\PostEntity` |
| `App\Abstracts\BaseTaxonomyModel` | `Sleak\Query\TermEntity` |
| `App\Abstracts\BaseQueryBuilder` | `Sleak\Query\Builders\PostQueryBuilder` |
| `App\Abstracts\TaxonomyQueryBuilder` | `Sleak\Query\Builders\TermQueryBuilder` |
| `App\Traits\QueryBuilder` | `Sleak\Query\Concerns\BuildsQueryArgs` |
| `App\Abstracts\BasePostType` | `Sleak\Query\Registration\PostType` |
| `App\Abstracts\BaseTaxonomy` | `Sleak\Query\Registration\Taxonomy` |
| `App\Utilities\PostQuery` | `Sleak\Query\PostQuery` |
| `App\Utilities\PostFactory` | `Sleak\Query\PostFactory` |
| `App\Utilities\TaxonomyFactory` | `Sleak\Query\TermFactory` |
| `App\Support\PostCollection` | `Sleak\Query\Collections\PostCollection` |
| `App\Support\TermCollection` | `Sleak\Query\Collections\TermCollection` |
| `#[Model(Event::class)]` | `#[Entity(Event::class)]` |
| `Parity\` | `Sleak\Parity\` |
| `sage-native-block:create` | `make:block` |
| `sleak/blocks/allowed` | `sleak/gutenberg/allowed` |
| `config/blocks.php` | `config/gutenberg.php` |

`wp acorn sleak:legacy` reports leftover 3.3 names.

## Nested discovery

`wp acorn make:posttype Event` writes `app/PostTypes/Events/Event.php` and `app/PostTypes/Events/PostType.php`. `wp acorn make:taxonomy Genre` writes `app/Taxonomies/Genres/Genre.php` and `app/Taxonomies/Genres/Taxonomy.php`. `Post`, `Page`, `Attachment`, `Category`, and `Tag` stay as files directly in those folders.

The registration class carries the link:

```php
namespace App\PostTypes\Events;

#[Entity(Event::class)]
class PostType extends PostTypeRegistration
{
    protected static $post_type_slug = 'event';
}
```

`sleak/query` scans `config/query.php` `paths` at depth 0, reads `#[Entity]`, and builds the slug map from that attribute. Class names are not turned into slugs, so `CaseStudy` does not become `casestudy`. An entity with no map entry throws `Sleak\Query\Exceptions\UnmappedEntityException`.

Built-in types that WordPress already registers are not discovered from a `*Type.php` file. Point them at the theme classes:

```php
'builtins' => [
    'post' => App\PostTypes\Post::class,
    'page' => App\PostTypes\Page::class,
    'attachment' => App\PostTypes\Attachment::class,
    'category' => App\Taxonomies\Category::class,
    'post_tag' => App\Taxonomies\Tag::class,
],
```

`Post::getCategories()` and `Post::getTags()` stay on the theme class and call `terms()`. Other taxonomies use `$entity->terms('genre')`.

Clear a stale map with `wp acorn query:clear`.

## Entry views

Registration no longer calls `EntryResolver` itself. Constructing a post type dispatches `Sleak\Query\Events\PostTypeRegistered`. The theme listener reads `slug()` and `entryViews()` and calls `EntryResolver::register()`. Register that listener in a service provider `register()` method so it is attached before the query package boots the registration classes.

## Fields

Hydration uses `Sleak\Query\Contracts\FieldResolver`. `AcfFieldResolver` is the default when `get_fields` exists. Bind another resolver in the container to replace it.

## Editor

`config/gutenberg.php` holds the block path, filter path, category, allowlist, and editor entry names. `null` for `allowed` leaves WordPress's inserter alone. The allowlist filter is `sleak/gutenberg/allowed`.

`App\Blocks\EditorConfig` still builds the icon and AJAX payload. The theme adds it on `sleak/editor/config`. `build()` returns the array and does not call `apply_filters` itself. Parity injects `window.parity` at priority 20. Gutenberg injects `window.sleak` at priority 30.

Vite:

```js
import parity from './vendor/sleak/parity/vite.js';
import gutenberg from './vendor/sleak/gutenberg/vite.js';
```

`resources/js/editor.js` loads blocks and filters with `import 'virtual:sleak/gutenberg'`.

```bash
wp acorn make:block notice
wp acorn make:block notice --template=innerblocks
wp acorn make:block notice --template=dynamic
```
