<?php

namespace App\Abstracts;

use App\Support\TermCollection;
use App\Traits\QueryBuilder;
use WP_Term_Query;
use WP_Term;

class TaxonomyQueryBuilder
{
    use QueryBuilder;

    /**
     * The model class to instantiate
     *
     * @var string
     */
    protected $modelClass;

    /**
     * Create a new query builder instance
     *
     * @param string $modelClass The model class to instantiate
     */
    public function __construct(string $modelClass)
    {
        $this->modelClass = $modelClass;
    }

    /**
     * Add a where clause to the query
     *
     * @param string $key Term field or meta key
     * @param mixed $value Value to match
     * @param string $compare Comparison operator
     * @return $this
     */
    public function where($key, $value, $compare = '=')
    {
        // Handle standard term fields
        $termFields = ['term_id', 'name', 'slug', 'term_group', 'term_taxonomy_id', 'taxonomy', 'description', 'parent', 'count'];

        if (in_array($key, $termFields)) {
            // Map to WP_Term_Query arguments
            switch ($key) {
                case 'term_id':
                    $this->queryArgs['include'] = is_array($value) ? $value : [$value];
                    break;
                case 'name':
                    $this->queryArgs['name'] = $value;
                    break;
                case 'slug':
                    $this->queryArgs['slug'] = $value;
                    break;
                case 'parent':
                    $this->queryArgs['parent'] = $value;
                    break;
                case 'taxonomy':
                    $this->queryArgs['taxonomy'] = $value;
                    break;
                case 'description':
                    $this->queryArgs['search'] = $value;
                    break;
                case 'count':
                    // Count is not directly queryable, but we can filter results
                    break;
                default:
                    $this->queryArgs[$key] = $value;
                    break;
            }
        } else {
            // Use the trait's whereMeta method for meta fields
            return $this->whereMeta($key, $value, $compare);
        }

        return $this;
    }

    /**
     * Add a whereIn clause to the query
     *
     * @param string $key Term field or meta key
     * @param array $values Array of values
     * @return $this
     */
    public function whereIn($key, array $values)
    {
        // Handle standard term fields
        $termFields = ['term_id', 'name', 'slug', 'term_group', 'term_taxonomy_id', 'taxonomy', 'description', 'parent', 'count'];

        if (in_array($key, $termFields)) {
            switch ($key) {
                case 'term_id':
                    $this->queryArgs['include'] = $values;
                    break;
                case 'slug':
                    $this->queryArgs['slug'] = $values;
                    break;
                case 'parent':
                    $this->queryArgs['parent'] = $values;
                    break;
                default:
                    $this->queryArgs[$key] = $values;
                    break;
            }
        } else {
            // Use the trait's whereMeta method with IN comparison
            return $this->whereMeta($key, $values, 'IN');
        }

        return $this;
    }

    /**
     * Limit the number of results
     * Override trait method to use 'number' instead of 'posts_per_page' for WP_Term_Query
     *
     * @param int $limit Number of terms to return
     * @return $this
     */
    public function limit(int $limit)
    {
        $this->queryArgs['number'] = $limit;

        return $this;
    }


    /**
     * Get all terms matching the query
     *
     * @param array $args Query arguments
     * @return TermCollection Collection of model instances
     */
    public function all(array $args = []): TermCollection
    {
        $query = $this->buildQuery($args);
        $terms = $query->get_terms();

        if (is_wp_error($terms)) {
            $terms = [];
        }

        $hydrated = array_map(function ($term) {
            return $this->hydrate($term);
        }, $terms);

        return new TermCollection($hydrated);
    }

    /**
     * Get the first term matching the query
     *
     * @return BaseTaxonomyModel|null Model instance or null if not found
     */
    public function first(): ?BaseTaxonomyModel
    {
        $query = $this->buildQuery(['number' => 1]);
        $terms = $query->get_terms();

        if (is_wp_error($terms) || empty($terms)) {
            return null;
        }

        return $this->hydrate($terms[0]);
    }

    /**
     * Get paginated results
     *
     * @param int $perPage Terms per page
     * @param int $page Current page number
     * @return array Array with 'data' and 'pagination' keys
     */
    public function paginate($perPage = 10, $page = 1): array
    {
        // Store query args before first buildQuery call (which resets them)
        $savedQueryArgs = $this->queryArgs;
        
        $query = $this->buildQuery([
            'number' => $perPage,
            'offset' => ($page - 1) * $perPage,
        ]);

        $terms = $query->get_terms();
        
        if (is_wp_error($terms)) {
            $terms = [];
        }

        // Restore query args for count query
        $this->queryArgs = $savedQueryArgs;
        
        // Get total count using fields => 'count'
        $countQuery = $this->buildQuery(['fields' => 'count']);
        $total = $countQuery->get_terms();
        $total = is_wp_error($total) ? 0 : (int) $total;
        $totalPages = $perPage > 0 ? (int) ceil($total / $perPage) : 0;

        return [
            'data' => array_map(function ($term) {
                return $this->hydrate($term);
            }, $terms),
            'pagination' => [
                'current_page' => $page,
                'per_page' => $perPage,
                'total' => $total,
                'total_pages' => $totalPages,
                'has_more' => $page < $totalPages,
            ],
        ];
    }

    /**
     * Get the count of terms matching the query
     *
     * @return int
     */
    public function count(): int
    {
        // Store query args before buildQuery call (which resets them)
        $savedQueryArgs = $this->queryArgs;
        
        // Build query with fields => 'count' to get count only
        $query = $this->buildQuery(['fields' => 'count']);
        $result = $query->get_terms();
        
        // Restore query args (though they're already reset, this is for consistency)
        $this->queryArgs = $savedQueryArgs;
        
        return is_wp_error($result) ? 0 : (int) $result;
    }

    /**
     * Build and execute the query
     *
     * @param array $args Additional query arguments
     * @return WP_Term_Query
     */
    protected function buildQuery(array $args = []): WP_Term_Query
    {
        // Get taxonomy from model class
        $modelClass = $this->modelClass;
        $taxonomy = $modelClass::getTaxonomy();

        $defaults = [
            'taxonomy' => $taxonomy,
            'hide_empty' => false,
            'number' => 0, // 0 means get all
        ];

        // Handle meta_query from QueryBuilder trait
        $metaQuery = null;
        if (isset($this->queryArgs['meta_query'])) {
            $metaQuery = $this->queryArgs['meta_query'];
            unset($this->queryArgs['meta_query']);
        }

        // Merge accumulated query args
        $mergedArgs = array_merge($defaults, $this->queryArgs, $args);

        // Convert posts_per_page to number (for WP_Term_Query compatibility)
        if (isset($mergedArgs['posts_per_page']) && !isset($mergedArgs['number'])) {
            $mergedArgs['number'] = $mergedArgs['posts_per_page'];
            unset($mergedArgs['posts_per_page']);
        }

        // Add meta_query back if it exists
        if ($metaQuery) {
            $mergedArgs['meta_query'] = $metaQuery;
        }

        // Reset query args after use
        $this->queryArgs = [];

        return new WP_Term_Query($mergedArgs);
    }

    /**
     * Hydrate a WP_Term object into a model instance
     *
     * @param WP_Term $term WordPress term object
     * @return BaseTaxonomyModel Model instance
     */
    protected function hydrate(WP_Term $term): BaseTaxonomyModel
    {
        $modelClass = $this->modelClass;
        return $modelClass::hydrate($term);
    }

    /**
     * Handle dynamic method calls (for custom query scopes on models)
     *
     * @param string $method
     * @param array $arguments
     * @return mixed
     */
    public function __call($method, $arguments)
    {
        $modelClass = $this->modelClass;
        
        // Check for scope method (scopeParent -> parent)
        $scopeMethod = 'scope' . ucfirst($method);
        if (method_exists($modelClass, $scopeMethod)) {
            $result = call_user_func_array([$modelClass, $scopeMethod], array_merge([$this], $arguments));
            // Scopes should return the query builder for chaining
            if ($result instanceof TaxonomyQueryBuilder) {
                return $result;
            }
            return $this;
        }

        throw new \BadMethodCallException("Method {$method} does not exist on query builder for {$modelClass}.");
    }
}

