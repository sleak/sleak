<?php

namespace App\Core;

use Log1x\Navi\Facades\Navi;

use function Roots\view;

class Widgets
{
    private $config = [
        'before_widget' => '<div class="space-y-default %1$s %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<div class="text-md font-semibold text-primary">',
        'after_title'   => '</div>'
    ];

    public function __construct()
    {
        if (!function_exists('add_action')) {
            return;
        }

        add_action('after_setup_theme', [$this, 'removeThemeSupport'], 20);
        add_action('widgets_init', [$this, 'registerWidgetAreas'], 10);
        add_action('widgets_init', [$this, 'filterWidgets'], 10);
        add_action('widget_nav_menu_args', [$this, 'filterNavWidgetArgs'], 10, 4);
        add_filter('pre_wp_nav_menu', [$this, 'loadCustomNavigation'], 10, 2);
    }

    /**
     * Remove theme support for widget related things
     *
     * @author Adam Alexandersson
     * @copyright Consid AB
     */

     public function removeThemeSupport()
     {
        remove_theme_support('widgets-block-editor');
     }

    /**
     * Register widget areas
     */
    public function registerWidgetAreas()
    {
        register_sidebar([
            'name' => __('Footer - Column 1', 'sleak'),
            'id' => 'footer-area-1'
        ] + $this->config);

        register_sidebar([
            'name' => __('Footer - Column 2', 'sleak'),
            'id' => 'footer-area-2'
        ] + $this->config);

        register_sidebar([
            'name' => __('Footer - Column 3', 'sleak'),
            'id' => 'footer-area-3'
        ] + $this->config);

        register_sidebar([
            'name' => __('Footer - Column 4', 'sleak'),
            'id' => 'footer-area-4'
        ] + $this->config);
    }

    /**
     * Filter away unwanted widgets
     *
     * @author Adam Alexandersson
     * @copyright Consid AB
     */
    public function filterWidgets()
    {
        $allowed = ['WP_Widget_Text', 'WP_Nav_Menu_Widget', 'WP_Widget_Media_Image'];

        global $wp_widget_factory;

        if ($wp_widget_factory instanceof \WP_Widget_Factory &&
            is_array($wp_widget_factory->widgets) &&
            ! empty($wp_widget_factory->widgets)
        ) {
            $wp_widget_factory->widgets = array_intersect_key($wp_widget_factory->widgets, array_flip($allowed));
        }
    }

    /**
     * Use Log1x Navi instead
     */
    public function filterNavWidgetArgs($navMenuArgs, $navMenu, $args, $instance)
    {
        $navMenuArgs['widget_menu'] = true;
        $navMenuArgs['echo'] = true;

        return $navMenuArgs;
    }

    /**
     * Function to load custom blade partial if the menu argument widget_menu is set to true
     */
    public function loadCustomNavigation($shortcircuit, $args)
    {
        if (isset($args->widget_menu) && $args->widget_menu) {
            $menu = $this->menu($args->menu);
            $shortcircuit = view('widgets.menu', ['menu' => $menu])->render();
        }

        return $shortcircuit;
    }

    /**
     * Returns the widget menu.
     *
     * @param  int|string|WP_Term $menu
     *
     * @return array|null
     */
    public function menu($menu = '')
    {
        $menuData = Navi::build($menu);

        if ($menuData->isEmpty()) {
            return null;
        }

        $widgetMenu = $menuData->toArray();

        return $widgetMenu;
    }
}
