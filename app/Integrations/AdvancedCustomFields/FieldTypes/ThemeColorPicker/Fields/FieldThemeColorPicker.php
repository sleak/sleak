<?php

namespace App\Integrations\AdvancedCustomFields\FieldTypes\ThemeColorPicker\Fields;

use App\Integrations\AdvancedCustomFields\FieldTypes\ThemeColorPicker\Helpers\FieldRenderer;
use App\Integrations\AdvancedCustomFields\FieldTypes\ThemeColorPicker\Services\ColorProcessor;

// exit if accessed directly
// phpcs:disable
if (! defined('ABSPATH')) {
    exit;
}
// phpcs:enable

class FieldThemeColorPicker extends \acf_field
{
    /**
     * Color processor service.
     *
     * @var ColorProcessor
     */
    protected ColorProcessor $colorProcessor;

    /**
     * Field renderer helper.
     *
     * @var FieldRenderer
     */
    protected FieldRenderer $renderer;

    /**
     * ACF field settings.
     *
     * @var array
     */
    protected array $settings = [];

    /**
     * Initialize the field type.
     *
     * @param array $settings Field type settings
     */
    public function __construct($settings)
    {
        $this->name = 'theme-color-picker';
        $this->label = __('Theme Color Picker', 'sleak');
        $this->category = 'jquery';

        $this->defaults = array(
            'allowed_variants' => array(),
            'color_mapping'    => array(),
            'allow_null'       => 0,
            'default_value'    => '',
            'return_format'    => 'slug',
        );

        $this->l10n = array(
            'error' => __('Error loading colors from theme.json', 'sleak'),
        );

        $this->settings = $settings;

        // Initialize services
        $this->colorProcessor = new ColorProcessor();
        $this->colorProcessor->loadColors();
        $this->renderer = new FieldRenderer();

        parent::__construct();
    }

    /**
     * Render field settings in ACF field group editor.
     *
     * @param array $field Field array
     * @return void
     */
    public function render_field_settings($field): void
    {
        $this->renderSetting('allowed_variants', [
            'label'        => __('Allowed Variants', 'sleak'),
            'instructions' => __('Enter color variants to show (e.g., 500, 800). Separate multiple variants with commas. Leave empty to show all variants.', 'sleak'),
            'type'         => 'text',
            'placeholder'  => '500, 800',
        ], $field);

        $this->renderSetting('allow_null', [
            'label'        => __('Allow Null?', 'sleak'),
            'instructions' => __('Allow users to deselect/clear the color', 'sleak'),
            'type'         => 'true_false',
            'ui'           => 1,
        ], $field);

        $this->renderSetting('return_format', [
            'label'        => __('Return Format', 'sleak'),
            'instructions' => __('Specify the format of returned data', 'sleak'),
            'type'         => 'select',
            'choices'      => array(
                'slug'  => __('Color Slug', 'sleak'),
                'name'  => __('Color Name', 'sleak'),
                'color' => __('Color Value', 'sleak'),
                'array' => __('Color Array', 'sleak'),
            ),
        ], $field);

        $this->renderSetting('color_mapping', [
            'label'        => __('Color Mapping', 'sleak'),
            'instructions' => __('Map custom names to color slugs. Can be set as an array in code or entered as text (one per line). Format: custom-name: color-slug. Example: primary: brand-primary', 'sleak'),
            'type'         => 'textarea',
            'placeholder'  => "primary: brand-primary\nsecondary: brand-secondary\nsuccess: brand-success\nwarning: brand-warning\ndanger: brand-error",
            'rows'         => 5,
        ], $field);

        $this->renderSetting('default_value', [
            'label'        => __('Default Color', 'sleak'),
            'instructions' => __('Default color slug or mapped name (e.g., brand-error or primary)', 'sleak'),
            'type'         => 'text',
            'placeholder'  => 'brand-error',
        ], $field);
    }

    /**
     * Render a single field setting.
     *
     * @param string $name Setting name
     * @param array  $args Setting arguments
     * @param array  $field Field array
     * @return void
     */
    protected function renderSetting(string $name, array $args, array $field): void
    {
        acf_render_field_setting($field, array_merge(['name' => $name], $args));
    }

    /**
     * Prepare field for display.
     *
     * @param array $field Field array
     * @return array Field array
     */
    public function prepare_field($field): array
    {
        // Only apply default value if field value is null/not set
        if (! isset($field['value']) && ! empty($field['default_value'])) {
            $field['value'] = $field['default_value'];
        }

        return $field;
    }

    /**
     * Render the field in the field editor.
     *
     * @param array $field Field array
     * @return void
     */
    public function render_field($field): void
    {
        $fieldData = $this->prepareFieldData($field);
        
        $this->renderer->render(
            $field,
            $fieldData['displayColors'],
            $fieldData['mapping'],
            $fieldData['value'],
            $fieldData['allowNull']
        );
    }

    /**
     * Prepare field data for rendering.
     *
     * @param array $field Field array
     * @return array Prepared field data
     */
    protected function prepareFieldData(array $field): array
    {
        // Parse allowed variants
        $allowedVariants = $this->parseAllowedVariants($field['allowed_variants'] ?? []);

        // Filter colors by variants
        $filteredColors = $this->colorProcessor->filterByVariants(
            $this->colorProcessor->getColors(),
            $allowedVariants
        );

        // Parse and apply color mapping
        $colorMapping = $field['color_mapping'] ?? [];
        $mapping = $this->colorProcessor->parseMapping($colorMapping);
        $displayColors = empty($mapping)
            ? $filteredColors
            : $this->colorProcessor->applyMapping($filteredColors, $mapping);

        // Get current value
        $value = isset($field['value']) ? $field['value'] : '';
        $allowNull = ! empty($field['allow_null']);

        return [
            'displayColors' => $displayColors,
            'mapping'       => $mapping,
            'value'         => $value,
            'allowNull'     => $allowNull,
        ];
    }

    /**
     * Parse allowed variants from field setting.
     *
     * @param string|array $allowedVariants Variants setting
     * @return array Normalized variants array
     */
    protected function parseAllowedVariants($allowedVariants): array
    {
        if (is_string($allowedVariants) && ! empty($allowedVariants)) {
            return array_filter(array_map('trim', explode(',', $allowedVariants)));
        }

        return is_array($allowedVariants) ? $allowedVariants : [];
    }

    /**
     * Enqueue scripts and styles for the field.
     *
     * @return void
     */
    public function input_admin_enqueue_scripts(): void
    {
        $url = $this->settings['url'] . '/app/Integrations/AdvancedCustomFields/FieldTypes/ThemeColorPicker/';
        $version = $this->settings['version'];

        wp_register_script(
            'acf-input-theme-color-picker',
            "{$url}assets/js/input.js",
            array('acf-input'),
            $version
        );
        wp_enqueue_script('acf-input-theme-color-picker');

        wp_localize_script(
            'acf-input-theme-color-picker',
            'acfThemeColorPicker',
            array(
                'colors' => $this->colorProcessor->getColors(),
            )
        );

        wp_register_style(
            'acf-input-theme-color-picker',
            "{$url}assets/css/input.css",
            array('acf-input'),
            $version
        );
        wp_enqueue_style('acf-input-theme-color-picker');
    }

    /**
     * Format the field value for display.
     *
     * @param mixed  $value   Field value
     * @param int    $postId  Post ID
     * @param array  $field   Field array
     * @return mixed Formatted value
     */
    public function format_value($value, $postId, $field)
    {
        if (empty($value)) {
            return $value;
        }

        $returnFormat = $field['return_format'] ?? 'slug';
        $colorMapping = $field['color_mapping'] ?? [];
        $mapping = $this->colorProcessor->parseMapping($colorMapping);
        $resolvedSlug = $this->colorProcessor->resolveValue($value, $mapping);
        $colorData = $this->colorProcessor->findColorBySlug($resolvedSlug);

        if (! $colorData) {
            return $value;
        }

        return $this->formatValueByType($value, $colorData, $mapping, $resolvedSlug, $returnFormat);
    }

    /**
     * Format value based on return format type.
     *
     * @param string $value Original value
     * @param array  $colorData Color data
     * @param array  $mapping Color mapping
     * @param string $resolvedSlug Resolved color slug
     * @param string $returnFormat Return format type
     * @return mixed Formatted value
     */
    protected function formatValueByType(string $value, array $colorData, array $mapping, string $resolvedSlug, string $returnFormat)
    {
        switch ($returnFormat) {
            case 'name':
                $mappedName = array_search($resolvedSlug, $mapping, true);
                return $mappedName !== false
                    ? ucfirst(str_replace('-', ' ', $mappedName))
                    : $colorData['name'];

            case 'color':
                return $colorData['color'];

            case 'array':
                $result = $colorData;
                $mappedName = array_search($resolvedSlug, $mapping, true);
                if ($mappedName !== false) {
                    $result['mapped_name'] = $mappedName;
                }
                $result['original_value'] = $value;
                return $result;

            case 'slug':
            default:
                return isset($mapping[$value]) ? $value : $colorData['slug'];
        }
    }

    /**
     * Validate the field value.
     *
     * @param bool   $valid  Current validation status
     * @param mixed  $value  Field value
     * @param array  $field  Field array
     * @param string $input  Input name
     * @return bool|string Validation result
     */
    public function validate_value($valid, $value, $field, $input)
    {
        $allowNull = ! empty($field['allow_null']);

        // Allow empty value if allow_null is enabled
        if (empty($value)) {
            return ! $allowNull && $field['required']
                ? __('This field is required.', 'sleak')
                : $valid;
        }

        // Check if value is valid
        $colorMapping = $field['color_mapping'] ?? [];
        $mapping = $this->colorProcessor->parseMapping($colorMapping);
        $resolvedSlug = $this->colorProcessor->resolveValue($value, $mapping);

        // If it's a mapped name, it's valid
        if (isset($mapping[$value])) {
            return $valid;
        }

        // Check if resolved slug exists in filtered colors
        $allowedVariants = $this->parseAllowedVariants($field['allowed_variants'] ?? []);
        $filteredColors = $this->colorProcessor->filterByVariants(
            $this->colorProcessor->getColors(),
            $allowedVariants
        );

        foreach ($filteredColors as $color) {
            if ($color['slug'] === $resolvedSlug) {
                return $valid;
            }
        }

        return sprintf(
            __('%s is not a valid color selection.', 'sleak'),
            $value
        );
    }

    /**
     * Update the field value before saving.
     *
     * @param mixed  $value   The value to update
     * @param int    $postId  Post ID
     * @param array  $field   Field array
     * @return mixed Updated value
     */
    public function update_value($value, $postId, $field)
    {
        $allowNull = ! empty($field['allow_null']);

        // If value is explicitly empty and allow_null is enabled, save as empty
        if ($allowNull && ($value === '' || $value === null)) {
            return '';
        }

        // If value is empty and no allow_null, apply default (only for new fields)
        if (empty($value) && ! empty($field['default_value'])) {
            $existingValue = get_field($field['name'], $postId, false);
            if ($existingValue === false || $existingValue === null) {
                return $field['default_value'];
            }
        }

        return $value;
    }
}
