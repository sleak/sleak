# Entry templates

Loops and singles pick a Blade view from `App\View\EntryResolver`. Call `entry_views($type, $variant)` or `single_views($type)` and pass the list to `@includeFirst`.

## Loop chain

For a post type and variant, the first view that exists wins:

1. The view from `config/entries.php` `map`, or from the post type's `entryViews()`, for that type and variant.
2. `entries.{type}.{variant}` when the variant is not `default`.
3. `entries.{type}.default`
4. `entries.{variant}` when the variant is not `default`.
5. `entries.default`
6. `partials.post-types.content-{type}` and `partials.post-types.content`, kept for one release so a child theme override still resolves.

`post` + `featured` is mapped to `entries.featured`. `post` + `default` falls through to `entries.default`.

## Single chain

1. The `single` cell from config or `entryViews()`.
2. `entries.{type}.single`
3. `entries.single`
4. `partials.post-types.content-single-{type}` and `partials.post-types.content-single`.

A page resolves `entries.page.single`.

## Mapping a variant

`config/entries.php`:

```php
'map' => [
    'post' => [
        'featured' => 'entries.featured',
    ],
],
```

A value may be a Blade view name, or `component:content.card`. The `component:` form renders `entries.component`, which outputs `<x-dynamic-component>` with `$entity`.

A post type class can override the config for its slug:

```php
public function entryViews(): array
{
    return [
        'featured' => 'entries.featured',
    ];
}
```

`make:posttype` leaves a commented example in the registration class. The registration object records the map when it is constructed.

## Adding a variant

1. Add the label to `variants` in `config/entries.php`. The Posts block select reads that list and translates the label.
2. Add `resources/views/entries/{variant}.blade.php`, or a type-specific `resources/views/entries/{type}/{variant}.blade.php`.
3. Map it in config or `entryViews()` when the convention is not enough.

The Posts block can also feature the first post: that item uses the `featured` variant and the rest use the selected variant.

`App\View\Composers\Post` still supplies `$entity` and `$title` for `entries` and `entries.*`.
