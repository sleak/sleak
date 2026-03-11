<?php

namespace App\Abstracts;

abstract class BaseTaxonomy
{
    protected static $taxonomy_slug = '';
    protected static $object_type = ['post'];
    protected static $public = true;
    protected static $show_ui = true;
    protected static $show_in_rest = true;
    protected static $hierarchical = false;
    protected static $rewrite = true;
    protected static $query_var = true;

    /**
     * Constructor
     *
     * @return void
     */
    public function __construct()
    {
        add_action('init', [$this, 'registerTaxonomy']);
        add_filter('manage_edit-' . static::$taxonomy_slug . '_columns', [$this, 'customColumns']);
        add_action('manage_' . static::$taxonomy_slug . '_custom_column', [$this, 'customColumnContent'], 10, 3);
    }

    /**
     * Register the taxonomy
     *
     * @return void
     */
    public function registerTaxonomy()
    {
        $args = [
            'labels'                => $this->getLabels(),
            'description'          => $this->getDescription(),
            'public'               => static::$public,
            'show_ui'              => static::$show_ui,
            'show_in_rest'         => static::$show_in_rest,
            'hierarchical'        => static::$hierarchical,
            'rewrite'              => static::$rewrite,
            'query_var'            => static::$query_var,
            'show_admin_column'    => true,
            'show_in_quick_edit'   => true,
        ];

        $restBase = $this->getRestBase();
        if ($restBase !== null) {
            $args['rest_base'] = $restBase;
        }

        register_taxonomy(static::$taxonomy_slug, static::$object_type, $args);
    }

    /**
     * Add custom columns for taxonomy
     *
     * @param array $columns Existing columns
     * @return array Modified columns
     */
    public function customColumns($columns)
    {
        $columns_to_add = $this->getColumns();

        foreach ($columns_to_add as $col) {
            $this->arraySpliceAssoc($columns, $col['priority'], 0, [$col['slug'] => $col['title']]);
        }

        return $columns;
    }

    /**
     * Display custom column content for taxonomy
     *
     * @param string $content Column content
     * @param string $column Column name
     * @param int $term_id Term ID
     * @return void
     */
    public function customColumnContent($content, $column, $term_id)
    {
        // Convert snake_case to camelCase for method name
        $method_suffix = str_replace('_', '', ucwords($column, '_'));
        $method = 'renderColumn' . $method_suffix;
        
        if (method_exists($this, $method)) {
            $this->$method($term_id);
        }
    }

    /**
     * Helper function to insert array elements at specific position
     *
     * @param array $input Input array
     * @param int|string $offset Position to insert at
     * @param int $length Number of elements to remove
     * @param array $replacement Elements to insert
     * @return void
     */
    protected function arraySpliceAssoc(&$input, $offset, $length, $replacement = [])
    {
        $replacement = (array) $replacement;
        $key_indices = array_flip(array_keys($input));

        if (isset($input[$offset]) && is_string($offset)) {
            $offset = $key_indices[$offset];
        }

        if (isset($input[$length]) && is_string($length)) {
            $length = $key_indices[$length] - $offset;
        }

        $input = array_slice($input, 0, $offset, true) + $replacement + array_slice($input, $offset + $length, null, true);
    }

    /**
     * Get taxonomy labels
     *
     * @return array
     */
    abstract protected function getLabels();

    /**
     * Get taxonomy description
     *
     * @return string
     */
    abstract protected function getDescription();

    /**
     * Get REST API base slug. Override to avoid conflicts with built-in taxonomies
     * (e.g. 'category' uses 'categories', 'post_tag' uses 'tags').
     *
     * @return string|null Custom rest_base or null to use taxonomy slug
     */
    protected function getRestBase(): ?string
    {
        return null;
    }

    /**
     * Get custom columns configuration
     *
     * @return array Array of column definitions with 'slug', 'title', and 'priority'
     */
    abstract protected function getColumns();
}

