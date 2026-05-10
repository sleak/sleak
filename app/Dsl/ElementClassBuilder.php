<?php

namespace App\Dsl;

final class ElementClassBuilder
{
    private Element $element;
    private string $attributeName;
    private array $variants = [];
    private ?string $default = null;
    private ?array $condition = null;
    private bool $passThrough = false;
    
    public function __construct(Element $element, string $attributeName)
    {
        $this->element = $element;
        $this->attributeName = $attributeName;
    }
    
    /**
     * Add a variant mapping (value => classes).
     *
     * @param string $value The attribute value
     * @param string $classes The classes to apply for this value
     * @return self
     */
    public function variant(string $value, string $classes): self
    {
        $this->variants[$value] = $classes;
        
        return $this;
    }
    
    /**
     * Add pass-through variants where value equals class name.
     *
     * @param string ...$values The values to add as pass-through variants
     * @return self
     */
    public function values(string ...$values): self
    {
        foreach ($values as $value) {
            $this->variants[$value] = $value; // Pass-through
        }

        return $this;
    }
    
    /**
     * Set default classes when attribute value doesn't match.
     *
     * @param string $classes The default classes to apply
     * @return self
     */
    public function default(string $classes): self
    {
        $this->default = $classes;

        return $this;
    }

    /**
     * Use the attribute value as literal class string(s) (no variant map).
     */
    public function passThrough(): self
    {
        $this->passThrough = true;

        return $this;
    }
    
    /**
     * Add a conditional application rule using fluent syntax.
     *
     * @param string $key The property key to check
     * @param string $operator The operator ('==', '!=', 'truthy', 'equals', 'notEquals')
     * @param mixed $value Optional value for comparison
     * @return self
     */
    public function conditional(string $key, string $operator, mixed $value = null): self
    {
        $this->condition = (new ConditionBuilder($key, $operator, $value))->toArray();

        return $this;
    }
    
    /**
     * Complete the attribute definition and return to Element.
     *
     * @return Element
     */
    public function end(): Element
    {
        $map = $this->variants;
        
        if ($this->default !== null) {
            $map['default'] = $this->default;
        }

        if ($this->passThrough) {
            $map['_passThrough'] = true;
        }
        
        if ($this->condition !== null) {
            $map['_condition'] = $this->condition;
        }
        
        // Apply to element
        if (!in_array($this->attributeName, $this->element->classesMapping)) {
            $this->element->classesMapping[] = $this->attributeName;
        }
        
        $this->element->dynamicClasses[$this->attributeName] = $map;
        
        return $this->element;
    }
}
