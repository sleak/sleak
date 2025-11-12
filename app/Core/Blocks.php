<?php

namespace App\Core;

use Illuminate\Support\Facades\Vite;

class Blocks
{
    public function __construct()
    {
        if (! function_exists('add_action')) {
            return;
        }

        add_action('block_categories_all', [$this, 'register_block_category']);
        add_action('init', [$this, 'register_blocks']);
        add_filter('allowed_block_types_all', [$this, 'filter_allowed_blocks'], 10, 2);
        add_action('rest_api_init', [$this, 'registerRestRoutes']);
    }

    /**
     * Register custom block category
     */
    public function register_block_category($categories)
    {
        $categories[] = array(
            'slug'  => 'sleak',
            'title' => __('sleak', 'sleak')
        );

        return $categories;
    }

    /**
     * Register block types using block.json metadata from the theme's blocks directory.
     */
    public function register_blocks()
    {
        $blocks_dir = get_template_directory() . '/resources/js/blocks';
        if (!is_dir($blocks_dir)) {
            return;
        }

        $block_folders = scandir($blocks_dir);

        foreach ($block_folders as $folder) {
            if ($folder === '.' || $folder === '..') {
                continue;
            }

            $block_json_path = $blocks_dir . '/' . $folder . '/block.json';

            if (file_exists($block_json_path)) {
                register_block_type($block_json_path);
            }
        }
    }

    /**
     * Register REST API routes for icon functionality
     */
    public function registerRestRoutes()
    {
        register_rest_route('sleak/v1', '/icons', array(
            'methods' => 'GET',
            'callback' => [$this, 'getIcons'],
            'permission_callback' => '__return_true'
        ));

        register_rest_route('sleak/v1', '/icons/(?P<icon_name>[a-zA-Z0-9-]+)', array(
            'methods' => 'GET',
            'callback' => [$this, 'getIconContent'],
            'permission_callback' => '__return_true'
        ));
    }

    /**
     * Get all available icons
     * 
     * @return \WP_REST_Response The response object.
     * @throws \Exception If the manifest file is not found.
     */
    public function getIcons()
    {
        $manifest_path = get_template_directory() . '/public/build/manifest.json';
        $icons = array();

        if (file_exists($manifest_path)) {
            $manifest = json_decode(file_get_contents($manifest_path), true);
            
            foreach ($manifest as $key => $asset) {
                if (strpos($key, 'resources/images/svg/icons/') === 0 && strpos($key, '.svg') !== false) {
                    $icon_name = basename($key, '.svg');
                    
                    try {
                        $svg_content = \Illuminate\Support\Facades\Vite::content($key);
                        
                        $icons[] = array(
                            'name' => $icon_name,
                            'svg' => $svg_content
                        );
                    } catch (\Exception $e) {
                        continue;
                    }
                }
            }
        }

        return rest_ensure_response($icons);
    }

    /**
     * Get specific icon content
     * 
     * @param \WP_REST_Request $request The request object.
     * @return \WP_REST_Response The response object.
     */
    public function getIconContent($request)
    {
        $icon_name = $request->get_param('icon_name');
        $icon_path = 'resources/images/svg/icons/' . $icon_name . '.svg';
        
        try {
            $svg_content = Vite::content($icon_path);
            
            return rest_ensure_response(array(
                'name' => $icon_name,
                'svg' => $svg_content
            ));
        } catch (\Exception $e) {
            return new \WP_Error('icon_not_found', 'Icon not found', array('status' => 404));
        }
    }

    /**
     * Filter allowed blocks
     *
     * @param bool|array $allowed_block_types Array of block type slugs, or boolean to enable/disable all.
     * @param \WP_Block_Editor_Context $block_editor_context The current block editor context.
     * @return array|bool
     */
    public function filter_allowed_blocks($allowed_block_types, $block_editor_context = null)
    {
        // Base allowed blocks
        $allowed = array(
            'core/block',
            'core/image',
            'core/paragraph',
            'core/heading',
            'core/list',
            'core/list-item',
            'core/embed',
            'core/video',
            'core/gallery',
            'core/table',
            'sleak/alert',
            'sleak/button',
            'sleak/buttons',
            'sleak/section',
            'sleak/grid',
            'sleak/grid-column',
            'acf/posts',
            'contact-form-7/contact-form-selector',
        );

        return $allowed;
    }
}
