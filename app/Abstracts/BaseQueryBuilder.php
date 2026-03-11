<?php

namespace App\Abstracts;

use App\Support\PostCollection;
use App\Traits\QueryBuilder;
use WP_Query;
use WP_Post;

class BaseQueryBuilder
{
    use QueryBuilder;

    /**
     * The model class to instantiate
     *
     * @var string
     */
    protected $modelClass;

    /**
     * Whether to include ACF fields
     *
     * @var bool
     */
    protected $withFields = true;

    /**
     * Whether to include meta fields
     *
     * @var bool
     */
    protected $withMeta = false;

    /**
     * Whether to process content (apply filters, format dates, etc.)
     *
     * @var bool
     */
    protected $withContent = false;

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
     * @param string $key Meta key or post field
     * @param mixed $value Value to match
     * @param string $compare Comparison operator
     * @return $this
     */
    public function where($key, $value, $compare = '=')
    {
        // Handle standard post fields
        $postFields = ['ID', 'post_author', 'post_date', 'post_date_gmt', 'post_content', 'post_title', 'post_excerpt', 'post_status', 'comment_status', 'ping_status', 'post_password', 'post_name', 'to_ping', 'pinged', 'post_modified', 'post_modified_gmt', 'post_content_filtered', 'post_parent', 'guid', 'menu_order', 'post_type', 'post_mime_type', 'comment_count'];

        if (in_array($key, $postFields)) {
            $this->queryArgs[$key] = $value;
        } else {
            // Use the trait's whereMeta method for meta fields
            return $this->whereMeta($key, $value, $compare);
        }

        return $this;
    }

    /**
     * Add a whereIn clause to the query
     *
     * @param string $key Meta key or post field
     * @param array $values Array of values
     * @return $this
     */
    public function whereIn($key, array $values)
    {
        // Handle standard post fields
        $postFields = ['ID', 'post_author', 'post_date', 'post_date_gmt', 'post_content', 'post_title', 'post_excerpt', 'post_status', 'comment_status', 'ping_status', 'post_password', 'post_name', 'to_ping', 'pinged', 'post_modified', 'post_modified_gmt', 'post_content_filtered', 'post_parent', 'guid', 'menu_order', 'post_type', 'post_mime_type', 'comment_count'];

        if (in_array($key, $postFields)) {
            $this->queryArgs[$key] = $values;
        } else {
            // Use the trait's whereMeta method with IN comparison
            return $this->whereMeta($key, $values, 'IN');
        }

        return $this;
    }

    /**
     * Enable or disable ACF fields
     *
     * @param bool $withFields
     * @return $this
     */
    public function withFields($withFields = true)
    {
        $this->withFields = $withFields;

        return $this;
    }

    /**
     * Enable or disable meta fields
     *
     * @param bool $withMeta
     * @return $this
     */
    public function withMeta($withMeta = true)
    {
        $this->withMeta = $withMeta;

        return $this;
    }

    /**
     * Enable or disable content processing
     *
     * @param bool $withContent
     * @return $this
     */
    public function withContent($withContent = true)
    {
        $this->withContent = $withContent;

        return $this;
    }

    /**
     * Get all posts matching the query
     *
     * @param array $args Query arguments
     * @return PostCollection Collection of model instances
     */
    public function all(array $args = []): PostCollection
    {
        $query = $this->buildQuery($args);
        $posts = $query->get_posts();

        $hydrated = array_map(function ($post) {
            return $this->hydrate($post);
        }, $posts);

        return new PostCollection($hydrated);
    }

    /**
     * Get the first post matching the query
     * Uses full hydration for single post operations.
     *
     * @return BasePostModel|null Model instance or null if not found
     */
    public function first(): ?BasePostModel
    {
        $query = $this->buildQuery(['posts_per_page' => 1]);
        $posts = $query->get_posts();

        if (empty($posts)) {
            return null;
        }

        // Temporarily enable full hydration for single post
        $originalWithContent = $this->withContent;
        $this->withContent = true;
        $result = $this->hydrate($posts[0]);
        $this->withContent = $originalWithContent;

        return $result;
    }

    /**
     * Get paginated results
     *
     * @param int $perPage Posts per page
     * @param int $page Current page number
     * @return array Array with 'data' and 'pagination' keys
     */
    public function paginate($perPage = 10, $page = 1): array
    {
        $query = $this->buildQuery([
            'posts_per_page' => $perPage,
            'paged' => $page,
        ]);

        $posts = $query->get_posts();
        $total = $query->found_posts;
        $totalPages = $query->max_num_pages;

        return [
            'data' => array_map(function ($post) {
                return $this->hydrate($post);
            }, $posts),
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
     * Get paginated post IDs only (without hydration)
     * Useful for Livewire components that need to store serializable IDs
     *
     * @param int $perPage Posts per page
     * @param int $page Current page number
     * @return array Array with 'ids' and 'pagination' keys
     */
    public function paginateIds($perPage = 10, $page = 1): array
    {
        $query = $this->buildQuery([
            'posts_per_page' => $perPage,
            'paged' => $page,
            'fields' => 'ids', // WordPress returns only IDs
        ]);

        $ids = $query->get_posts();
        $total = $query->found_posts;
        $totalPages = $query->max_num_pages;

        return [
            'ids' => $ids,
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
     * Get the count of posts matching the query
     *
     * @return int
     */
    public function count(): int
    {
        $query = $this->buildQuery([
            'posts_per_page' => 1,
            'fields' => 'ids',
        ]);
        return $query->found_posts;
    }


    /**
     * Build and execute the query
     *
     * @param array $args Additional query arguments
     * @return WP_Query
     */
    protected function buildQuery(array $args = []): WP_Query
    {
        // Get post type from model class
        $modelClass = $this->modelClass;
        $postType = $modelClass::getPostType();

        $defaults = [
            'post_type' => $postType,
            'post_status' => 'any',
            'posts_per_page' => -1,
        ];

        // Merge accumulated query args
        $mergedArgs = array_merge($defaults, $this->queryArgs, $args);

        // Reset query args after use
        $this->queryArgs = [];

        return new WP_Query($mergedArgs);
    }

    /**
     * Hydrate a WP_Post object into a model instance
     *
     * @param WP_Post $post WordPress post object
     * @return BasePostModel Model instance
     */
    protected function hydrate(WP_Post $post): BasePostModel
    {
        $modelClass = $this->modelClass;
        return $modelClass::hydrate($post, $this->withFields, $this->withMeta, $this->withContent);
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
        
        // Check for scope method (scopePublished -> scopePublished)
        $scopeMethod = 'scope' . ucfirst($method);
        if (method_exists($modelClass, $scopeMethod)) {
            $result = call_user_func_array([$modelClass, $scopeMethod], array_merge([$this], $arguments));
            // Scopes should return the query builder for chaining
            if ($result instanceof BaseQueryBuilder) {
                return $result;
            }
            return $this;
        }

        throw new \BadMethodCallException("Method {$method} does not exist on query builder for {$modelClass}.");
    }
}

