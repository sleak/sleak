<?php

namespace App\Core;

use Illuminate\Support\Facades\Vite;

class Theme
{
    /**
     * Initialize the theme setup.
     *
     * @return void
     */
    public function __construct()
    {
        if (!function_exists('add_action')) {
            return;
        }

        add_filter('theme_file_path', [$this, 'themeFilePath'], 10, 2);
        add_filter('block_editor_settings_all', [$this, 'blockEditorSettings']);
        add_filter('admin_head', [$this, 'adminHead']);
        add_action('wp_enqueue_scripts', [$this, 'enqueueScripts'], 100);
        add_action('after_setup_theme', [$this, 'afterSetupTheme'], 20);
    }

    /**
     * Use the generated theme.json file.
     *
     * @param string $path
     * @param string $file
     * @return string
     */
    public function themeFilePath($path, $file)
    {
        return $file === 'theme.json'
            ? public_path('build/assets/theme.json')
            : $path;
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

        // Localize component configs for blocks
        $gridConfig = config('components.grid', []);
        $gridColumnConfig = config('components.grid-column', []);
        $headingConfig = config('components.heading', []);
        
        // Output inline script with config data before Vite scripts
        echo '<script>';
        echo 'window.sleakConfig = ' . wp_json_encode([
            'grid' => $gridConfig,
            'gridColumn' => $gridColumnConfig,
            'heading' => $headingConfig,
        ]) . ';';
        echo '</script>';

        echo Vite::withEntryPoints([
            'resources/js/editor.js',
        ])->toHtml();
    }

    /**
     * Register the theme assets.
     *
     * @return void
     */
    public function enqueueScripts()
    {
        wp_enqueue_script('app-js', Vite::asset('resources/js/app.js'), ['wp-i18n'], null, true);
        wp_set_script_translations('app-js', 'sleak', get_stylesheet_directory() . '/resources/lang/');
    }

    /**
     * Register theme support and configuration.
     *
     * @return void
     */
    public function afterSetupTheme()
    {
        /**
         * Theme localization
         * @link https://roots.io/sage/docs/theme-localization/
         */
        load_theme_textdomain('sleak', get_stylesheet_directory() . '/resources/lang');

        /**
         * Disable full-site editing support.
         *
         * @link https://wptavern.com/gutenberg-10-5-embeds-pdfs-adds-verse-block-color-options-and-introduces-new-patterns
         */
        remove_theme_support('block-templates');

        /**
         * Register the navigation menus.
         *
         * @link https://developer.wordpress.org/reference/functions/register_nav_menus/
         */
        register_nav_menus([
            'primary_navigation' => __('Primary Navigation', 'sleak'),
            'mobile_navigation' => __('Mobile Navigation', 'sleak'),
        ]);

        /**
         * Disable the default block patterns.
         *
         * @link https://developer.wordpress.org/block-editor/developers/themes/theme-support/#disabling-the-default-block-patterns
         */
        remove_theme_support('core-block-patterns');

        /**
         * Enable plugins to manage the document title.
         *
         * @link https://developer.wordpress.org/reference/functions/add_theme_support/#title-tag
         */
        add_theme_support('title-tag');

        /**
         * Enable post thumbnail support.
         *
         * @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
         */
        add_theme_support('post-thumbnails');

        /**
         * Enable wide alignment support.
         * @link https://wordpress.org/gutenberg/handbook/designers-developers/developers/themes/theme-support/#wide-alignment
         */
        add_theme_support('align-wide');

        /**
         * Enable responsive embed support.
         *
         * @link https://developer.wordpress.org/block-editor/how-to-guides/themes/theme-support/#responsive-embedded-content
         */
        add_theme_support('responsive-embeds');

        /**
         * Enable HTML5 markup support.
         *
         * @link https://developer.wordpress.org/reference/functions/add_theme_support/#html5
         */
        add_theme_support('html5', [
            'caption',
            'comment-form',
            'comment-list',
            'gallery',
            'search-form',
            'script',
            'style',
        ]);

        /**
         * Enable selective refresh for widgets in customizer.
         *
         * @link https://developer.wordpress.org/reference/functions/add_theme_support/#customize-selective-refresh-widgets
         */
        add_theme_support('customize-selective-refresh-widgets');
    }
}

