<?php

namespace App\Utilities;

use WP_Post;
use App\Abstracts\BasePostType;
use App\PostTypes\Post;
use App\PostTypes\Page;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\Finder\Finder;

class PostFactory
{
    /**
     * Map post type slugs to their Model classes.
     * Auto-discovered from PostType classes.
     *
     * @var array<string, string>|null
     */
    protected static $map = null;

    /**
     * Cache duration in seconds.
     *
     * @var int
     */
    protected static $cacheDuration = 86400; // 24 hours

    /**
     * Cache key for the post factory map.
     *
     * @var string
     */
    protected static $cacheKey = 'sleak_post_factory_map';

    /**
     * Build the post type to model class map by discovering all PostType classes.
     *
     * @return array<string, string>
     */
    protected static function buildMap(): array
    {
        try {
            $cached = Cache::get(static::$cacheKey);

            if ($cached !== null && is_array($cached)) {
                return $cached;
            }
        } catch (\Throwable $e) {}

        $map = [];
        $namespace = app()->getNamespace();
        $postTypesPath = app_path('PostTypes');

        if (!is_dir($postTypesPath)) {
            return $map;
        }

        $finder = new Finder();
        $finder->directories()->in($postTypesPath)->depth(0);

        foreach ($finder as $postTypeDir) {
            $postTypeName = $postTypeDir->getFilename();
            $postTypeFile = $postTypeDir->getPathname() . DIRECTORY_SEPARATOR . 'PostType.php';

            if (!file_exists($postTypeFile)) {
                continue;
            }

            $className = $namespace . 'PostTypes\\' . $postTypeName . '\\PostType';

            if (!class_exists($className)) {
                continue;
            }

            $reflection = new \ReflectionClass($className);

            if (!$reflection->isSubclassOf(BasePostType::class) || $reflection->isAbstract()) {
                continue;
            }

            // Get the post type slug
            $postTypeSlug = $reflection->getStaticPropertyValue('post_type_slug');

            // Get the Model attribute
            $attributes = $reflection->getAttributes(\App\Attributes\Model::class);

            if (empty($attributes) || !$postTypeSlug) {
                continue;
            }

            $modelAttribute = $attributes[0]->newInstance();
            $modelClass = $modelAttribute->modelClass;

            if ($modelClass && class_exists($modelClass)) {
                $map[$postTypeSlug] = $modelClass;
            }
        }

        $map['page'] = Page::class;

        try {
            Cache::put(static::$cacheKey, $map, now()->addSeconds(static::$cacheDuration));
        } catch (\Throwable $e) {}

        return $map;
    }

    /**
     * Get the post type to model class map.
     *
     * @return array<string, string>
     */
    protected static function getMap(): array
    {
        if (static::$map === null) {
            static::$map = static::buildMap();
        }

        return static::$map;
    }

    /**
     * Create a Model instance from a WP_Post object or ID.
     * Falls back to raw WP_Post if no model is mapped.
     * Uses lightweight hydration by default (no content processing) for better performance.
     * Only calls get_post() when an ID is passed; reuses WP_Post when already provided (e.g. from WP_Query).
     *
     * @param WP_Post|int|null $post
     * @param bool $withFields Whether to include ACF fields
     * @param bool $withMeta Whether to include meta fields
     * @param bool $withContent Whether to process content (default: false for performance)
     * @return BasePostModel|WP_Post|null
     */
    public static function make($post = null, bool $withFields = true, bool $withMeta = true, bool $withContent = false)
    {
        if (!$post instanceof WP_Post) {
            $post = get_post($post);
        }

        if (!$post instanceof WP_Post) {
            return null;
        }

        $map = static::getMap();
        $modelClass = $map[$post->post_type] ?? Post::class;

        // If no specific model exists, return the raw WP_Post object
        if (!$modelClass || !class_exists($modelClass)) {
            return $post;
        }

        return $modelClass::hydrate($post, $withFields, $withMeta, $withContent);
    }

    /**
     * Clear the cached post factory map.
     * Call this when post types are added, removed, or modified.
     *
     * @return void
     */
    public static function clearCache(): void
    {
        try {
            Cache::forget(static::$cacheKey);
        } catch (\Throwable $e) {}

        static::$map = null;
    }
}

