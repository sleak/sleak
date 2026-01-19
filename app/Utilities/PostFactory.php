<?php

namespace App\Utilities;

use WP_Post;
use App\Abstracts\BasePostType;
use App\PostTypes\Post;
use App\PostTypes\Page;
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
     * Build the post type to model class map by discovering all PostType classes.
     *
     * @return array<string, string>
     */
    protected static function buildMap(): array
    {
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
     *
     * @param WP_Post|int|null $post
     * @return BasePostModel|WP_Post|null
     */
    public static function make($post = null)
    {
        $post = get_post($post);

        if (!$post instanceof WP_Post) {
            return null;
        }

        $map = static::getMap();
        $modelClass = $map[$post->post_type] ?? Post::class;

        // If no specific model exists, return the raw WP_Post object
        if (!$modelClass || !class_exists($modelClass)) {
            return $post;
        }

        return $modelClass::hydrate($post);
    }
}

