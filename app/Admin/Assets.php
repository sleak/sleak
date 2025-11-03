<?php

namespace App\Admin;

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

        /**
         * Enqueue admin assets with CSS variables
         */
        add_action('admin_enqueue_scripts', [$this, 'enqueueAdminAssets']);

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
                '#3893bd',
                '#1eb85b',
                '#e64949',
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
}
