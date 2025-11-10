<?php

namespace App\Abstracts;

use App\Integrations\AdvancedCustomFields\Acf;
use App\Support\PostCollection;
use WP_Query;
use WP_Post;

abstract class BaseRepository
{
    /**
     * The current query arguments
     *
     * @var array
     */
    protected $queryArgs = [];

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
    protected $withMeta = true;

    /**
     * Get the post type slug
     *
     * @return string
     */
    abstract protected static function getPostType(): string;

    /**
     * Create a new query builder instance
     *
     * @return static
     */
    public static function query(): static
    {
        return new static();
    }


    /**
     * Find a post by ID
     *
     * @param int $id Post ID
     * @return array|null Post data or null if not found
     */
    public static function find($id): ?array
    {
        $post = get_post($id);
        $postType = static::getPostType();

        if (!$post || $post->post_type !== $postType) {
            return null;
        }

        return static::hydrate($post);
    }

    /**
     * Find a post by ID or throw an exception
     *
     * @param int $id Post ID
     * @return array Post data
     * @throws \Exception
     */
    public static function findOrFail($id): array
    {
        $post = static::find($id);

        if (!$post) {
            throw new \Exception("Post with ID {$id} not found.");
        }

        return $post;
    }

    /**
     * Get the first post matching the query
     *
     * @return array|null Post data or null if not found
     */
    protected function firstInstance(): ?array
    {
        $query = $this->buildQuery(['posts_per_page' => 1]);
        $posts = $query->get_posts();

        if (empty($posts)) {
            return null;
        }

        return static::hydrate($posts[0]);
    }

    /**
     * Get all posts (instance method for query builder)
     *
     * @param array $args Query arguments
     * @return PostCollection Collection of post data
     */
    protected function allInstance(array $args = []): PostCollection
    {
        $query = $this->buildQuery($args);
        $posts = $query->get_posts();

        $hydrated = array_map([static::class, 'hydrate'], $posts);

        return new PostCollection($hydrated);
    }

    /**
     * Handle instance method calls (for query builder chaining)
     *
     * @param string $method
     * @param array $arguments
     * @return mixed
     */
    public function __call($method, $arguments)
    {
        // Handle instance calls to protected methods
        if ($method === 'all') {
            return $this->allInstance(...$arguments);
        }
        if ($method === 'count') {
            return $this->countInstance();
        }
        if ($method === 'first') {
            return $this->firstInstance();
        }
        if ($method === 'paginate') {
            return $this->paginateInstance(...$arguments);
        }

        throw new \BadMethodCallException("Method {$method} does not exist.");
    }

    /**
     * Handle static method calls
     *
     * @param string $method
     * @param array $arguments
     * @return mixed
     */
    public static function __callStatic($method, $arguments)
    {
        $instance = new static();

        // Handle static calls to protected instance methods
        if ($method === 'all') {
            return $instance->allInstance(...$arguments);
        }
        if ($method === 'count') {
            return $instance->countInstance();
        }
        if ($method === 'first') {
            return $instance->firstInstance();
        }
        if ($method === 'paginate') {
            return $instance->paginateInstance(...$arguments);
        }

        throw new \BadMethodCallException("Method {$method} does not exist.");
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
            // Handle meta fields
            if (!isset($this->queryArgs['meta_query'])) {
                $this->queryArgs['meta_query'] = [
                    'relation' => 'AND',
                ];
            }

            $this->queryArgs['meta_query'][] = [
                'key' => $key,
                'value' => $value,
                'compare' => $compare,
            ];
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
            // Handle meta fields
            if (!isset($this->queryArgs['meta_query'])) {
                $this->queryArgs['meta_query'] = [
                    'relation' => 'AND',
                ];
            }

            $this->queryArgs['meta_query'][] = [
                'key' => $key,
                'value' => $values,
                'compare' => 'IN',
            ];
        }

        return $this;
    }

    /**
     * Order results by a field
     *
     * @param string $orderby Field to order by
     * @param string $order Order direction (ASC or DESC)
     * @return $this
     */
    public function orderBy($orderby, $order = 'DESC')
    {
        $this->queryArgs['orderby'] = $orderby;
        $this->queryArgs['order'] = strtoupper($order);

        return $this;
    }

    /**
     * Limit the number of results
     *
     * @param int $limit Number of posts to return
     * @return $this
     */
    public function limit($limit)
    {
        $this->queryArgs['posts_per_page'] = $limit;

        return $this;
    }

    /**
     * Set offset for pagination
     *
     * @param int $offset Number of posts to skip
     * @return $this
     */
    public function offset($offset)
    {
        $this->queryArgs['offset'] = $offset;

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
     * Get paginated results (protected instance method)
     *
     * @param int $perPage Posts per page
     * @param int $page Current page number
     * @return array Array with 'data' and 'pagination' keys
     */
    protected function paginateInstance($perPage = 10, $page = 1)
    {
        $query = $this->buildQuery([
            'posts_per_page' => $perPage,
            'paged' => $page,
        ]);

        $posts = $query->get_posts();
        $total = $query->found_posts;
        $totalPages = $query->max_num_pages;

        return [
            'data' => array_map([static::class, 'hydrate'], $posts),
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
     * Get the count of posts matching the query (protected instance method)
     *
     * @return int
     */
    protected function countInstance(): int
    {
        $query = $this->buildQuery(['posts_per_page' => -1]);
        return $query->found_posts;
    }

    /**
     * Reset the query builder
     *
     * @return $this
     */
    public function reset()
    {
        $this->queryArgs = [];

        return $this;
    }

    /**
     * Build and execute the query
     *
     * @param array $args Additional query arguments
     * @return WP_Query
     */
    protected function buildQuery(array $args = []): WP_Query
    {
        $defaults = [
            'post_type' => static::getPostType(),
            'post_status' => 'publish',
            'posts_per_page' => -1,
        ];

        // Merge accumulated query args
        $mergedArgs = array_merge($defaults, $this->queryArgs, $args);

        // Reset query args after use
        $this->queryArgs = [];

        return new WP_Query($mergedArgs);
    }

    /**
     * Hydrate a WP_Post object with ACF fields and meta
     *
     * @param WP_Post $post WordPress post object
     * @return array Hydrated post data
     */
    protected static function hydrate(WP_Post $post): array
    {
        $instance = new static();
        $data = [
            'id' => $post->ID,
            'title' => $post->post_title,
            'slug' => $post->post_name,
            'content' => $post->post_content,
            'excerpt' => $post->post_excerpt,
            'status' => $post->post_status,
            'type' => $post->post_type,
            'author' => $post->post_author,
            'date' => $post->post_date,
            'date_gmt' => $post->post_date_gmt,
            'modified' => $post->post_modified,
            'modified_gmt' => $post->post_modified_gmt,
            'parent' => $post->post_parent,
            'menu_order' => $post->menu_order,
            'comment_count' => $post->comment_count,
        ];

        // Add featured image if available
        $thumbnailId = get_post_thumbnail_id($post->ID);
        if ($thumbnailId) {
            $data['thumbnail'] = [
                'id' => $thumbnailId,
                'url' => wp_get_attachment_image_url($thumbnailId, 'full'),
                'sizes' => static::getImageSizes($thumbnailId),
            ];
        }

        // Add ACF fields if enabled
        if ($instance->withFields) {
            $fields = Acf::getFields($post->ID);
            if ($fields) {
                $data['fields'] = $fields;
            }
        }

        // Add meta fields if enabled
        if ($instance->withMeta) {
            $meta = get_post_meta($post->ID);
            $data['meta'] = array_map(function ($metaArray) {
                return count($metaArray) === 1 ? $metaArray[0] : $metaArray;
            }, $meta);
        }

        // Allow child classes to customize hydration
        return static::transform($data, $post);
    }

    /**
     * Transform the hydrated data (can be overridden in child classes)
     *
     * @param array $data Hydrated data
     * @param WP_Post $post Original post object
     * @return array Transformed data
     */
    protected static function transform(array $data, WP_Post $post): array
    {
        return $data;
    }

    /**
     * Get image sizes for an attachment
     *
     * @param int $attachmentId Attachment ID
     * @return array Array of image sizes
     */
    protected static function getImageSizes($attachmentId): array
    {
        $sizes = [];
        $imageSizes = get_intermediate_image_sizes();

        foreach ($imageSizes as $size) {
            $image = wp_get_attachment_image_src($attachmentId, $size);
            if ($image) {
                $sizes[$size] = [
                    'url' => $image[0],
                    'width' => $image[1],
                    'height' => $image[2],
                ];
            }
        }

        return $sizes;
    }
}

