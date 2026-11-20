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

        add_action('admin_init', [$this, 'registerAdminColors'], 20);
        add_action('login_enqueue_scripts', [$this, 'enqueueLoginAssets'], 0);
        add_action('admin_enqueue_scripts', [$this, 'enqueueAdminAssets']);
        add_filter('get_user_option_admin_color', [$this, 'userAdminColor'], 5);
    }

    /**
     * Register the Sleak scheme and remove the built-in ones.
     *
     * The scheme URL is Modern's stylesheet. scheme.css loads after it.
     *
     * @return void
     */
    public function registerAdminColors(): void
    {
        if (! function_exists('wp_admin_css_color')) {
            return;
        }

        $suffix = is_rtl() ? '-rtl' : '';
        $suffix .= (defined('SCRIPT_DEBUG') && SCRIPT_DEBUG) ? '' : '.min';

        wp_admin_css_color(
            'sleak',
            __('Sleak', 'sleak'),
            admin_url("css/colors/modern/colors{$suffix}.css"),
            [
                '#c335ca',
                '#3089ce',
                '#171717',
            ],
            [
                'base' => '#f3f1f1',
                'focus' => '#fff',
                'current' => '#fff',
            ]
        );

        global $_wp_admin_css_colors;

        foreach (array_keys($_wp_admin_css_colors ?? []) as $key) {
            if ($key !== 'sleak') {
                unset($_wp_admin_css_colors[$key]);
            }
        }
    }

    /**
     * Enqueue JavaScript and CSS assets for the login screen.
     *
     * @return void
     */
    public function enqueueLoginAssets(): void
    {
        if (php_sapi_name() === 'cli') {
            return;
        }

        wp_enqueue_style('admin-css', Vite::asset('resources/css/admin.scss'), false, '');
        wp_enqueue_style('sleak-admin-scheme', Vite::asset('resources/css/admin/scheme.css'), false, '');
    }

    /**
     * Enqueue admin assets.
     *
     * @param  string|null  $hook_suffix
     * @return void
     */
    public function enqueueAdminAssets($hook_suffix = null): void
    {
        if (php_sapi_name() === 'cli') {
            return;
        }

        wp_enqueue_style('admin-css', Vite::asset('resources/css/admin.scss'), false, '');
        wp_enqueue_style('sleak-admin-scheme', Vite::asset('resources/css/admin/scheme.css'), ['colors'], '');
        wp_enqueue_script('admin-js', Vite::asset('resources/js/admin.js'), false, '');
    }

    /**
     * Force every user onto the Sleak scheme.
     *
     * @param  string  $color_scheme
     * @return string
     */
    public static function userAdminColor($color_scheme): string
    {
        return 'sleak';
    }
}
