<?php

namespace App\Utilities\Dsl;

final class ConditionBuilder
{
    private string $key;
    private string $operator;
    private mixed $value;
    
    public function __construct(string $key, string $operator, mixed $value = null)
    {
        $this->key = $key;
        $this->operator = $this->normalizeOperator($operator);
        $this->value = $value;
    }
    
    /**
     * Normalize operator from short form to long form.
     *
     * @param string $operator
     * @return string
     */
    private function normalizeOperator(string $operator): string
    {
        return match ($operator) {
            '==', 'equals' => 'equals',
            '!=', 'notEquals' => 'notEquals',
            'truthy' => 'truthy',
            'any' => 'any',
            'all' => 'all',
            default => $operator, // Support custom operators
        };
    }
    
    /**
     * Convert to array format expected by the system.
     *
     * @return array
     */
    public function toArray(): array
    {
        $condition = [
            'key' => $this->key,
            'operator' => $this->operator,
        ];
        
        if ($this->value !== null) {
            $condition['value'] = $this->value;
        }
        
        return $condition;
    }
    
    /**
     * Static factory method for cleaner syntax.
     *
     * @param string $key
     * @param string $operator
     * @param mixed $value
     * @return self
     */
    public static function make(string $key, string $operator, mixed $value = null): self
    {
        return new self($key, $operator, $value);
    }
}

