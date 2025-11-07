<?php

namespace App\Integrations\AdvancedCustomFields\FieldTypes\SvgPicker\Fields;

use Illuminate\Support\Facades\Vite;

// exit if accessed directly
// phpcs:disable
if (! defined('ABSPATH')) {
    exit;
}
// phpcs:enable

class FieldSvgPicker extends \acf_field
{
    public function __construct($settings)
    {

        $this->name = 'icon-picker';

        $this->label = __('Icon Picker', 'sleak');

        $this->category = 'jquery';

        $this->defaults = array(
            'initial_value'    => '',
        );

        $this->l10n = array(
            'error'    => __('Error!', 'sleak'),
        );

        $this->settings = $settings;

        $this->path_suffix = 'public/build/';

        $this->path = $this->settings['path'] . '/' . $this->path_suffix;

        $this->url = $this->settings['url'] . '/' . $this->path_suffix;

        $this->loadSvgs();

        parent::__construct();
    }

    public function loadSvgs()
    {
        $this->svgs = array();

        // Read and parse the manifest.json file
        $manifest_path = get_stylesheet_directory() . '/public/build/manifest.json';
        if (file_exists($manifest_path)) {
            $manifest = json_decode(file_get_contents($manifest_path), true);
            
            if ($manifest) {
                foreach ($manifest as $key => $value) {
                    // Check if the entry is an SVG icon
                    if (strpos($key, 'resources/images/svg/icons/') === 0) {
                        $name = basename($key, '.svg');
                        $icon = array(
                            'name' => $name,
                            'icon' => $value['file'] // Use the hashed filename from manifest
                        );
                        array_push($this->svgs, $icon);
                    }
                }
            }
        }
    }

    public function render_field($field) // phpcs:ignore
    {
        $input_icon = $field['value'] != "" ? $field['value'] : $field['initial_value'];

        $svg = '';

        if ($input_icon) {
            $svg = Vite::asset('resources/images/svg/icons/'. $input_icon .'.svg');
        }

        ?>
            <div class="acf-icon-picker">
                <div class="acf-icon-picker__img">
                    <?php
                    if ($svg) {
                        echo '<div class="acf-icon-picker__svg">';
                           echo '<img src="'. $svg .'" alt=""/>';
                        echo '</div>';
                    } else {
                        echo '<div class="acf-icon-picker__svg">';
                        echo '<span class="acf-icon-picker__svg--span">&plus;</span>';
                        echo '</div>';
                    }
                    ?>
                    <input type="hidden" readonly name="<?php echo esc_attr($field['name']) ?>" value="<?php echo esc_attr($input_icon) ?>"/>
                </div>

                <?php if ($field['required' ] == false) { ?>
                    <span class="acf-icon-picker__remove">
                        <?php _e('Remove', 'sleak'); ?>
                    </span>
                <?php } ?>
            </div>
        <?php
    }

    public function input_admin_enqueue_scripts() // phpcs:ignore
    {

        $url = $this->settings['url'] . '/app/Integrations/AdvancedCustomFields/FieldTypes/SvgPicker/';
        $version = $this->settings['version'];

        wp_register_script('acf-input-icon-picker', "{$url}assets/js/input.js", array('acf-input'), $version);
        wp_enqueue_script('acf-input-icon-picker');

        wp_localize_script('acf-input-icon-picker', 'iv', array(
            'path' => $this->url,
            'svgs' => $this->svgs,
            'no_icons_msg' => sprintf(esc_html__('To add icons, add your svg files in the /%s folder in your theme.', 'sleak'), $this->path_suffix)
        ));

        wp_register_style('acf-input-icon-picker', "{$url}assets/css/input.css", array('acf-input'), $version);
        wp_enqueue_style('acf-input-icon-picker');
    }
}
