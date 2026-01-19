<?php

namespace App\Traits;

trait QueryBuilder
{
    /**
     * The current query arguments
     *
     * @var array
     */
    protected $queryArgs = [];

    /**
     * Add a meta query
     *
     * @param string $key
     * @param mixed $value
     * @param string $compare
     * @return $this
     */
    public function whereMeta(string $key, $value, string $compare = '=')
    {
        if (!isset($this->queryArgs['meta_query'])) {
            $this->queryArgs['meta_query'] = [
                'relation' => 'AND',
            ];
        }

        $metaQuery = [
            'key' => $key,
            'compare' => $compare,
        ];

        if (! in_array(strtoupper($compare), ['EXISTS', 'NOT EXISTS'], true)) {
            $metaQuery['value'] = $value;
        }

        $this->queryArgs['meta_query'][] = $metaQuery;

        return $this;
    }

    /**
     * Add a tax query
     *
     * @param string $taxonomy
     * @param array|string $terms
     * @param string $field
     * @param string $operator
     * @return $this
     */
    public function whereTax(string $taxonomy, $terms, string $field = 'term_id', string $operator = 'IN')
    {
        if (!isset($this->queryArgs['tax_query'])) {
            $this->queryArgs['tax_query'] = [
                'relation' => 'AND',
            ];
        }

        $this->queryArgs['tax_query'][] = [
            'taxonomy' => $taxonomy,
            'field' => $field,
            'terms' => is_array($terms) ? $terms : [$terms],
            'operator' => $operator,
        ];

        return $this;
    }

    /**
     * Order results by a field
     *
     * @param string $orderby Field to order by
     * @param string $order Order direction (ASC or DESC)
     * @return $this
     */
    public function orderBy(string $orderby, string $order = 'DESC')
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
    public function limit(int $limit)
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
    public function offset(int $offset)
    {
        $this->queryArgs['offset'] = $offset;

        return $this;
    }

    /**
     * Set pagination page
     *
     * @param int $page
     * @return $this
     */
    public function page(int $page)
    {
        $this->queryArgs['paged'] = $page;

        return $this;
    }

    /**
     * Filter by post status
     *
     * @param string|array $status
     * @return $this
     */
    public function status($status)
    {
        $this->queryArgs['post_status'] = is_array($status) ? $status : [$status];

        return $this;
    }

    /**
     * Set any WP_Query argument directly
     *
     * @param string $key
     * @param mixed $value
     * @return $this
     */
    public function set(string $key, $value)
    {
        $this->queryArgs[$key] = $value;

        return $this;
    }

    /**
     * Get the current query arguments
     *
     * @return array
     */
    public function getQueryArgs(): array
    {
        return $this->queryArgs;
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
}

