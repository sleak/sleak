<?php

namespace App\PostTypes\Panels;

use Sleak\Query\Attributes\Entity;
use Sleak\Query\Registration\PostType as PostTypeRegistration;

#[Entity(Panel::class)]
class PostType extends PostTypeRegistration
{
    protected static $post_type_slug = 'panel';
    protected static $menu_icon = 'dashicons-welcome-widgets-menus';
    protected static $public = false;
    protected static $publicly_queryable = false;
    protected static $show_ui = true;
    protected static $show_in_menu = true;
    protected static $show_in_rest = true;
    protected static $has_archive = false;
    protected static $hierarchical = false;
    protected static $supports = [
        'title',
        'editor',
        'revisions',
    ];
    protected static $rewrite = false;
    protected static $menu_position = null;
    protected static $capability_type = 'post';
    protected static $query_var = false;

    public function __construct()
    {
        parent::__construct();

        if (! function_exists('add_action')) {
            return;
        }

        add_action('save_post_panel', [$this, 'flushContent']);
    }

    /**
     * Forget rendered HTML when the panel is saved.
     */
    public function flushContent(int $postId): void
    {
        Panel::flushContentCache($postId);
    }

    /**
     * Get post type labels
     *
     * @return array
     */
    protected function getLabels(): array
    {
        return [
            'name'                  => _x('Panels', 'Post type general name', 'sleak'),
            'singular_name'         => _x('Panel', 'Post type singular name', 'sleak'),
            'menu_name'             => _x('Panels', 'Admin Menu text', 'sleak'),
            'name_admin_bar'        => _x('Panel', 'Add New on Toolbar', 'sleak'),
            'add_new'               => __('Add New', 'sleak'),
            'add_new_item'          => __('Add New Panel', 'sleak'),
            'new_item'              => __('New Panel', 'sleak'),
            'edit_item'             => __('Edit Panel', 'sleak'),
            'view_item'             => __('View Panel', 'sleak'),
            'all_items'             => __('Panels', 'sleak'),
            'search_items'          => __('Search Panels', 'sleak'),
            'parent_item_colon'     => __('Parent Panels:', 'sleak'),
            'not_found'             => __('No panels found.', 'sleak'),
            'not_found_in_trash'    => __('No panels found in Trash.', 'sleak'),
            'archives'              => __('Panel archives', 'sleak'),
            'insert_into_item'      => __('Insert into panel', 'sleak'),
            'uploaded_to_this_item' => __('Uploaded to this panel', 'sleak'),
            'filter_items_list'     => __('Filter panels list', 'sleak'),
            'items_list_navigation' => __('Panels list navigation', 'sleak'),
            'items_list'            => __('Panels list', 'sleak'),
        ];
    }

    /**
     * Get post type description
     *
     * @return string
     */
    protected function getDescription(): string
    {
        return __('Panel content opened from a button, link, icon, card, or media block.', 'sleak');
    }

    /**
     * Get custom columns configuration
     *
     * @return array
     */
    protected function getColumns(): array
    {
        return [
            [
                'slug' => 'presentation',
                'title' => __('Presentation', 'sleak'),
                'priority' => 2,
            ],
            [
                'slug' => 'data_ref',
                'title' => __('Reference', 'sleak'),
                'priority' => 3,
            ],
        ];
    }

    /**
     * Dialog or drawer.
     */
    protected function renderColumnPresentation(int $post_id): void
    {
        $panel = Panel::find($post_id, withFields: true, withMeta: false, withContent: false);

        if (! $panel) {
            return;
        }

        echo esc_html($panel->presentation() === 'drawer' ? __('Drawer', 'sleak') : __('Dialog', 'sleak'));
    }

    /**
     * Stable ref used by triggers and shells.
     */
    protected function renderColumnDataRef(int $post_id): void
    {
        echo esc_html('panel-' . $post_id);
    }
}
