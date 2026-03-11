<?php

namespace App\Integrations\AdvancedCustomFields\FieldTypes\ThemeColorPicker\Helpers;

// phpcs:disable
if (! defined('ABSPATH')) {
    exit;
}
// phpcs:enable

/**
 * Handles rendering of the theme color picker field
 */
class FieldRenderer
{
    /**
     * Render the color picker field HTML.
     *
     * @param array $field Field array
     * @param array $displayColors Colors to display
     * @param array $mapping Color mapping
     * @param string $currentValue Current field value
     * @param bool $allowNull Whether null is allowed
     * @return void
     */
    public function render(array $field, array $displayColors, array $mapping, string $currentValue, bool $allowNull): void
    {
        $selectedColor = $this->findSelectedColor($displayColors, $currentValue, $mapping);

        // Prepare data attributes for JavaScript
        $displayColorsJson = wp_json_encode($displayColors);
        $mappingJson = wp_json_encode($mapping);
        ?>
        <div class="acf-theme-color-picker" 
             data-colors="<?php echo esc_attr(base64_encode($displayColorsJson)); ?>"
             data-mapping="<?php echo esc_attr(base64_encode($mappingJson)); ?>"
             data-value="<?php echo esc_attr($currentValue); ?>"
             data-allow-null="<?php echo $allowNull ? '1' : '0'; ?>">
            <div class="acf-theme-color-picker__colors">
                <?php foreach ($displayColors as $color) : 
                    $this->renderColorCircle($color, $selectedColor, $currentValue, $mapping);
                endforeach; ?>
            </div>
            <input type="hidden" name="<?php echo esc_attr($field['name']); ?>" value="<?php echo esc_attr($currentValue); ?>" />
        </div>
        <?php
    }

    /**
     * Render a single color circle.
     *
     * @param array $color Color data
     * @param array|null $selectedColor Selected color data
     * @param string $currentValue Current field value
     * @param array $mapping Color mapping
     * @return void
     */
    protected function renderColorCircle(array $color, ?array $selectedColor, string $currentValue, array $mapping): void
    {
        $colorSlug = $color['slug'] ?? '';
        $colorValue = $color['color'] ?? '#000';
        $displayName = $color['mapped_name'] ?? $color['name'] ?? $colorSlug;
        $saveValue = $color['mapped_name'] ?? $colorSlug;
        
        $isSelected = $selectedColor && $color['slug'] === $selectedColor['slug'];
        ?>
        <button type="button" 
                class="acf-theme-color-picker__color-circle<?php echo $isSelected ? ' acf-theme-color-picker__color-circle--selected' : ''; ?>"
                data-color-slug="<?php echo esc_attr($colorSlug); ?>"
                data-color-value="<?php echo esc_attr($saveValue); ?>"
                data-color-display="<?php echo esc_attr($displayName); ?>"
                aria-label="<?php echo esc_attr($displayName); ?>"
                title="<?php echo esc_attr($displayName); ?>">
            <span class="acf-theme-color-picker__color-swatch" style="background-color: <?php echo esc_attr($this->getColorValue($colorValue)); ?>"></span>
            <?php if ($isSelected) : ?>
                <span class="acf-theme-color-picker__checkmark" aria-hidden="true">✓</span>
            <?php endif; ?>
        </button>
        <?php
    }

    /**
     * Find the selected color from display colors.
     *
     * @param array $displayColors Display colors
     * @param string $currentValue Current field value
     * @param array $mapping Color mapping
     * @return array|null Selected color data or null
     */
    protected function findSelectedColor(array $displayColors, string $currentValue, array $mapping): ?array
    {
        if (empty($currentValue)) {
            return null;
        }

        // Resolve mapped value to slug if needed
        $resolvedSlug = isset($mapping[$currentValue]) ? $mapping[$currentValue] : $currentValue;

        foreach ($displayColors as $color) {
            if ($color['slug'] === $resolvedSlug) {
                return $color;
            }
        }

        return null;
    }

    /**
     * Get CSS color value, handling CSS variables.
     *
     * @param string $colorValue Color value from theme.json
     * @return string CSS color value
     */
    protected function getColorValue(string $colorValue): string
    {
        // If it's a CSS variable, return as-is (browser will resolve it)
        if (strpos($colorValue, 'var(') === 0) {
            return $colorValue;
        }

        return $colorValue;
    }
}
