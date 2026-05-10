<?php

namespace App\Dsl;

final class Element
{
    public string $key;
    public ?string $element = 'div';
    public bool $fragment = false;
    public ?string $classes = null;
    public array $classesMapping = [];
    public array $dynamicClasses = [];
    public array $attributes = [];
    public array $dynamicAttributes = [];
    public array $styleRules = [];
    public ?string $component = null;
    public array $componentMapping = [];
    public ?string $componentMappingKey = null;
    public ?string $componentClass = null;
    public array $componentProps = [];
    public ?string $propSlot = null;
    public bool $slot = false;
    public ?string $conditional = null;
    public ?array $richText = null;
    public array $children = [];

    public static function div(string $key): self
    {
        return new self($key, 'div');
    }

    public static function span(string $key): self
    {
        return new self($key, 'span');
    }

    public static function tag(string $tag, string $key): self
    {
        return new self($key, $tag);
    }

    public static function dynamic(string $key): self
    {
        $el = new self($key, 'div');
        $el->element = null; // Will be resolved dynamically
        return $el;
    }

    /**
     * Render as a "fragment" (no wrapper element). Useful for slots/icons without extra divs.
     */
    public static function fragment(string $key): self
    {
        $el = new self($key, 'div');
        $el->element = null;
        $el->fragment = true;
        return $el;
    }

    public static function slotElement(string $key = 'content'): self
    {
        $el = new self($key, 'div');
        $el->slot = true;
        return $el;
    }

    public function __construct(string $key, string $element = 'div')
    {
        $this->key = $key;
        $this->element = $element;
    }

    public function classes(string $classes): self
    {
        $this->classes = $classes;
        return $this;
    }

    /**
     * Define dynamic class mapping using fluent builder API.
     * Similar to Component::attribute() but for element-level classes.
     *
     * @param string $name The attribute name
     * @return ElementClassBuilder
     */
    public function attribute(string $name): ElementClassBuilder
    {
        return new ElementClassBuilder($this, $name);
    }

    public function mapClasses(string $attribute, array $map, ?string $default = null): self
    {
        if (!in_array($attribute, $this->classesMapping)) {
            $this->classesMapping[] = $attribute;
        }
        
        $this->dynamicClasses[$attribute] = $map;
        
        if ($default !== null) {
            $this->dynamicClasses[$attribute]['default'] = $default;
        }
        
        return $this;
    }

    /**
     * Add dark mode class mapping helper.
     * Adds the specified class when the attribute is true, empty string when false.
     *
     * @param string $attribute The attribute name (default: 'dark')
     * @param string $class The class to add when attribute is true (default: 'dark')
     * @return self
     */
    public function dark(string $attribute = 'dark', string $class = 'dark'): self
    {
        return $this->mapClasses($attribute, [
            true => $class,
            false => '',
        ]);
    }

    public function attrs(array $attributes): self
    {
        $this->attributes = array_merge($this->attributes, $attributes);
        return $this;
    }

    /**
     * Map a component property (dot paths supported) onto a DOM attribute.
     */
    public function mapAttribute(string $attrName, string $sourceKey, string $transform = 'string'): self
    {
        $this->dynamicAttributes[$attrName] = [
            'source' => $sourceKey,
            'transform' => $transform,
        ];

        return $this;
    }

    /**
     * Add a style rule that builds inline CSS from component properties.
     *
     * @param string $cssProperty CSS property (e.g. 'height', 'background-image')
     * @param string $sourceKey Component property name (supports dot notation)
     * @param string $transform Transform type: 'string', 'imageUrl', 'cssUrl'
     * @param string|null $default Default value if source is empty
     * @param array|string|null $condition Optional; if set, rule runs only when the condition matches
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

    public function mapComponent(string $attribute, array $map): self
    {
        $this->componentMapping = $map;
        $this->componentMappingKey = $attribute;
        return $this;
    }

    public function component(string $componentName): ComponentReferenceBuilder
    {
        return new ComponentReferenceBuilder($this, $componentName);
    }

    public function componentClass(string $classes): self
    {
        $this->componentClass = $classes;
        return $this;
    }

    /**
     * Map this element to a named slot/prop (Blade slot on PHP, React prop on JS).
     * Implicitly conditional: the element is skipped if the slot/prop is not provided.
     */
    public function propSlot(string $name): self
    {
        $this->propSlot = $name;
        return $this;
    }

    public function slot(): self
    {
        $this->slot = true;
        return $this;
    }

    /**
     * Render this element without a wrapper element.
     */
    public function withoutWrapper(bool $enabled = true): self
    {
        $this->fragment = $enabled;
        $this->element = $enabled ? null : ($this->element ?? 'div');
        return $this;
    }

    public function conditional(string $propertyName): self
    {
        $this->conditional = $propertyName;
        return $this;
    }

    public function richText(string $attribute, ?string $placeholder = null, array $allowedFormats = []): self
    {
        $this->richText = [
            'attribute' => $attribute,
            'placeholder' => $placeholder,
            'allowedFormats' => $allowedFormats,
        ];
        return $this;
    }

    public function children(Element ...$children): self
    {
        $this->children = $children;
        return $this;
    }

    public function toConfigArray(): array
    {
        $config = [];

        if ($this->element !== null) {
            $config['element'] = $this->element;
        }

        if ($this->fragment) {
            $config['fragment'] = true;
        }

        if ($this->classes !== null) {
            $config['classes'] = $this->classes;
        }

        if (!empty($this->classesMapping)) {
            $config['classesMapping'] = $this->classesMapping;
        }

        if (!empty($this->dynamicClasses)) {
            $config['dynamicClasses'] = $this->dynamicClasses;
        }

        if (!empty($this->attributes)) {
            $config['attributes'] = $this->attributes;
        }

        if (!empty($this->dynamicAttributes)) {
            $config['dynamicAttributes'] = $this->dynamicAttributes;
        }

        if (!empty($this->styleRules)) {
            $config['styleRules'] = $this->styleRules;
        }

        if ($this->component !== null) {
            $config['component'] = $this->component;
        }

        if (!empty($this->componentMapping)) {
            $config['componentMapping'] = $this->componentMapping;
        }

        if ($this->componentMappingKey !== null) {
            $config['componentMappingKey'] = $this->componentMappingKey;
        }

        if ($this->componentClass !== null) {
            $config['componentClass'] = $this->componentClass;
        }

        if (!empty($this->componentProps)) {
            $config['componentProps'] = $this->componentProps;
        }

        if ($this->propSlot !== null) {
            $config['propSlot'] = $this->propSlot;
        }

        if ($this->slot) {
            $config['slot'] = true;
        }

        if ($this->conditional !== null) {
            $config['conditional'] = $this->conditional;
        }

        if ($this->richText !== null) {
            $config['richText'] = $this->richText;
        }

        if (!empty($this->children)) {
            $config['children'] = [];
            foreach ($this->children as $child) {
                $config['children'][$child->key] = $child->toConfigArray();
            }
        }

        return $config;
    }
}
