<?php

namespace App\View;

class EntryResolver
{
    /**
     * Variant view names registered by post type classes.
     *
     * @var array<string, array<string, string>>
     */
    protected static array $overrides = [];

    /**
     * Merge a post type's variant map on top of config.
     *
     * @param string|null $postType
     * @param array<string, string> $views
     * @return void
     */
    public static function register(?string $postType, array $views): void
    {
        if ($postType === null || $postType === '' || $views === []) {
            return;
        }

        self::$overrides[$postType] = array_merge(self::$overrides[$postType] ?? [], $views);
    }

    /**
     * Ordered Blade view names for a loop entry.
     *
     * A mapped view comes first, then the type variant, the type default,
     * the shared variant, the global default, and the legacy partials.
     *
     * @param string|null $postType
     * @param string $variant
     * @return list<string>
     */
    public static function views(?string $postType = null, string $variant = 'default'): array
    {
        $postType = self::postType($postType);
        $views = [];

        $mapped = self::mapped($postType, $variant);

        if ($mapped !== null) {
            $views[] = $mapped;
        }

        if ($variant !== 'default' && $postType) {
            $views[] = "entries.{$postType}.{$variant}";
        }

        if ($postType) {
            $views[] = "entries.{$postType}.default";
        }

        if ($variant !== 'default') {
            $views[] = "entries.{$variant}";
        }

        $views[] = 'entries.default';

        if ($postType) {
            $views[] = "partials.post-types.content-{$postType}";
        }

        $views[] = 'partials.post-types.content';

        return array_values(array_unique($views));
    }

    /**
     * Ordered Blade view names for a single entry.
     *
     * @param string|null $postType
     * @param string $variant
     * @return list<string>
     */
    public static function single(?string $postType = null): array
    {
        $postType = self::postType($postType);
        $views = [];

        $mapped = self::mapped($postType, 'single');

        if ($mapped !== null) {
            $views[] = $mapped;
        }

        if ($postType) {
            $views[] = "entries.{$postType}.single";
        }

        $views[] = 'entries.single';

        if ($postType) {
            $views[] = "partials.post-types.content-single-{$postType}";
        }

        $views[] = 'partials.post-types.content-single';

        return array_values(array_unique($views));
    }

    /**
     * Component name for a `component:` map value, without the prefix.
     * 
     * @param string|null $postType
     * @param string $variant
     * @return string|null
     */
    public static function component(?string $postType, string $variant = 'default'): ?string
    {
        $postType = self::postType($postType);
        $value = self::raw($postType, $variant);

        if (! is_string($value) || ! str_starts_with($value, 'component:')) {
            return null;
        }

        $name = substr($value, strlen('component:'));

        return $name !== '' ? $name : null;
    }

    /**
     * Get the post type from the post type argument or the current post type.
     *
     * @param string|null $postType
     * @return string|null
     */
    protected static function postType(?string $postType): ?string
    {
        if ($postType === null && function_exists('get_post_type')) {
            $postType = get_post_type() ?: null;
        }

        return $postType !== '' ? $postType : null;
    }

    /**
     * Get the mapped view name for a post type and variant.
     *
     * @param string|null $postType
     * @param string $variant
     * @return string|null
     */
    protected static function mapped(?string $postType, string $variant): ?string
    {
        $value = self::raw($postType, $variant);

        if (! is_string($value) || $value === '') {
            return null;
        }

        if (str_starts_with($value, 'component:')) {
            return 'entries.component';
        }

        return $value;
    }

    /**
     * Get the raw view name for a post type and variant.
     *
     * @param string|null $postType
     * @param string $variant
     * @return mixed
     */
    protected static function raw(?string $postType, string $variant): mixed
    {
        if ($postType === null) {
            return null;
        }

        if (isset(self::$overrides[$postType][$variant])) {
            return self::$overrides[$postType][$variant];
        }

        if (! function_exists('config')) {
            return null;
        }

        return config("entries.map.{$postType}.{$variant}");
    }
}
