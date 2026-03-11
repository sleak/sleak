<?php

namespace App\Utilities;

use WP_Term;
use App\Abstracts\BaseTaxonomyModel;
use App\Taxonomies\Category;
use App\Taxonomies\Tag;

/**
 * Maps WordPress taxonomy slugs to their model classes.
 * Similar to PostFactory for post types - provides a centralized mapping
 * for built-in taxonomies so models don't need to declare $taxonomySlug.
 */
class TaxonomyFactory
{
    /**
     * Map taxonomy slugs to their Model classes.
     * Built-in WordPress taxonomies are registered here.
     *
     * @var array<string, class-string<BaseTaxonomyModel>>
     */
    protected static array $map = [
        'category' => Category::class,
        'post_tag' => Tag::class,
    ];

    /**
     * Get the taxonomy to model class map.
     *
     * @return array<string, class-string<BaseTaxonomyModel>>
     */
    public static function getMap(): array
    {
        return static::$map;
    }

    /**
     * Get the taxonomy slug for a model class (reverse lookup).
     * Returns null if the model is not in the map.
     *
     * @param class-string<BaseTaxonomyModel> $modelClass
     * @return string|null
     */
    public static function getTaxonomyForModel(string $modelClass): ?string
    {
        foreach (static::$map as $taxonomy => $mappedClass) {
            if ($mappedClass === $modelClass) {
                return $taxonomy;
            }
        }

        return null;
    }

    /**
     * Create a Model instance from a WP_Term object or ID.
     *
     * @param WP_Term|int|null $term
     * @return BaseTaxonomyModel|null
     */
    public static function make($term = null): ?BaseTaxonomyModel
    {
        if (!$term instanceof WP_Term) {
            $term = get_term($term);
        }

        if (!$term instanceof WP_Term || is_wp_error($term)) {
            return null;
        }

        $map = static::getMap();
        $modelClass = $map[$term->taxonomy] ?? null;

        if (!$modelClass || !class_exists($modelClass)) {
            return null;
        }

        return $modelClass::hydrate($term);
    }
}
