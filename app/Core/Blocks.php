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

        add_action('init', [$this, 'registerBlocks']);
        add_action('block_categories_all', [$this, 'registerBlockCategory']);
        add_filter('allowed_block_types_all', [$this, 'filterAllowedBlocks'], 10, 2);
    }

    /**
     * Register block types using block.json metadata from the theme's blocks directory.
     */
    public function registerBlocks()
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
     * Register custom block category
     */
    public function registerBlockCategory($categories)
    {
        $categories[] = array(
            'slug'  => 'sleak',
            'title' => __('sleak', 'sleak')
        );

        return $categories;
    }

    /**
     * Filter allowed blocks
     *
     * @param bool|array $allowed_block_types Array of block type slugs, or boolean to enable/disable all.
     * @param \WP_Block_Editor_Context $block_editor_context The current block editor context.
     * @return array|bool
     */
    public function filterAllowedBlocks($allowed_block_types, $block_editor_context = null)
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
