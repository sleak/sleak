<?php

namespace App\Utilities\Dsl;

final class IncludeCommonBuilder
{
    private Component $component;
    private string $commonKey;
    private ?string $as = null;
    private ?ConditionBuilder $condition = null;
    private bool $applied = false;
    
    public function __construct(Component $component, string $commonKey)
    {
        $this->component = $component;
        $this->commonKey = $commonKey;
    }
    
    /**
     * Auto-apply for backward compatibility when no chaining occurs.
     * This allows old single-param calls to work without ->end()
     */
    public function __call(string $name, array $arguments)
    {
        // If method doesn't exist and we haven't applied yet, apply now for backward compatibility
        if (!$this->applied && !method_exists($this, $name)) {
            $this->applyNow();
        }
        
        // Forward to Component for chaining
        return $this->component->{$name}(...$arguments);
    }
    
    /**
     * Apply immediately (for backward compatibility).
     */
    private function applyNow(): void
    {
        if ($this->applied) {
            return;
        }
        
        $commonConfig = config("components.common.{$this->commonKey}", []);
        $attributeName = $this->as ?? $this->commonKey;
        
        if (!empty($commonConfig)) {
            if ($this->condition !== null) {
                $commonConfig['_condition'] = $this->condition->toArray();
            }
            $this->component->attributes[$attributeName] = $commonConfig;
        }
        
        $this->applied = true;
    }
    
    /**
     * Set the attribute name to use (defaults to commonKey).
     *
     * @param string $attributeName
     * @return self
     */
    public function as(string $attributeName): self
    {
        $this->as = $attributeName;
        return $this;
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
     * Complete the includeCommon definition and return to Component.
     *
     * @return Component
     */
    public function end(): Component
    {
        if (!$this->applied) {
            $this->applyNow();
        }
        
        return $this->component;
    }
}

