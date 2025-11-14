<?php

namespace App\Core;

use App\Services\IconService;
use Illuminate\Support\Facades\Vite;

class Blocks
{
    /**
     * The icon service instance.
     *
     * @var IconService
     */
    protected IconService $iconService;

    /**
     * Create a new Blocks instance.
     *
     * @param IconService $iconService
     */
    public function __construct(IconService $iconService)
    {
        $this->iconService = $iconService;

        if (! function_exists('add_action')) {
            return;
        }

        add_action('init', [$this, 'registerBlocks']);
        add_filter('block_editor_settings_all', [$this, 'blockEditorSettings']);
        add_filter('admin_head', [$this, 'adminHead']);
        add_action('admin_enqueue_scripts', [$this, 'enqueueScripts'], 100);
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
     * Inject styles into the block editor.
     *
     * @param array $settings
     * @return array
     */
    public function blockEditorSettings($settings)
    {
        $style = Vite::asset('resources/css/editor.css');

        $settings['styles'][] = [
            'css' => "@import url('{$style}')",
        ];

        return $settings;
    }

    /**
     * Inject scripts into the block editor.
     *
     * @return void
     */
    public function adminHead()
    {
        if (! get_current_screen()?->is_block_editor()) {
            return;
        }

        $dependencies = json_decode(Vite::content('editor.deps.json'));

        foreach ($dependencies as $dependency) {
            if (! wp_script_is($dependency)) {
                wp_enqueue_script($dependency);
            }
        }

        // Output icon sprite container for Gutenberg editor
        echo '<svg hidden class="hidden" id="blade-icons-sprite"></svg>';
    }

    /**
     * Enqueue scripts for the block editor.
     *
     * @return void
     */
    public function enqueueScripts()
    {
        wp_enqueue_script('editor-js', Vite::asset('resources/js/editor.js'), ['wp-i18n'], null, true);
        wp_set_script_translations('editor-js', 'sleak', get_stylesheet_directory() . '/resources/lang/');

        $icons = $this->iconService->getAllIcons();

        wp_localize_script('editor-js', 'componentConfig', [
            'grid' => config('components.grid', []),
            'gridColumn' => config('components.grid-column', []),
            'heading' => config('components.heading', []),
            'section' => config('components.section', []),
            'alert' => config('components.alert', []),
            'button' => config('components.button', []),
            'buttons' => config('components.buttons', []),
            'icon' => config('components.icon', []),
            'common' => config('components.common', []),
            'icons' => $icons,
        ]);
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
            'core/quote',
            'core/list',
            'core/list-item',
            'core/embed',
            'core/video',
            'core/gallery',
            'core/table',
            'sleak/alert',
            'sleak/button',
            'sleak/buttons',
            'sleak/icon',
            'sleak/section',
            'sleak/grid',
            'sleak/grid-column',
            'acf/posts',
            'contact-form-7/contact-form-selector',
        );

        return $allowed;
    }
}
