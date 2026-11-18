<?php

namespace App\Admin;

use Sleak\Support\Color;
use Illuminate\Support\Facades\Vite;

class Assets
{
    public function __construct()
    {
        if (! function_exists('add_action')) {
            return;
        }

        /**
         * Register custom admin colors
         */
        add_action('init', [$this, 'registerAdminColors']);

        /**
         * Enqueue custom login assets
         */
        add_action('login_enqueue_scripts', [$this, 'enqueueLoginAssets'], 0);
        add_action('login_enqueue_scripts', [$this, 'enqueueColorVariables']);

        /**
         * Enqueue admin assets with CSS variables
         */
        add_action('admin_enqueue_scripts', [$this, 'enqueueAdminAssets']);
        add_action('admin_enqueue_scripts', [$this, 'enqueueColorVariables']);

        // Set the color profile to only use the custom one
        //add_action('user_edit_form_tag', [$this, 'removeSchemePicker']);
        add_filter('get_user_option_admin_color', [$this, 'userAdminColor'], 5);
    }

    /**
     * Register custom admin colors
     * 
     * @return void
     */
    public static function registerAdminColors():void
    {
        // Skip asset loading in CLI context
        if (php_sapi_name() === 'cli') {
            return;
        }
        
        wp_admin_css_color(
            'sleak',
            __('sleak'),
            Vite::asset('resources/css/_admin/color-profiles/sleak/sleak.scss'),
            [
                '#c335ca',
                '#3089ce',
                '#171717',
            ]
        );
    }

    /**
     * Enqueue JavaScript and CSS assets for admin login screen.
     *
     * @return void
     */
    public function enqueueLoginAssets():void
    {
        // Skip asset loading in CLI context
        if (php_sapi_name() === 'cli') {
            return;
        }

        $style = Vite::asset('resources/css/admin.scss');
        wp_enqueue_style('admin-css', $style, false, '');
    }

    /**
     * Enqueue admin assets.
     * 
     * @param string|null $hook_suffix
     * @return void
     */
    public function enqueueAdminAssets($hook_suffix = null): void
    {
        // Skip asset loading in CLI context
        if (php_sapi_name() === 'cli') {
            return;
        }

        wp_enqueue_style('admin-css', Vite::asset('resources/css/admin.scss'), false, '');
        wp_enqueue_script('admin-js', Vite::asset('resources/js/admin.js'), false, '');
    }

        /**
     * Remove color scheme picker
     *
     * @return void
     */
    public static function removeSchemePicker():void
    {
        remove_action('admin_color_scheme_picker', 'admin_color_scheme_picker');
    }
    
    /**
     * Change the admin colors to the new custom one
     * 
     * @param string $color_scheme
     * @return string
     */
    public static function userAdminColor($color_scheme):string
    {
        $color_scheme = 'sleak';

        return $color_scheme;
    }

    /**
     * Enqueue admin assets with CSS variables for admin area and login pages.
     *
     * @return void
     */
    public function enqueueColorVariables():void
    {
        // Skip asset loading in CLI context
        if (php_sapi_name() === 'cli') {
            return;
        }

        // Get colors from settings
        $primary_color = '#c335ca';
        $secondary_color = '#3089ce';
        $tertiary_color = '#171717';

        $colors = [
            'primary' => $primary_color,
            'secondary' => $secondary_color,
            'tertiary' => $tertiary_color,
        ];

        $css_vars = [];

        foreach ($colors as $name => $hex) {
            $css_vars[] = sprintf('--wp-admin-color-%s: %s', $name, esc_attr($hex));
            $css_vars[] = sprintf('--wp-admin-color-%s-rgb: %s', $name, esc_attr(Color::hexToRgbString($hex)));
        }

        // Precompute darker primary variants so --rgb vars are literal "R, G, B"
        // values that work with rgba(var(--x), alpha) (CSS color functions cannot).
        $primary_darker_10 = Color::mixWithBlack($primary_color, 0.1);
        $primary_darker_20 = Color::mixWithBlack($primary_color, 0.2);

        $css_vars[] = sprintf('--wp-admin-color-primary-darker-10: %s', esc_attr($primary_darker_10));
        $css_vars[] = sprintf('--wp-admin-color-primary-darker-10-rgb: %s', esc_attr(Color::hexToRgbString($primary_darker_10)));
        $css_vars[] = sprintf('--wp-admin-color-primary-darker-20: %s', esc_attr($primary_darker_20));
        $css_vars[] = sprintf('--wp-admin-color-primary-darker-20-rgb: %s', esc_attr(Color::hexToRgbString($primary_darker_20)));

        $css_output = ':root {' . implode(';', array_map('esc_html', $css_vars)) . '}';

        // Determine if we're on login page or admin page
        if (is_admin()) {
            wp_add_inline_style('wp-admin', $css_output);
        } else {
            wp_add_inline_style('admin-css', $css_output);
        }
    }
}
