<?php

namespace App\Utilities\Dsl;

final class WhenBuilder
{
    private Component $component;
    private ?ConditionBuilder $condition = null;
    
    public function __construct(Component $component)
    {
        $this->component = $component;
    }
    
    /**
     * Add a conditional application rule.
     *
     * @param string $key The property key to check
     * @param string $operator The operator ('==', '!=', 'truthy', 'equals', 'notEquals')
     * @param mixed $value Optional value for comparison
     * @return self
     */
    public function conditional(string $key, string $operator, mixed $value = null): self
    {
        $this->condition = new ConditionBuilder($key, $operator, $value);
        return $this;
    }
    
    /**
     * Apply classes when condition is met.
     *
     * @param string $classes The classes to apply
     * @return Component
     */
    public function then(string $classes): Component
    {
        if ($this->condition === null) {
            throw new \RuntimeException('Must call conditional() before then()');
        }
        
        $this->component->classRules[] = [
            'condition' => $this->condition->toArray(),
            'classes' => $classes,
        ];
        
        return $this->component;
    }
}

