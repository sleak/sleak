<?php

namespace App\Styleguide;

use ReflectionClass;
use Sleak\Parity\Support\ComponentReflector;

class Props
{
    /**
     * @param  class-string  $class
     * @return list<array{name: string, type: string, default: mixed, required: bool, description: string, values: list<string>}>
     */
    public static function for(string $class): array
    {
        if (! class_exists($class)) {
            return [];
        }

        $values = self::matchValues($class);
        $props = [];

        foreach (ComponentReflector::constructorProps($class) as $prop) {
            if ($prop['name'] === 'isInteractive') {
                continue;
            }

            $prop['description'] = self::description($class, $prop['name']);
            $prop['values'] = array_keys($values[$prop['name']] ?? []);
            $props[] = $prop;
        }

        return $props;
    }

    /**
     * @param  class-string  $class
     * @return array<string, array<string, true>>
     */
    protected static function matchValues(string $class): array
    {
        if (! method_exists($class, 'compose')) {
            return [];
        }

        $values = [];
        self::walk(call_user_func([$class, 'compose']), $values);

        return $values;
    }

    /**
     * @param  array<string, mixed>  $schema
     * @param  array<string, array<string, true>>  $values
     */
    protected static function walk(array $schema, array &$values): void
    {
        foreach ($schema['matches'] ?? [] as $match) {
            if (! is_array($match)) {
                continue;
            }

            $props = $match['props'] ?? [];

            foreach ($match['cases'] ?? [] as $case) {
                foreach ($props as $index => $prop) {
                    $value = $case['values'][$index] ?? null;

                    if (! is_string($prop) || ! is_string($value) || $value === '') {
                        continue;
                    }

                    $values[$prop][$value] = true;
                }
            }
        }

        foreach ($schema['children'] ?? [] as $child) {
            if (is_array($child)) {
                self::walk($child, $values);
            }
        }
    }

    /**
     * @param  class-string  $class
     */
    protected static function description(string $class, string $name): string
    {
        if (! (new ReflectionClass($class))->hasProperty($name)) {
            return '';
        }

        $property = (new ReflectionClass($class))->getProperty($name);
        $comment = $property->getDocComment() ?: '';
        $lines = preg_split('/\R/', $comment) ?: [];
        $text = [];

        foreach ($lines as $line) {
            $line = trim($line, " \t/*");

            if ($line === '' || str_starts_with($line, '@')) {
                continue;
            }

            $text[] = $line;
        }

        return implode(' ', $text);
    }
}
