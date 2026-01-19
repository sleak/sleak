<?php

namespace App\Utilities\Dsl;

final class MatrixBuilder
{
    private array $keys;
    private array $map = [];
    private ?string $currentFirstKey = null;
    private Component $component;
    
    public function __construct(Component $component, array $keys)
    {
        $this->component = $component;
        $this->keys = $keys;
    }
    
    /**
     * Set the first attribute value (e.g., themeColor = 'viola').
     *
     * @param string|bool $value The first attribute value
     * @return self
     */
    public function when(string|bool $value): self
    {
        $key = is_bool($value) ? ($value ? 'true' : 'false') : $value;
        $this->currentFirstKey = $key;
        if (!isset($this->map[$this->currentFirstKey])) {
            $this->map[$this->currentFirstKey] = [];
        }
        return $this;
    }
    
    /**
     * Set the second attribute value and classes (e.g., themeType = 'solid' with classes).
     *
     * @param string|bool $value The second attribute value
     * @param string $classes The classes to apply for this combination
     * @return self
     */
    public function and(string|bool $value, string $classes): self
    {
        if ($this->currentFirstKey === null) {
            throw new \RuntimeException('Must call when() before and()');
        }
        
        $secondKey = is_bool($value) ? ($value ? 'true' : 'false') : $value;
        $this->map[$this->currentFirstKey][$secondKey] = $classes;
        return $this;
    }
    
    /**
     * Complete the matrix and return to Component.
     *
     * @return Component
     */
    public function end(): Component
    {
        $this->component->attributeMatrices[] = [
            'keys' => $this->keys,
            'map' => $this->map,
        ];
        return $this->component;
    }
}

