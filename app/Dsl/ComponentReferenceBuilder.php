<?php

namespace App\Dsl;

class ComponentReferenceBuilder
{
    private Element $element;
    private string $componentName;
    private array $mapping = [];
    private ?string $mappingKey = null;
    private ?string $class = null;
    private array $props = [];

    public function __construct(Element $element, string $componentName)
    {
        $this->element = $element;
        $this->componentName = $componentName;
    }

    /**
     * Map an attribute value to the component's slot content.
     * e.g. ->map('type', ['info' => 'far-circle-info', ...])
     */
    public function map(string $attribute, array $map): self
    {
        $this->mappingKey = $attribute;
        $this->mapping = $map;
        return $this;
    }

    /**
     * Classes to pass to the rendered component.
     */
    public function class(string $classes): self
    {
        $this->class = $classes;
        return $this;
    }

    /**
     * Static props to pass to the component.
     */
    public function prop(string $name, mixed $value): self
    {
        $this->props[$name] = $value;
        return $this;
    }

    /**
     * Finalize and return to the parent Element.
     */
    public function end(): Element
    {
        $this->element->component = $this->componentName;
        $this->element->componentMapping = $this->mapping;
        $this->element->componentMappingKey = $this->mappingKey;
        $this->element->componentClass = $this->class;
        $this->element->componentProps = $this->props;
        return $this->element;
    }
}
