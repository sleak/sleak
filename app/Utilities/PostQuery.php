<?php

namespace App\Utilities;

use App\Support\PostCollection;
use App\Abstracts\BasePostModel;
use App\Traits\QueryBuilder;
use WP_Query;
use WP_Post;

class PostQuery
{
    use QueryBuilder;

    /**
     * Create a new query instance
     *
     * @return static
     */
    public static function create(): self
    {
        return new static();
    }

    /**
     * Set post types to query
     *
     * @param array|string $types Post type slug(s)
     * @return $this
     */
    public function types($types): self
    {
        $this->queryArgs['post_type'] = is_array($types) ? $types : [$types];

        return $this;
    }


    /**
     * Execute the query and return a collection of hydrated models
     * Uses lightweight hydration (fields: yes, meta: yes, content: no) for better performance.
     *
     * @return PostCollection
     */
    public function get(): PostCollection
    {
        $defaults = [
            'post_status' => 'publish',
            'posts_per_page' => -1,
        ];

        $args = array_merge($defaults, $this->queryArgs);
        $query = new WP_Query($args);

        $posts = array_map(function (WP_Post $post) {
            return PostFactory::make($post, false, false, false);
        }, $query->get_posts());

        return new PostCollection($posts);
    }

    /**
     * Get the first result
     * Uses full hydration for single post operations.
     *
     * @return BasePostModel|\WP_Post|null
     */
    public function first()
    {
        $this->limit(1);

        $defaults = [
            'post_status' => 'publish',
            'posts_per_page' => 1,
        ];

        $args = array_merge($defaults, $this->queryArgs);
        $query = new WP_Query($args);
        $posts = $query->get_posts();

        if (empty($posts)) {
            return null;
        }

        // Use full hydration for single post
        return PostFactory::make($posts[0], true, true, true);
    }

    /**
     * Get paginated results
     * Uses lightweight hydration (fields: yes, meta: yes, content: no) for better performance.
     *
     * @param int $perPage
     * @param int|null $page
     * @return array
     */
    public function paginate(int $perPage = 10, ?int $page = null): array
    {
        if ($page !== null) {
            $this->page($page);
        }

        $this->limit($perPage);

        $defaults = [
            'post_status' => 'publish',
        ];

        $args = array_merge($defaults, $this->queryArgs);
        $query = new WP_Query($args);

        $posts = array_map(function (WP_Post $post) {
            return PostFactory::make($post, true, true, false); // fields: yes, meta: yes, content: no
        }, $query->get_posts());

        return [
            'data' => $posts,
            'pagination' => [
                'current_page' => $query->get('paged') ?: 1,
                'per_page' => $perPage,
                'total' => $query->found_posts,
                'total_pages' => $query->max_num_pages,
                'has_more' => $query->get('paged') < $query->max_num_pages,
            ],
        ];
    }

    /**
     * Get paginated post IDs only (without hydration)
     * Useful for Livewire components that need to store serializable IDs
     *
     * @param int $perPage
     * @param int|null $page
     * @return array Array with 'ids' and 'pagination' keys
     */
    public function paginateIds(int $perPage = 10, ?int $page = null): array
    {
        if ($page !== null) {
            $this->page($page);
        }

        $this->limit($perPage);

        $defaults = [
            'post_status' => 'publish',
            'fields' => 'ids', // WordPress returns only IDs
        ];

        $args = array_merge($defaults, $this->queryArgs);
        $query = new WP_Query($args);

        return [
            'ids' => $query->get_posts(),
            'pagination' => [
                'current_page' => $query->get('paged') ?: 1,
                'per_page' => $perPage,
                'total' => $query->found_posts,
                'total_pages' => $query->max_num_pages,
                'has_more' => $query->get('paged') < $query->max_num_pages,
            ],
        ];
    }

    /**
     * Get count of matching posts
     *
     * @return int
     */
    public function count(): int
    {
        $defaults = [
            'post_status' => 'publish',
            'posts_per_page' => 1,
            'fields' => 'ids',
        ];

        $args = array_merge($defaults, $this->queryArgs);
        $query = new WP_Query($args);

        return $query->found_posts;
    }
}

