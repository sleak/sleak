<?php

namespace App\Integrations\AdvancedCustomFields\FieldTypes\SvgPicker;

// exit if accessed directly

// phpcs:disable
if (! defined('ABSPATH')) {
    exit;
}
// phpcs:enable

class SvgPicker
{
    public $settings;

    public function __construct()
    {
        $this->settings = array(
            'version'   => '1.0.0',
            'url'       => get_stylesheet_directory_uri(),
            'path'      => get_theme_file_path(),
        );

        add_action('acf/include_field_types', array($this, 'include_field'));
    }

    public static function include_field($version = false) // phpcs:ignore
    {
        if (! $version) {
            $version = 4;
        }
    }
}
