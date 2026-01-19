<?php

namespace App\Utilities\Dsl;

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
    public ?string $component = null;
    public array $componentMapping = [];
    public ?string $componentMappingKey = null;
    public ?string $componentClass = null;
    public bool $slot = false;
    public ?string $conditional = null;
    public ?array $richText = null;
    public array $children = [];

    public static function div(string $key): self
    {
        return new self($key, 'div');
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

    public function mapAttr(string $attrName, string $sourceKey, string $transform = 'string'): self
    {
        $this->dynamicAttributes[$attrName] = [
            'source' => $sourceKey,
            'transform' => $transform,
        ];
        return $this;
    }

    public function mapComponent(string $attribute, array $map): self
    {
        $this->componentMapping = $map;
        $this->componentMappingKey = $attribute;
        return $this;
    }

    public function component(string $componentName): self
    {
        $this->component = $componentName;
        return $this;
    }

    public function componentClass(string $classes): self
    {
        $this->componentClass = $classes;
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

