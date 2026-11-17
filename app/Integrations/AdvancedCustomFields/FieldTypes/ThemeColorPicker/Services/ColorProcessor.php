<?php

namespace App\Integrations\AdvancedCustomFields\FieldTypes\ThemeColorPicker\Services;

// phpcs:disable
if (! defined('ABSPATH')) {
    exit;
}
// phpcs:enable

/**
 * Handles color loading, parsing, filtering, and mapping from theme.json
 */
class ColorProcessor
{
    /**
     * Cache key prefix for theme.json colors.
     *
     * @var string
     */
    protected string $cacheKey = 'acf_theme_color_picker_colors';

    /**
     * Cache expiration time (1 hour).
     *
     * @var int
     */
    protected int $cacheExpiration = 3600;

    /**
     * Loaded colors from theme.json.
     *
     * @var array
     */
    protected array $colors = [];

    /**
     * Load colors from theme.json file.
     *
     * @return void
     */
    public function loadColors(): void
    {
        $themeJsonPath = $this->getThemeJsonPath();

        if (! $themeJsonPath || ! file_exists($themeJsonPath)) {
            $this->colors = [];
            return;
        }

        // Check cache with file modification time for invalidation
        $fileModTime = filemtime($themeJsonPath);
        $cacheKeyWithVersion = $this->cacheKey . '_' . $fileModTime;
        $cached = get_transient($cacheKeyWithVersion);

        if ($cached !== false) {
            $this->colors = $cached;
            return;
        }

        // Clear old cache if exists
        $oldCache = get_transient($this->cacheKey);
        if ($oldCache !== false) {
            delete_transient($this->cacheKey);
        }

        $this->colors = $this->parseThemeJson($themeJsonPath);

        // Cache the colors with versioned key
        set_transient($cacheKeyWithVersion, $this->colors, $this->cacheExpiration);
    }

    /**
     * Get all loaded colors.
     *
     * @return array
     */
    public function getColors(): array
    {
        return $this->colors;
    }

    /**
     * Filter colors by allowed variants.
     *
     * @param array $colors Colors to filter
     * @param array $allowedVariants Allowed variant numbers (e.g., ['500', '800'])
     * @return array Filtered colors
     */
    public function filterByVariants(array $colors, array $allowedVariants): array
    {
        if (empty($allowedVariants)) {
            return $colors;
        }

        $allowedVariants = array_map('strval', $allowedVariants);

        return array_filter($colors, function ($color) use ($allowedVariants) {
            $variant = strval($color['variant'] ?? '');

            // Include colors without variants (like black/white)
            if (empty($variant)) {
                return true;
            }

            return in_array($variant, $allowedVariants, true);
        });
    }

    /**
     * Parse color mapping from textarea input or array.
     *
     * @param string|array $mappingInput Mapping text or array
     * @return array Associative array mapping custom names to color slugs
     */
    public function parseMapping($mappingInput): array
    {
        if (empty($mappingInput)) {
            return [];
        }

        if (is_array($mappingInput)) {
            return $mappingInput;
        }

        if (! is_string($mappingInput)) {
            return [];
        }

        $mapping = [];
        $lines = explode("\n", $mappingInput);

        foreach ($lines as $line) {
            $line = trim($line);

            if (empty($line)) {
                continue;
            }

            // Parse format: custom-name: color-slug
            if (preg_match('/^([^:]+):\s*(.+)$/', $line, $matches)) {
                $customName = trim($matches[1]);
                $colorSlug = trim($matches[2]);
                $mapping[$customName] = $colorSlug;
            }
        }

        return $mapping;
    }

    /**
     * Apply color mapping to colors array.
     *
     * @param array $colors Colors array
     * @param array $mapping Color mapping (custom name => color slug)
     * @return array Colors with mapped names
     */
    public function applyMapping(array $colors, array $mapping): array
    {
        if (empty($mapping)) {
            return $colors;
        }

        $mappedColors = [];

        // Create lookup by slug
        $colorsBySlug = [];
        foreach ($colors as $color) {
            $colorsBySlug[$color['slug']] = $color;
        }

        // Create mapped entries
        foreach ($mapping as $customName => $colorSlug) {
            if (isset($colorsBySlug[$colorSlug])) {
                $mappedColor = $colorsBySlug[$colorSlug];
                $mappedColor['mapped_name'] = $customName;
                $mappedColor['display_name'] = ucfirst(str_replace('-', ' ', $customName));
                $mappedColors[] = $mappedColor;
            }
        }

        return $mappedColors;
    }

    /**
     * Resolve mapped name to color slug.
     *
     * @param string $value Value (could be mapped name or slug)
     * @param array  $mapping Color mapping
     * @return string Resolved color slug
     */
    public function resolveValue(string $value, array $mapping): string
    {
        return $mapping[$value] ?? $value;
    }

    /**
     * Find color data by slug.
     *
     * @param string $slug Color slug
     * @return array|null Color data or null if not found
     */
    public function findColorBySlug(string $slug): ?array
    {
        foreach ($this->colors as $color) {
            if ($color['slug'] === $slug) {
                return $color;
            }
        }

        return null;
    }

    /**
     * Parse theme.json file and extract colors.
     *
     * @param string $themeJsonPath Path to theme.json
     * @return array Parsed colors
     */
    protected function parseThemeJson(string $themeJsonPath): array
    {
        $jsonContent = file_get_contents($themeJsonPath);

        if ($jsonContent === false) {
            return [];
        }

        $themeData = json_decode($jsonContent, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            return [];
        }

        $palette = $themeData['settings']['color']['palette'] ?? [];

        if (! is_array($palette)) {
            return [];
        }

        $colors = [];

        foreach ($palette as $color) {
            if (! isset($color['slug']) || ! isset($color['color'])) {
                continue;
            }

            $parsed = $this->parseColorSlug($color['slug']);

            $colors[] = [
                'slug'    => $color['slug'],
                'name'    => $color['name'] ?? $color['slug'],
                'color'   => $color['color'],
                'base'    => $parsed['base'],
                'variant' => $parsed['variant'],
            ];
        }

        return $colors;
    }

    /**
     * Parse color slug to extract base name and variant.
     *
     * @param string $slug Color slug (e.g., 'red-500', 'gray-800', 'black')
     * @return array Array with 'base' and 'variant' keys
     */
    protected function parseColorSlug(string $slug): array
    {
        // Handle special cases without variants
        if ($slug === 'black' || $slug === 'white') {
            return [
                'base'    => $slug,
                'variant' => '',
            ];
        }

        if (preg_match('/^(.+)-(\d+)$/', $slug, $matches)) {
            return [
                'base'    => $matches[1],
                'variant' => $matches[2],
            ];
        }

        $steps = [
            'faint' => '50',
            'subtle' => '100',
            'deep' => '800',
            'darker' => '900',
        ];

        $surfaces = [
            'bg-subtle' => '100',
            'bg-muted' => '200',
            'bg-inverse' => '900',
            'text-primary' => '500',
        ];

        if (isset($surfaces[$slug])) {
            return [
                'base'    => $slug,
                'variant' => $surfaces[$slug],
            ];
        }

        if (preg_match('/^(brand-(?:primary|secondary|info|success|warning|error))(?:-([a-z]+))?$/', $slug, $matches)) {
            return [
                'base'    => $matches[1],
                'variant' => isset($matches[2], $steps[$matches[2]]) ? $steps[$matches[2]] : '500',
            ];
        }

        // No variant found, treat entire slug as base
        return [
            'base'    => $slug,
            'variant' => '',
        ];
    }

    /**
     * Get theme.json file path.
     *
     * @return string|false Path to theme.json or false if not found
     */
    protected function getThemeJsonPath()
    {
        // Try Laravel helper first
        if (function_exists('public_path')) {
            $path = public_path('build/assets/theme.json');
            if (file_exists($path)) {
                return $path;
            }
        }

        // Fallback to WordPress theme file path
        $path = get_theme_file_path('public/build/assets/theme.json');
        if (file_exists($path)) {
            return $path;
        }

        return false;
    }
}
