<?php

namespace App\Dsl;

use App\Dsl\Concerns\EvaluatesDslConditions;
use App\Integrations\FocalPointPicker\FocalPoint;
use App\Utilities\ClassFactory;

class ComponentStructureBuilder
{
    use EvaluatesDslConditions;

    /**
     * The component config.
     *
     * @var array
     */
    protected $config;

    /**
     * The component attributes.
     *
     * @var array
     */
    protected $attributes;

    /**
     * The built structure.
     *
     * @var array
     */
    protected $structure;

    /**
     * The slot element key.
     *
     * @var string|null
     */
    protected $slotElement;

    /**
     * Create a new ComponentStructureBuilder instance.
     *
     * @param string $componentName
     * @param array $attributes
     * @param array|null $config Optional config array. If not provided, loads from config file.
     */
    public function __construct(string $componentName, array $attributes = [], ?array $config = null)
    {
        $this->config = $config ?? config("components.{$componentName}", []);
        $this->attributes = $attributes;
        $this->structure = $this->config['structure'] ?? [];
        $this->slotElement = $this->config['meta']['slot'] ?? null;
        
        $this->buildStructure();
    }

    /**
     * Build the structure from config.
     *
     * @return void
     */
    protected function buildStructure()
    {
        $built = [];
        
        foreach ($this->structure as $key => $elementConfig) {
            $built[$key] = $this->buildElement($key, $elementConfig);
        }
        
        $this->structure = $built;
    }

    /**
     * Build a single element from config.
     *
     * @param string $key
     * @param array $config
     * @param string|null $parentPath Path to this element (for nested elements, e.g., "wrapper.icon")
     * @return array
     */
    protected function buildElement(string $key, array $config, ?string $parentPath = null): array
    {
        $fullPath = $parentPath ? "{$parentPath}.{$key}" : $key;
        
        // Auto-detect if this is the default slot element (matches meta.slot)
        // Check both full path and just the key (for nested elements)
        $isDefaultSlot = ($fullPath === $this->slotElement || 
                         $key === $this->slotElement || 
                         ($parentPath && "{$parentPath}.{$key}" === $this->slotElement));
        
        $isFragment = (bool) ($config['fragment'] ?? false);

        // Resolve element tag (fragment elements have no wrapper tag)
        $elementTag = $isFragment ? null : ($config['element'] ?? null);
        if (!$isFragment) {
            $elementTag = $elementTag ?? 'div';
        }
        
        // Resolve dynamic attributes
        $resolvedAttributes = $this->resolveAttributes($config);

        // Resolve style rules
        $styleString = $this->resolveStyles($config);
        if ($styleString !== '') {
            $existingStyle = $resolvedAttributes['style'] ?? '';
            $resolvedAttributes['style'] = trim($existingStyle . ' ' . $styleString);
        }

        $element = [
            'key' => $key,
            'path' => $fullPath,
            'element' => $elementTag,
            'fragment' => $isFragment,
            'classes' => $this->resolveClasses($config),
            'attributes' => $resolvedAttributes,
            'slot' => $isDefaultSlot, // Auto-detect from meta.slot
            'conditional' => $config['conditional'] ?? null,
            'component' => $this->resolveComponent($config),
            'componentClass' => $config['componentClass'] ?? null, // Classes to apply to the component
            'propSlot' => $config['propSlot'] ?? null,
            'richText' => $config['richText'] ?? null, // RichText configuration
            'children' => null,
        ];

        // Preserve component ref + mapping when using fluent ComponentReferenceBuilder API
        if (isset($config['component']) && (isset($config['componentMapping']) || isset($config['componentMappingKey']))) {
            $element['componentRef'] = $config['component'];
            $element['component'] = $config['component'];
            $element['componentMapping'] = $config['componentMapping'] ?? [];
            $element['componentMappingKey'] = $config['componentMappingKey'] ?? null;
            $element['componentProps'] = $config['componentProps'] ?? [];
        }

        // Build nested children if they exist
        if (isset($config['children']) && is_array($config['children'])) {
            $element['children'] = [];
            
            foreach ($config['children'] as $childKey => $childConfig) {
                $element['children'][$childKey] = $this->buildElement($childKey, $childConfig, $fullPath);
            }
        }

        return $element;
    }

    /**
     * Resolve classes for an element.
     *
     * @param array $config
     * @return string
     */
    protected function resolveClasses(array $config): string
    {
        $classes = new ClassFactory();

        // Static classes (string) - always applied
        if (isset($config['classes']) && is_string($config['classes'])) {
            $classes->apply($config['classes']);
        }

        // Dynamic classes based on mapping
        if (isset($config['classesMapping'])) {
            $mappingKeys = is_array($config['classesMapping']) 
                ? $config['classesMapping'] 
                : [$config['classesMapping']];

            // Get values for all mapping keys
            $values = [];
            foreach ($mappingKeys as $key) {
                $values[] = $this->attributes[$key] ?? null;
            }

            // Check for dynamicClasses
            if (isset($config['dynamicClasses'])) {
                $this->applyDynamicClasses($classes, $config['dynamicClasses'], $values, $mappingKeys);
            } elseif (isset($config['classes']) && is_array($config['classes'])) {
                // Fallback to classes array if dynamicClasses not set
                $this->applyDynamicClasses($classes, $config['classes'], $values, $mappingKeys);
            }
        }

        return $classes->get();
    }

    /**
     * Apply dynamic classes based on attribute values.
     * Always uses attribute name as the first key in dynamicClasses.
     * 
     * Format:
     * - Single: classesMapping => ['type'], dynamicClasses => ['type' => ['info' => 'classes']]
     * - Multiple: classesMapping => ['type', 'size'], dynamicClasses => ['type' => ['info' => 'classes'], 'size' => ['sm' => 'classes']]
     *   (combines classes from each attribute mapping)
     *
     * @param ClassFactory $classes
     * @param array $dynamicClasses
     * @param array $values Array of attribute values
     * @param array $mappingKeys Array of attribute keys
     * @return void
     */
    protected function applyDynamicClasses(ClassFactory $classes, array $dynamicClasses, array $values, array $mappingKeys): void
    {
        // Loop through each attribute mapping and combine classes
        foreach ($mappingKeys as $index => $attrName) {
            $attrValue = $values[$index] ?? null;

            // Check if this attribute name exists in dynamicClasses
            if (!isset($dynamicClasses[$attrName]) || !is_array($dynamicClasses[$attrName])) {
                continue;
            }

            $attrClasses = $dynamicClasses[$attrName];

            if (!empty($attrClasses['_passThrough'])) {
                if ($attrValue !== null && $attrValue !== false && $attrValue !== '') {
                    $classes->apply((string) $attrValue);
                } elseif (isset($attrClasses['default']) && is_string($attrClasses['default'])) {
                    $classes->apply($attrClasses['default']);
                }

                continue;
            }

            if ($attrValue === null || $attrValue === false || $attrValue === '') {
                if (isset($attrClasses['default']) && is_string($attrClasses['default'])) {
                    $classes->apply($attrClasses['default']);
                }
                continue;
            }

            $lookupKey = $this->variantLookupKey($attrValue);
            if ($lookupKey === '') {
                if (isset($attrClasses['default']) && is_string($attrClasses['default'])) {
                    $classes->apply($attrClasses['default']);
                }
                continue;
            }

            if (isset($attrClasses[$lookupKey]) && is_string($attrClasses[$lookupKey])) {
                $classes->apply($attrClasses[$lookupKey]);
            } elseif (isset($attrClasses['default']) && is_string($attrClasses['default'])) {
                $classes->apply($attrClasses['default']);
            }
        }
    }

    /**
     * Align runtime values with DSL variant() keys (e.g. variant('true', ...) and string "true"/"1" from attrs).
     *
     * @param  mixed  $attrValue
     */
    protected function variantLookupKey($attrValue): string
    {
        if (is_bool($attrValue)) {
            return $attrValue ? 'true' : 'false';
        }
        if ($attrValue === 1) {
            return 'true';
        }
        if ($attrValue === 0) {
            return 'false';
        }
        if (is_string($attrValue)) {
            $s = trim($attrValue);
            if ($s === '') {
                return '';
            }
            if (strcasecmp($s, 'true') === 0 || $s === '1') {
                return 'true';
            }
            if (strcasecmp($s, 'false') === 0 || $s === '0') {
                return 'false';
            }

            return $s;
        }

        return (string) $attrValue;
    }

    /**
     * Resolve component name for an element.
     *
     * @param array $config
     * @return string|null
     */
    protected function resolveComponent(array $config): ?string
    {
        // If component is directly specified
        if (isset($config['component']) && is_string($config['component'])) {
            return $config['component'];
        }

        // If component mapping exists
        if (isset($config['componentMapping']) && isset($config['componentMappingKey'])) {
            $mappingKey = $config['componentMappingKey'];
            $value = $this->attributes[$mappingKey] ?? null;

            if ($value && isset($config['componentMapping'][$value])) {
                return $config['componentMapping'][$value];
            }
        }

        return null;
    }

    /**
     * Check if an element should be rendered.
     *
     * @param string $key
     * @param array|null $structure Optional structure to check (for nested elements)
     * @return bool
     */
    public function shouldRenderElement(string $key, ?array $structure = null): bool
    {
        $structureToCheck = $structure ?? $this->structure;
        $element = $structureToCheck[$key] ?? null;
        
        if (!$element) {
            return false;
        }

        // Check conditional rendering
        if (isset($element['conditional'])) {
            $propName = $element['conditional'];
            $value = $this->attributes[$propName] ?? null;
            
            return $value !== null && $value !== false && $value !== '';
        }

        return true;
    }

    /**
     * Get the built structure.
     *
     * @return array
     */
    public function getStructure(): array
    {
        return $this->structure;
    }

    /**
     * Get the slot element key.
     *
     * @return string|null
     */
    public function getSlotElement(): ?string
    {
        return $this->slotElement;
    }

    /**
     * Get a specific element from structure.
     *
     * @param string $key
     * @return array|null
     */
    public function getElement(string $key): ?array
    {
        return $this->structure[$key] ?? null;
    }

    /**
     * Resolve element attributes (static + dynamic).
     *
     * @param array $config
     * @return array
     */
    protected function resolveAttributes(array $config): array
    {
        $attributes = $config['attributes'] ?? [];
        
        // Resolve dynamic attributes
        if (isset($config['dynamicAttributes']) && is_array($config['dynamicAttributes'])) {
            foreach ($config['dynamicAttributes'] as $attrName => $attrConfig) {
                $sourceKey = $attrConfig['source'] ?? null;
                $transform = $attrConfig['transform'] ?? 'string';

                if ($sourceKey === null) {
                    continue;
                }

                $value = $this->getNestedAttribute($sourceKey);

                if ($value === null || $value === false || $value === '') {
                    continue;
                }

                $transformedValue = $this->transformAttributeValue($value, $transform);

                if ($transformedValue !== null && $transformedValue !== false && $transformedValue !== '') {
                    $attributes[$attrName] = $transformedValue;
                }
            }
        }
        
        return $attributes;
    }

    /**
     * Transform attribute value based on transform type.
     *
     * @param mixed $value
     * @param string $transform
     * @return mixed
     */
    protected function transformAttributeValue($value, string $transform)
    {
        return match ($transform) {
            'boolToString' => $value ? 'true' : 'false',
            'bool' => (bool) $value,
            'string' => (string) $value,
            'truthy' => $value ? 'true' : null,
            default => $value,
        };
    }

    /**
     * Resolve style rules for an element.
     *
     * @param array $config
     * @return string
     */
    protected function resolveStyles(array $config): string
    {
        if (!isset($config['styleRules']) || !is_array($config['styleRules'])) {
            return '';
        }

        $parts = [];
        foreach ($config['styleRules'] as $rule) {
            $cssProperty = $rule['property'] ?? null;
            $sourceKey = $rule['source'] ?? null;
            $transform = $rule['transform'] ?? 'string';
            $default = $rule['default'] ?? null;
            $styleCondition = $rule['condition'] ?? null;

            if (!$cssProperty || !$sourceKey) {
                continue;
            }

            if ($styleCondition !== null && !$this->evaluateCondition($styleCondition)) {
                continue;
            }

            $value = $this->getNestedAttribute($sourceKey);

            if (($value === null || $value === false || $value === '') && $default !== null) {
                $value = $default;
            }

            if ($value === null || $value === false || $value === '') {
                continue;
            }

            $transformedValue = $this->transformStyleValue($value, $transform, $cssProperty);
            if ($transformedValue !== null && $transformedValue !== '') {
                $parts[] = "{$cssProperty}: {$transformedValue}";
            }
        }

        return implode('; ', $parts);
    }

    /**
     * @return mixed
     */
    protected function resolveConditionValue(string $key)
    {
        return $this->getNestedAttribute($key);
    }

    /**
     * Get nested attribute value (supports dot notation like 'link.href').
     */
    protected function getNestedAttribute(string $key)
    {
        $parts = explode('.', $key);
        $value = $this->attributes;

        foreach ($parts as $part) {
            if (is_array($value) && array_key_exists($part, $value)) {
                $value = $value[$part];
            } else {
                return null;
            }
        }

        return $value;
    }

    /**
     * Transform style value based on transform type.
     *
     * @param mixed $value
     * @param string $transform
     * @param string $cssProperty
     * @return string|null
     */
    protected function transformStyleValue($value, string $transform, string $cssProperty): ?string
    {
        return match ($transform) {
            'imageUrl' => $this->transformImageUrl($value),
            'cssUrl' => $this->transformCssUrl($value),
            'focalPoint' => $this->transformFocalPoint($value),
            'string' => (string) $value,
            default => (string) $value,
        };
    }

    /**
     * Transform focal point: numeric attachment ID to CSS position, or pass through string.
     *
     * @param mixed $value Attachment ID (numeric) or CSS string (e.g. "50% 10%", "center")
     * @return string|null
     */
    protected function transformFocalPoint($value): ?string
    {
        if (is_numeric($value)) {
            return FocalPoint::getCssPosition((int) $value);
        }

        if (is_string($value) && $value !== '') {
            return $value;
        }

        return null;
    }

    /**
     * Transform image ID or URL to full URL.
     */
    protected function transformImageUrl($value): ?string
    {
        if (is_numeric($value) && function_exists('App\getImageSrcFromId')) {
            return \App\getImageSrcFromId((int) $value, 'full');
        }

        if (is_string($value) && $value !== '') {
            return \esc_url($value);
        }

        return null;
    }

    /**
     * Wrap value in CSS url() function.
     */
    protected function transformCssUrl($value): string
    {
        $value = preg_replace('/^url\(|\)$/i', '', (string) ($value ?? ''));
        
        return "url({$value})";
    }
}
