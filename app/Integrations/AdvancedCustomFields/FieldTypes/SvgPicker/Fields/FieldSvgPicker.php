<?php

namespace App\Integrations\AdvancedCustomFields\FieldTypes\SvgPicker\Fields;

use BladeUI\Icons\Factory as IconFactory;
use BladeUI\Icons\IconsManifest;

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

    public function loadSvgs()
    {
        $this->svgs = array();
        $groups = array();

        if (! function_exists('app')) {
            return;
        }

        try {
            /** @var IconFactory $factory */
            $factory = app(IconFactory::class);
            /** @var IconsManifest $manifest */
            $manifest = app(IconsManifest::class);
        } catch (\Throwable $exception) {
            return;
        }

        $sets = $factory->all();

        if (empty($sets)) {
            return;
        }

        $icons = $manifest->getManifest($sets);

        foreach ($icons as $set => $paths) {
            $prefix = $sets[$set]['prefix'] ?? null;

            foreach ($paths as $iconsInPath) {
                foreach ($iconsInPath as $icon) {
                    $identifier = $this->formatIconIdentifier($icon, $prefix, $set);

                    [$groupId, $groupLabel] = $this->determineGroup($set, $icon);

                    if (! $groupId) {
                        continue;
                    }

                    $group = $groups[$groupId] ?? array(
                        'id' => $groupId,
                        'label' => $groupLabel,
                        'prefix' => $prefix,
                        'icons' => array(),
                    );

                    $markup = $this->getIconMarkup($factory, $identifier);

                    if (! $markup) {
                        continue;
                    }

                    $iconData = array(
                        'name' => $identifier,
                        'label' => $this->formatIconLabel($identifier),
                        'icon' => $this->svgToDataUri($markup),
                        'svg' => $markup,
                        'set' => $set,
                    );

                    $this->svgs[] = $iconData;
                    $group['icons'][] = $iconData;

                    $groups[$groupId] = $group;
                }
            }
        }

        $this->svgGroups = array_values(array_map(function ($group) {
            $group['icons'] = array_values($group['icons']);

            return $group;
        }, array_values($groups)));
    }

    private function formatIconIdentifier(string $icon, ?string $prefix, string $set): string
    {
        if ($set !== 'default' && $prefix) {
            return sprintf('%s-%s', $prefix, $icon);
        }

        return $icon;
    }

    private function formatSetLabel(string $set): string
    {
        if ($set === 'default' || $set === 'icons') {
            return __('Custom Icons', 'sleak');
        }

        if ($set === 'heroicons') {
            return __('Hero icons', 'sleak');
        }

        $label = str_replace(array('-', '_'), ' ', $set);

        return ucwords($label);
    }

    private function formatIconLabel(string $identifier): string
    {
        $label = $identifier;

        if (strpos($label, '.') !== false) {
            $label = substr($label, strpos($label, '.') + 1);
        }

        $label = preg_replace('/^heroicon-[a-z]-/i', '', $label);
        $label = str_replace(array('.', '-', '_'), ' ', $label);

        return ucwords($label);
    }

    private function determineGroup(string $set, string $icon): array
    {
        if ($set === 'default') {
            if (str_starts_with($icon, 'icons.')) {
                return array('icons', $this->formatSetLabel('icons'));
            }

            return array(null, null);
        }

        return array($set, $this->formatSetLabel($set));
    }

    private function getIconMarkup(IconFactory $factory, string $identifier): ?string
    {
        try {
            return $factory->svg($identifier)->toHtml();
        } catch (\Throwable $exception) {
            return null;
        }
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

        if ($input_icon && function_exists('app')) {
            try {
                $factory = app(IconFactory::class);
                $svg = $this->getIconMarkup($factory, $input_icon);
            } catch (\Throwable $exception) {
                $svg = '';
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
            'no_icons_msg' => sprintf(esc_html__('To add icons, add your svg files in the /%s folder in your theme.', 'sleak'), $this->path_suffix)
        ));

        wp_register_style('acf-input-icon-picker', "{$url}assets/css/input.css", array('acf-input'), $version);
        wp_enqueue_style('acf-input-icon-picker');
    }
}
