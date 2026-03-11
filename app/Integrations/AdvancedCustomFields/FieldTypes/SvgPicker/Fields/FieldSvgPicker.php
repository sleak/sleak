<?php

namespace App\Integrations\AdvancedCustomFields\FieldTypes\SvgPicker\Fields;

use App\Services\IconService;

// exit if accessed directly
// phpcs:disable
if (! defined('ABSPATH')) {
    exit;
}
// phpcs:enable

class FieldSvgPicker extends \acf_field
{
    protected array $svgs = [];

    protected array $svgGroups = [];

    /**
     * The icon service instance.
     *
     * @var IconService|null
     */
    protected ?IconService $iconService = null;

    /**
     * ACF field settings.
     *
     * @var array
     */
    protected array $settings = [];

    /**
     * Path suffix for SVG resources.
     *
     * @var string
     */
    protected string $path_suffix = '';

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

        $this->path_suffix = 'resources/svg';

        $this->loadSvgs();

        parent::__construct();
    }

    /**
     * Get the icon service instance.
     *
     * @return IconService|null
     */
    protected function getIconService(): ?IconService
    {
        if ($this->iconService === null && function_exists('app')) {
            try {
                $this->iconService = app(IconService::class);
            } catch (\Throwable $exception) {
                return null;
            }
        }

        return $this->iconService;
    }

    public function loadSvgs()
    {
        $this->svgs = array();
        $this->svgGroups = array();

        $iconService = $this->getIconService();

        if (! $iconService) {
            return;
        }

        // Get icons from IconService (metadata only, no SVG markup to avoid memory issues)
        $icons = $iconService->getAllIcons();
        $groups = $iconService->getIconsByGroup();

        // Transform icons to ACF format (without SVG markup - will be loaded lazily via AJAX)
        foreach ($icons as $icon) {
            $iconData = array(
                'name' => $icon['name'],
                'label' => $icon['label'],
                'set' => $icon['set'],
                // SVG markup will be loaded on-demand via AJAX
            );

            $this->svgs[] = $iconData;
        }

        // Transform groups to ACF format
        $this->svgGroups = array_map(function ($group) {
            return array(
                'id' => $group['id'],
                'label' => $group['label'],
                'prefix' => $group['prefix'] ?? null,
                'icons' => array_map(function ($icon) {
                    return array(
                        'name' => $icon['name'],
                        'label' => $icon['label'],
                        'set' => $icon['set'],
                        // SVG markup will be loaded on-demand via AJAX
                    );
                }, $group['icons']),
            );
        }, $groups);
    }


    private function svgToDataUri(string $markup): string
    {
        $compact = preg_replace('/\s+/', ' ', trim($markup));

        return 'data:image/svg+xml;base64,' . base64_encode($compact);
    }

    public function render_field($field) // phpcs:ignore
    {
        $input_icon = $field['value'] != "" ? $field['value'] : $field['initial_value'];

        $svg = '';

        if ($input_icon) {
            $iconService = $this->getIconService();

            if ($iconService) {
                // Load SVG markup on-demand for the selected icon only
                $icon = $iconService->getIcon($input_icon, true);

                if ($icon && isset($icon['svg'])) {
                    $svg = $icon['svg'];
                }
            }
        }

        ?>
            <div class="acf-icon-picker">
                <div class="acf-icon-picker__img">
                    <?php
                        echo '<div class="acf-icon-picker__svg">';
                            if ($svg) {
                                echo $svg; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                            } else {
                                echo '<span class="acf-icon-picker__svg--span">&plus;</span>';
                            }
                        echo '</div>';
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
            'path' => '',
            'svgs' => $this->svgs,
            'groups' => $this->svgGroups,
            'default_group' => $this->svgGroups[0]['id'] ?? null,
            'all_icons_label' => __('All Icons', 'sleak'),
            'no_icons_msg' => sprintf(esc_html__('To add icons, add your svg files in the /%s folder in your theme.', 'sleak'), $this->path_suffix),
            'ajaxUrl' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('icon_ajax'),
        ));

        wp_register_style('acf-input-icon-picker', "{$url}assets/css/input.css", array('acf-input'), $version);
        wp_enqueue_style('acf-input-icon-picker');
    }
}
