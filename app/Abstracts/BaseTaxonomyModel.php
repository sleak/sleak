<?php

namespace App\Abstracts;

use App\Abstracts\TaxonomyQueryBuilder;
use App\Utilities\TaxonomyFactory;
use WP_Term;

abstract class BaseTaxonomyModel
{
    /**
     * Cache for taxonomy slugs by model class
     *
     * @var array<string, string>
     */
    protected static array $taxonomyCache = [];

    /**
     * The model's attributes
     *
     * @var array
     */
    protected $attributes = [];

    /**
     * The original WP_Term object
     *
     * @var WP_Term|null
     */
    protected $originalTerm = null;


    /**
     * Create a new model instance
     *
     * @param array $attributes
     * @param WP_Term|null $originalTerm
     */
    public function __construct(array $attributes = [], ?WP_Term $originalTerm = null)
    {
        $this->attributes = $attributes;
        $this->originalTerm = $originalTerm;
    }

    /**
     * Get the taxonomy slug
     * Automatically reads from the Taxonomy class in the same namespace
     *
     * @return string
     */
    public static function getTaxonomy(): string
    {
        $modelClass = static::class;
        
        // Check cache first
        if (isset(self::$taxonomyCache[$modelClass])) {
            return self::$taxonomyCache[$modelClass];
        }

        // Check TaxonomyFactory map (like PostFactory for post types)
        $factorySlug = TaxonomyFactory::getTaxonomyForModel($modelClass);
        if ($factorySlug !== null) {
            self::$taxonomyCache[$modelClass] = $factorySlug;
            
            return $factorySlug;
        }

        // Get the current model's namespace (e.g., App\Taxonomies\Categories)
        $namespace = substr($modelClass, 0, strrpos($modelClass, '\\'));
        
        // Construct the Taxonomy class name (e.g., App\Taxonomies\Categories\Taxonomy)
        $taxonomyClass = $namespace . '\\Taxonomy';
        
        $taxonomy = null;
        
        // Use reflection to get the taxonomy_slug property
        if (class_exists($taxonomyClass)) {
            try {
                $reflection = new \ReflectionClass($taxonomyClass);
                
                $taxonomy = $reflection->getStaticPropertyValue('taxonomy_slug');
            } catch (\ReflectionException $e) {
                // Fall through to fallback
            }
        }
        
        // Fallback: derive from class name if Taxonomy class doesn't exist
        if (!$taxonomy) {
            $className = substr($modelClass, strrpos($modelClass, '\\') + 1);
            $taxonomy = strtolower($className);
        }
        
        // Cache the result
        self::$taxonomyCache[$modelClass] = $taxonomy;
        
        return $taxonomy;
    }

    /**
     * Create a new query builder instance
     *
     * @return TaxonomyQueryBuilder
     */
    public static function query(): TaxonomyQueryBuilder
    {
        $queryBuilder = new TaxonomyQueryBuilder(static::class);

        return $queryBuilder;
    }

    /**
     * Find a term by ID
     *
     * @param int $id Term ID
     * @return static|null Term model or null if not found
     */
    public static function find($id): ?static
    {
        $taxonomy = static::getTaxonomy();
        $term = get_term($id, $taxonomy);

        if (!$term || is_wp_error($term) || $term->taxonomy !== $taxonomy) {
            return null;
        }

        return static::hydrate($term);
    }

    /**
     * Find a term by ID or throw an exception
     *
     * @param int $id Term ID
     * @return static Term model
     * @throws \Exception
     */
    public static function findOrFail($id): static
    {
        $term = static::find($id);

        if (!$term) {
            throw new \Exception("Term with ID {$id} not found.");
        }

        return $term;
    }

    /**
     * Hydrate a WP_Term object into a model instance
     *
     * @param WP_Term $term WordPress term object
     * @param bool $withFields Whether to include ACF fields (deprecated, kept for compatibility)
     * @param bool $withMeta Whether to include meta fields (deprecated, kept for compatibility)
     * @return static Model instance
     */
    public static function hydrate(WP_Term $term, bool $withFields = true, bool $withMeta = true): static
    {
        $data = [
            'id' => $term->term_id,
            'name' => $term->name,
            'slug' => $term->slug,
            'description' => $term->description,
            'parent' => $term->parent,
            'count' => $term->count,
            'taxonomy' => $term->taxonomy,
            'term_group' => $term->term_group,
            'term_taxonomy_id' => $term->term_taxonomy_id,
        ];

        // Allow child classes to customize hydration
        $transformedData = static::transform($data, $term);

        // Create model instance
        $model = new static($transformedData, $term);

        return $model;
    }

    /**
     * Transform the hydrated data (can be overridden in child classes)
     *
     * @param array $data Hydrated data
     * @param WP_Term $term Original term object
     * @return array Transformed data
     */
    protected static function transform(array $data, WP_Term $term): array
    {
        // Default implementation - just return data as-is
        // Override in child classes if custom transformation is needed
        return $data;
    }

    /**
     * Walk up the taxonomy hierarchy until a non-empty value is found.
     *
     * @param callable $resolver Callable receiving Taxonomy and returning mixed
     * @return mixed
     */
    public function resolveFromHierarchy(callable $resolver)
    {
        $term = $this;

        while ($term) {
            $value = $resolver($term);

            if ($value !== null && $value !== false && $value !== '' && $value !== []) {
                return $value;
            }

            $next = $term->parent();

            if (!$next || $next->id === $term->id) {
                break;
            }

            $term = $next;
        }

        return null;
    }

    /**
     * Get the parent taxonomy term.
     * Returns the current term if it's a parent, or the parent term if it's a sub term.
     *
     * @return static|null
     */
    public function parent(): ?static
    {
        // If current term is a parent, return it
        if ($this->parent === 0) {
            return $this;
        }

        // Otherwise, get the parent term
        $parent = get_term($this->parent, $this->taxonomy);
        
        if (!$parent || is_wp_error($parent)) {
            return null;
        }

        return static::hydrate($parent);
    }

    /**
     * Get an attribute from the model
     *
     * @param string $key
     * @return mixed
     */
    public function getAttribute($key)
    {
        return $this->attributes[$key] ?? null;
    }

    /**
     * Set an attribute on the model
     *
     * @param string $key
     * @param mixed $value
     * @return void
     */
    public function setAttribute($key, $value)
    {
        $this->attributes[$key] = $value;
    }

    /**
     * Get a dynamic attribute
     *
     * @param string $key
     * @return mixed
     */
    public function __get($key)
    {
        return $this->getAttribute($key);
    }

    /**
     * Set a dynamic attribute
     *
     * @param string $key
     * @param mixed $value
     * @return void
     */
    public function __set($key, $value)
    {
        $this->setAttribute($key, $value);
    }

    /**
     * Check if an attribute exists
     *
     * @param string $key
     * @return bool
     */
    public function __isset($key)
    {
        return isset($this->attributes[$key]);
    }

    /**
     * Unset an attribute
     *
     * @param string $key
     * @return void
     */
    public function __unset($key)
    {
        unset($this->attributes[$key]);
    }

    /**
     * Convert the model to an array
     *
     * @return array
     */
    public function toArray(): array
    {
        return $this->attributes;
    }

    /**
     * Refresh the model from the database
     *
     * @return static
     */
    public function refresh(): static
    {
        if (!$this->originalTerm) {
            return $this;
        }

        $refreshed = static::hydrate($this->originalTerm);
        $this->attributes = $refreshed->attributes;

        return $this;
    }

    /**
     * Get the original WP_Term object
     *
     * @return WP_Term|null
     */
    public function getOriginalTerm(): ?WP_Term
    {
        return $this->originalTerm;
    }

    /**
     * Check if this term is a top-level (parent) term.
     *
     * @return bool
     */
    public function isParent(): bool
    {
        return (int) ($this->parent ?? 0) === 0;
    }

    /**
     * Get the permalink for the term
     *
     * @return string
     */
    public function permalink(): string
    {
        return get_term_link($this->id, $this->taxonomy);
    }
}

