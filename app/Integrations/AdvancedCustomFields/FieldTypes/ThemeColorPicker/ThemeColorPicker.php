<?php

namespace App\Integrations\AdvancedCustomFields\FieldTypes\ThemeColorPicker;

// exit if accessed directly

// phpcs:disable
if (! defined('ABSPATH')) {
    exit;
}
// phpcs:enable

class ThemeColorPicker
{
    /**
     * Field type settings.
     *
     * @var array
     */
    public $settings;

    /**
     * Initialize the ThemeColorPicker field type.
     *
     * @return void
     */
    public function __construct()
    {
        $this->settings = array(
            'version'   => '1.0.0',
            'url'       => get_stylesheet_directory_uri(),
            'path'      => get_theme_file_path(),
        );

        add_action('acf/include_field_types', array($this, 'include_field'));
    }

    /**
     * Include field type (for ACF compatibility).
     *
     * @param int|false $version ACF version
     * @return void
     */
    public static function include_field($version = false) // phpcs:ignore
    {
        if (! $version) {
            $version = 4;
        }
    }
}
