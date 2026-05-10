<?php

namespace App\Dsl;

final class Component
{
    public string $name;
    public array $meta = [];
    public array $attributes = [];
    public array $attributeMatrices = [];
    public array $dynamicAttributes = [];
    public string $baseClasses = '';
    public array $structure = [];
    public array $styleRules = [];
    public array $classRules = [];

    public static function make(string $name): self
    {
        $c = new self();
        $c->name = $name;
        return $c;
    }

    public function meta(string $element = 'div', ?string $slot = null): self
    {
        $meta = [
            'name' => $this->name,
            'element' => $element,
        ];
        
        if ($slot !== null) {
            $meta['slot'] = $slot;
        }
        
        $this->meta = $meta;
        
        return $this;
    }

    /**
     * Configure automatic link handling for this component.
     * When a link is specified, the element will automatically switch to the specified element (default: 'a').
     * 
     * @param string $property Property name that contains the link (default: 'link')
     * @param string $switchTo Element to switch to when link exists (default: 'a')
     * @return self
     */
    public function link(string $property = 'link', string $switchTo = 'a'): self
    {
        if (!isset($this->meta['link'])) {
            $this->meta['link'] = [];
        }
        
        $this->meta['link'] = [
            'property' => $property,
            'switchTo' => $switchTo,
        ];
        
        return $this;
    }

    public function baseClasses(string $classes): self
    {
        $this->baseClasses = $classes;
        return $this;
    }

    public function attribute(string $name, ?array $map = null, $condition = null): AttributeBuilder|self
    {
        // If map is provided, use old API (backward compatible)
        if ($map !== null) {
            if ($condition !== null) {
                $map['_condition'] = is_string($condition)
                    ? ['key' => $condition, 'operator' => 'truthy']
                    : $condition;
            }
            $this->pushAttributeLayer($name, $map);

            return $this;
        }

        // Return builder for fluent API
        return new AttributeBuilder($this, $name);
    }

    /**
     * Stack another variant map for the same component property (multiple ->attribute('size') chains).
     *
     * First layer stays a plain map; a second call wraps as { "_layers": [ map1, map2, ... ] }.
     *
     * @param  array<string, mixed>  $map
     */
    public function pushAttributeLayer(string $name, array $map): void
    {
        if (!array_key_exists($name, $this->attributes)) {
            $this->attributes[$name] = $map;

            return;
        }

        $existing = $this->attributes[$name];

        if ($this->isLayeredAttributeContainer($existing)) {
            /** @var array<int, array<string, mixed>> $layers */
            $layers = $existing['_layers'];
            $layers[] = $map;
            $this->attributes[$name] = ['_layers' => $layers];

            return;
        }

        /** @var array<string, mixed> $existing */
        $this->attributes[$name] = [
            '_layers' => [$existing, $map],
        ];
    }

    /**
     * @param  mixed  $value
     */
    private function isLayeredAttributeContainer($value): bool
    {
        return is_array($value)
            && array_key_exists('_layers', $value)
            && is_array($value['_layers']);
    }

    /**
     * Create a matrix builder for fluent API.
     * 
     * @param string ...$keys Attribute keys for the matrix
     * @return MatrixBuilder
     */
    public function matrix(string ...$keys): MatrixBuilder
    {
        return new MatrixBuilder($this, $keys);
    }

    public function attributeMatrix(array $keys, ?array $map = null): MatrixBuilder|self
    {
        // If map is provided, use old API (backward compatible)
        if ($map !== null) {
            $this->attributeMatrices[] = [
                'keys' => $keys,
                'map' => $map,
            ];
            return $this;
        }
        
        // Return builder for fluent API
        return new MatrixBuilder($this, $keys);
    }

    /**
     * Map a component property (dot paths supported) onto a DOM attribute.
     */
    public function mapAttribute(string $attrName, string $source, string $transform = 'string', ?string $staticValue = null): self
    {
        $this->dynamicAttributes[$attrName] = [
            'source' => $source,
            'transform' => $transform,
        ];

        if ($staticValue !== null) {
            $this->dynamicAttributes[$attrName]['value'] = $staticValue;
        }

        return $this;
    }

    public function removeAttribute(string $attrName, string $when): self
    {
        if (!isset($this->dynamicAttributes['_remove'])) {
            $this->dynamicAttributes['_remove'] = [];
        }
        
        $this->dynamicAttributes['_remove'][] = [
            'attribute' => $attrName,
            'when' => $when,
        ];
        
        return $this;
    }

    /**
     * @param Element ...$elements
     */
    public function structure(Element ...$elements): self
    {
        $this->structure = $elements;
        
        return $this;
    }

    /**
     * Add a style rule that builds inline CSS from component properties.
     *
     * @param string $cssProperty CSS property name (e.g., 'background-image', 'background-position')
     * @param string $sourceKey Component property name (supports dot notation like 'link.href')
     * @param string $transform Transform type: 'string', 'imageUrl' (numeric ID → URL), 'cssUrl' (wrap in url(...))
     * @param string|null $default Default value if source is empty
     * @param array|string|null $condition Optional; if set, rule runs only when the component condition matches
     * @return self
     */
    public function style(string $cssProperty, string $sourceKey, string $transform = 'string', ?string $default = null, array|string|null $condition = null): self
    {
        $rule = [
            'property' => $cssProperty,
            'source' => $sourceKey,
            'transform' => $transform,
        ];

        if ($default !== null) {
            $rule['default'] = $default;
        }

        if ($condition !== null) {
            $rule['condition'] = $condition;
        }

        $this->styleRules[] = $rule;

        return $this;
    }

    /**
     * Add a conditional class rule that applies classes when conditions match.
     * 
     * @param array|string|ConditionBuilder|null $condition Condition structure, property name, or ConditionBuilder instance
     * @param string|null $classes Classes to apply when condition is true (if null, returns WhenBuilder)
     * @return WhenBuilder|self
     */
    public function when($condition = null, ?string $classes = null): WhenBuilder|self
    {
        // If classes provided, use old API (backward compatible)
        if ($classes !== null) {
            // Handle ConditionBuilder instance
            if ($condition instanceof ConditionBuilder) {
                $condition = $condition->toArray();
            } elseif (is_string($condition)) {
                // Simple string: truthy check
                $condition = [
                    'key' => $condition,
                    'operator' => 'truthy',
                ];
            }
            // Array: use as-is (backward compatible)
            
            $this->classRules[] = [
                'condition' => $condition,
                'classes' => $classes,
            ];
            
            return $this;
        }
        
        // Return builder for fluent API
        return new WhenBuilder($this);
    }

    /**
     * Include a map from common config into this component's attributes.
     * This allows components to reference shared mappings without duplication.
     * 
     * @param string $commonKey Key in common config (e.g., 'minHeight')
     * @param string|null $as Attribute name to use (defaults to commonKey)
     * @param array|string|ConditionBuilder|null $condition Optional condition for conditional application
     * @return IncludeCommonBuilder|self
     */
    public function includeCommon(string $commonKey, ?string $as = null, $condition = null): IncludeCommonBuilder|self
    {
        $numArgs = func_num_args();
        
        // If 2+ args provided OR condition is explicitly provided, use old API (backward compatible)
        if ($numArgs >= 2 || ($numArgs === 3 && $condition !== null)) {
            // Old API: apply immediately
            $commonConfig = config("components.common.{$commonKey}", []);
            $attributeName = $as ?? $commonKey;
            
            if (!empty($commonConfig)) {
                if ($condition !== null) {
                    // Handle ConditionBuilder instance
                    if ($condition instanceof ConditionBuilder) {
                        $commonConfig['_condition'] = $condition->toArray();
                    } elseif (is_string($condition)) {
                        $commonConfig['_condition'] = ['key' => $condition, 'operator' => 'truthy'];
                    } else {
                        // Array: use as-is (backward compatible)
                        $commonConfig['_condition'] = $condition;
                    }
                }
                $this->attributes[$attributeName] = $commonConfig;
            }
            
            return $this;
        }
        
        // Single parameter: return builder for fluent API
        // For backward compatibility with old single-param calls that don't chain,
        // the builder will auto-apply on first method call or can be explicitly ended
        return new IncludeCommonBuilder($this, $commonKey);
    }

    public function toConfigArray(): array
    {
        $config = [
            'meta' => $this->meta,
        ];

        if ($this->baseClasses) {
            $config['base'] = $this->baseClasses;
        }

        if (!empty($this->attributes)) {
            $config['attributes'] = $this->attributes;
        }

        if (!empty($this->attributeMatrices)) {
            $config['attributeMatrices'] = $this->attributeMatrices;
        }

        if (!empty($this->dynamicAttributes)) {
            $config['dynamicAttributes'] = $this->dynamicAttributes;
        }

        if (!empty($this->structure)) {
            $builtStructure = [];
            foreach ($this->structure as $element) {
                $elementArray = $element->toConfigArray();
                $builtStructure[$element->key] = $elementArray;
            }
            $config['structure'] = $builtStructure;
        }

        if (!empty($this->styleRules)) {
            $config['styleRules'] = $this->styleRules;
        }

        if (!empty($this->classRules)) {
            $config['classRules'] = $this->classRules;
        }

        return $config;
    }
}
