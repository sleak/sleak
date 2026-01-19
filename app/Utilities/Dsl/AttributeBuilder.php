<?php

namespace App\Utilities\Dsl;

final class AttributeBuilder
{
    private string $name;
    private array $variants = [];
    private ?array $condition = null;
    private Component $component;
    
    public function __construct(Component $component, string $name)
    {
        $this->component = $component;
        $this->name = $name;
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
     * Add a conditional application rule.
     * 
     * @param array|string|ConditionBuilder $key Condition structure, property name, ConditionBuilder, or key for comparison
     * @param mixed $value Optional value for comparison (creates 'notEquals' condition)
     * @return self
     */
    public function when($key, $value = null): self
    {
        // Handle ConditionBuilder instance
        if ($key instanceof ConditionBuilder) {
            $this->condition = $key->toArray();
            return $this;
        }
        
        // If two arguments provided, create a condition structure
        if ($value !== null) {
            $this->condition = [
                'key' => $key,
                'operator' => 'notEquals',
                'value' => $value,
            ];
        } elseif (is_string($key)) {
            // Simple string: truthy check
            $this->condition = [
                'key' => $key,
                'operator' => 'truthy',
            ];
        } else {
            // Array: use as-is
            $this->condition = $key;
        }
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
     * Complete the attribute definition and return to Component.
     *
     * @return Component
     */
    public function end(): Component
    {
        $map = $this->variants;
        if ($this->condition !== null) {
            $map['_condition'] = $this->condition;
        }
        
        $this->component->attributes[$this->name] = $map;
        return $this->component;
    }
}

