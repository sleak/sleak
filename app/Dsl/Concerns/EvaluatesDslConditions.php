<?php

namespace App\Dsl\Concerns;

/**
 * DSL condition evaluation shared by {@see \App\Abstracts\BaseComponent} and
 * {@see \App\Dsl\ComponentStructureBuilder}.
 */
trait EvaluatesDslConditions
{
    /**
     * Resolve a property path (supports dot notation) for condition checks.
     *
     * @return mixed
     */
    abstract protected function resolveConditionValue(string $key);

    /**
     * Evaluate a condition structure.
     *
     * @param array|string $condition Condition structure or simple property name
     */
    protected function evaluateCondition($condition): bool
    {
        if (is_string($condition)) {
            $value = $this->resolveConditionValue($condition);

            return $value !== null && $value !== false && $value !== '';
        }

        if (!is_array($condition)) {
            return false;
        }

        $key = $condition['key'] ?? null;
        $operator = $condition['operator'] ?? 'truthy';
        $expectedValue = $condition['value'] ?? null;

        if (!$key) {
            return false;
        }

        $value = $this->resolveConditionValue($key);

        return match ($operator) {
            'truthy' => $value !== null && $value !== false && $value !== '',
            'equals', '==' => $value === $expectedValue,
            'notEquals', '!=' => $value !== $expectedValue,
            'any' => $this->evaluateAnyCondition($condition),
            'all' => $this->evaluateAllCondition($condition),
            default => false,
        };
    }

    /**
     * Evaluate "any" condition (at least one sub-condition must be true).
     */
    protected function evaluateAnyCondition(array $condition): bool
    {
        $conditions = $condition['conditions'] ?? [];

        foreach ($conditions as $subCondition) {
            if ($this->evaluateCondition($subCondition)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Evaluate "all" condition (all sub-conditions must be true).
     */
    protected function evaluateAllCondition(array $condition): bool
    {
        $conditions = $condition['conditions'] ?? [];

        foreach ($conditions as $subCondition) {
            if (!$this->evaluateCondition($subCondition)) {
                return false;
            }
        }

        return true;
    }
}
