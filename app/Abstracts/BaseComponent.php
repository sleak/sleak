<?php

namespace App\Abstracts;

use Roots\Acorn\View\Component;
use App\Integrations\FocalPointPicker\FocalPoint;
use App\Utilities\ClassFactory;
use App\Utilities\AttributeFactory;
use App\Utilities\InlineStyleFactory;
use App\Dsl\ComponentStructureBuilder;
use App\Utilities\General;

use function App\getImageSrcFromId;

/**
 * Base Blade component with config-driven attributes/structure.
 *
 * Not all child components declare these properties, but many do. We annotate
 * them to keep static analyzers happy when we guard access with property_exists().
 *
 * @property string|null $element
 * @property string|null $class
 */
abstract class BaseComponent extends Component
{
    /**
     * Component name (auto-detected from class name).
     *
     * @var string
     */
    public $name;

    /**
     * The component computed html attributes.
     *
     * @var array
     */
    public $attr = [];

    /**
     * The component config.
     *
     * @var array
     */
    protected $config;

    /**
     * The common config.
     *
     * @var array
     */
    protected $commonConfig;

    /**
     * The component structure.
     *
     * @var array
     */
    public $structure = [];

    /**
     * The slot element key.
     *
     * @var string|null
     */
    public $slotElement;

    /**
     * The structure builder instance.
     *
     * @var ComponentStructureBuilder|null
     */
    protected $structureBuilder;

    /**
     * Compose component config (DSL configuration).
     * Override this method in child classes to define config inline.
     * 
     * @return array|null Component config array or null to use config file
     */
    public static function compose(): ?array
    {
        return null; // Default: use config file
    }

    /**
     * Register this component's config via the filter.
     * This allows the config to be collected for Gutenberg.
     *
     * @return void
     */
    protected function registerConfig(): void
    {
        if (!function_exists('add_filter')) {
            return;
        }
        
        // Add this component's config to the filter
        add_filter('sleak/component_configs', function ($configs) {
            $configs[$this->name] = $this->config;
            return $configs;
        });
    }

    /**
     * Get class name from file path.
     *
     * @param \SplFileInfo $file
     * @return string|null
     */
    protected static function getClassNameFromFile($file): ?string
    {
        $relativePath = str_replace(
            [app_path(), DIRECTORY_SEPARATOR, '.php'],
            ['', '\\', ''],
            $file->getPathname()
        );
        
        $namespace = app()->getNamespace();
        return $namespace . trim($relativePath, '\\');
    }

    /**
     * Get component name from class name (static version).
     *
     * @param string $className
     * @return string
     */
    protected static function getComponentNameFromClass(string $className): string
    {
        $basename = class_basename($className);
        return strtolower(preg_replace('/(?<!^)[A-Z]/', '-$0', $basename));
    }

    /**
     * Create the component instance.
     */
    public function __construct(...$args)
    {
        // Auto-detect component name from class name
        $this->name = $this->getComponentName();
        
        // Check for class-based config first, then fall back to config file
        $classConfig = static::compose();
        if ($classConfig !== null) {
            $this->config = $classConfig;
        } else {
            $this->config = config("components.{$this->name}", []);
        }
        
        // Register this component's config via filter (for Gutenberg)
        if (!empty($this->config)) {
            $this->registerConfig();
        }
        
        $this->commonConfig = config('components.common', []);

        // Call child constructor logic first (may set element based on level, link, etc.)
        $this->initialize(...$args);

        // Set default element from config ONLY if element is still null
        if (property_exists($this, 'element') && isset($this->config['meta']['element'])) {
            if ($this->element === null) {
                /** @phpstan-ignore-next-line */
                $this->element = $this->config['meta']['element'];
            }
        }
        
        // Build structure from config (if structure exists and not already built by child)
        if (empty($this->structure) && !empty($this->config['structure'])) {
            $this->buildStructure();
        }
        
        // Build attributes if not already built
        if (empty($this->attr)) {
            $this->attr = $this->buildAttributes();
        }
    }

    /**
     * Initialize the component (called after config loading).
     * Override this in child classes to add custom initialization.
     *
     * @param mixed ...$args
     * @return void
     */
    protected function initialize(...$args)
    {
        // Handle automatic link normalization and element switching if configured
        if (isset($this->config['meta']['link']) && is_array($this->config['meta']['link'])) {
            $linkConfig = $this->config['meta']['link'];
            $linkProperty = $linkConfig['property'] ?? 'link';
            $switchTo = $linkConfig['switchTo'] ?? 'a';
            
            // Check if the link property exists on this component
            if (property_exists($this, $linkProperty)) {
                // Normalize link
                if (gettype($this->{$linkProperty}) === 'string') {
                    $this->{$linkProperty} = General::buildLink($this->{$linkProperty});
                } else {
                    $this->{$linkProperty} = (object) ($this->{$linkProperty} ?: []);
                }
                
                // Back-compat: normalize possible `url` key into `href`
                /** @var object $link */
                $link = $this->{$linkProperty};
                if (empty($link->href) && !empty($link->url)) {
                    $link->href = $link->url;
                }
                
                // Always switch to <a> if link exists (regardless of explicit element prop)
                if (!empty($link->href) || !empty($link->url)) {
                    $this->element = $switchTo;
                }
            }
        }
    }

    /**
     * Build structure from config.
     * Override getStructureAttributes() in child classes to customize.
     *
     * @return void
     */
    protected function buildStructure(): void
    {
        $this->structureBuilder = new ComponentStructureBuilder(
            $this->name,
            $this->getStructureAttributes(),
            $this->config // Pass the config directly instead of loading from file
        );
        
        $this->structure = $this->structureBuilder->getStructure();
        $this->slotElement = $this->structureBuilder->getSlotElement();
    }

    /**
     * Get attributes to pass to ComponentStructureBuilder.
     * Override in child classes to customize which attributes affect structure.
     *
     * @return array
     */
    protected function getStructureAttributes(): array
    {
        // By default, collect all public properties (excluding system ones)
        $attributes = [];
        $reflection = new \ReflectionClass($this);
        
        foreach ($reflection->getProperties(\ReflectionProperty::IS_PUBLIC) as $property) {
            $name = $property->getName();
            
            // Skip system properties
            if (in_array($name, ['name', 'attr', 'structure', 'slotElement', 'componentName', 'attributes'])) {
                continue;
            }
            
            $attributes[$name] = $this->{$name};
        }
        
        return $attributes;
    }

    /**
     * Check if a structure element should be rendered.
     *
     * @param string $key
     * @param array|null $structure Optional structure to check (for nested elements)
     * @return bool
     */
    public function shouldRenderElement(string $key, ?array $structure = null): bool
    {
        if ($this->structureBuilder) {
            return $this->structureBuilder->shouldRenderElement($key, $structure);
        }
        
        return true;
    }

    /**
     * Get component name from class name.
     * Converts PascalCase to kebab-case (e.g., Alert -> alert, ButtonGroup -> button-group).
     *
     * @return string
     */
    protected function getComponentName(): string
    {
        $className = class_basename(static::class);
        
        // Convert PascalCase to kebab-case
        return strtolower(preg_replace('/(?<!^)[A-Z]/', '-$0', $className));
    }

    /**
     * One attribute name may hold a single map or stacked maps under "_layers" (multiple ->attribute() chains).
     *
     * @param  mixed  $attributeConfig
     * @return list<array<string, mixed>>
     */
    protected function expandAttributeConfigLayers($attributeConfig): array
    {
        if (!is_array($attributeConfig)) {
            return [];
        }

        if (isset($attributeConfig['_layers']) && is_array($attributeConfig['_layers'])) {
            return array_values($attributeConfig['_layers']);
        }

        return [$attributeConfig];
    }

    /**
     * Build component attributes.
     * Override this in child classes for custom attribute building.
     *
     * @return array
     */
    protected function buildAttributes(): array
    {
        $classes = new ClassFactory();

        // Base classes
        if (isset($this->config['base'])) {
            $classes->apply($this->config['base']);
        }

        // Loop through attribute mappings defined in config
        if (isset($this->config['attributes']) && is_array($this->config['attributes'])) {
            foreach ($this->config['attributes'] as $attrName => $attributeConfig) {
                foreach ($this->expandAttributeConfigLayers($attributeConfig) as $layer) {
                    if (!is_array($layer)) {
                        continue;
                    }

                    $condition = $layer['_condition'] ?? null;
                    $mapping = array_diff_key($layer, ['_condition' => true]);

                    if ($condition && !$this->evaluateCondition($condition)) {
                        continue;
                    }

                    // Handle responsive attributes (with base/sm/md/lg/xl/responsive structure)
                    if (isset($mapping['base']) && isset($mapping['responsive'])) {
                        // Base value
                        if (property_exists($this, $attrName)) {
                            /** @phpstan-ignore-next-line */
                            $value = $this->{$attrName};
                            if ($value !== null && $value !== false && $value !== '' && isset($mapping['base'][$value])) {
                                $classes->apply($mapping['base'][$value]);
                            }
                        }

                        // Responsive values
                        foreach ($mapping['responsive'] as $prop => $breakpoint) {
                            if (property_exists($this, $prop)) {
                                /** @phpstan-ignore-next-line */
                                $value = $this->{$prop};
                                if ($value !== null && $value !== false && $value !== '' && isset($mapping[$breakpoint][$value])) {
                                    $classes->apply($mapping[$breakpoint][$value]);
                                }
                            }
                        }

                        continue;
                    }

                    // Regular attribute mapping
                    if (property_exists($this, $attrName)) {
                        /** @phpstan-ignore-next-line */
                        $value = $this->{$attrName};

                        if ($value === null) {
                            continue;
                        }

                        $lookupValue = is_bool($value) ? ($value ? 'true' : 'false') : $value;

                        if (isset($mapping[$lookupValue])) {
                            $classes->apply($mapping[$lookupValue]);
                        }
                    }
                }
            }
        }

        // Handle attribute matrices (e.g., themeColor x themeType)
        if (isset($this->config['attributeMatrices']) && is_array($this->config['attributeMatrices'])) {
            foreach ($this->config['attributeMatrices'] as $matrix) {
                $matrixCondition = $matrix['_condition'] ?? null;
                if ($matrixCondition && !$this->evaluateCondition($matrixCondition)) {
                    continue;
                }

                $keys = $matrix['keys'] ?? [];
                $map = $matrix['map'] ?? [];

                if (empty($keys) || empty($map)) {
                    continue;
                }
                
                // Get values for all keys
                $values = [];
                foreach ($keys as $key) {
                    if (property_exists($this, $key)) {
                        /** @phpstan-ignore-next-line */
                        $rawValue = $this->{$key} ?? null;
                        // Convert boolean to string for matrix lookup
                        $values[] = is_bool($rawValue) ? ($rawValue ? 'true' : 'false') : $rawValue;
                    } else {
                        $values[] = null;
                    }
                }
                
                // Lookup in matrix: first key -> second key -> classes
                $current = $map;
                $found = true;
                
                foreach ($values as $value) {
                    if ($value === null || $value === false || $value === '') {
                        // Try default for this dimension
                        if (isset($current['default']) && is_string($current['default'])) {
                            $classes->apply($current['default']);
                            $found = false;
                            break;
                        }
                        if (isset($current['default']) && is_array($current['default'])) {
                            $current = $current['default'];
                            continue;
                        }
                        $found = false;
                        break;
                    }
                    
                    if (isset($current[$value]) && is_array($current[$value])) {
                        $current = $current[$value];
                    } elseif (isset($current[$value]) && is_string($current[$value])) {
                        // Found final class string
                        $classes->apply($current[$value]);
                        $found = false;
                        break;
                    } else {
                        // Try default
                        if (isset($current['default']) && is_string($current['default'])) {
                            $classes->apply($current['default']);
                        } elseif (isset($current['default']) && is_array($current['default'])) {
                            $current = $current['default'];
                            continue;
                        }
                        $found = false;
                        break;
                    }
                }
                
                // If we still have a string at the end, apply it
                if ($found && is_string($current)) {
                    $classes->apply($current);
                }
            }
        }

        // Apply conditional class rules
        if (isset($this->config['classRules']) && is_array($this->config['classRules'])) {
            foreach ($this->config['classRules'] as $rule) {
                $condition = $rule['condition'] ?? null;
                $ruleClasses = $rule['classes'] ?? '';
                
                if ($condition && $ruleClasses && $this->evaluateCondition($condition)) {
                    $classes->apply($ruleClasses);
                }
            }
        }

        // Custom class if provided (check if property exists on child class)
        if (property_exists($this, 'class')) {
            /** @phpstan-ignore-next-line */
            $customClass = $this->class;
            if ($customClass) {
                $classes->add($customClass);
            }
        }

        $attr = new AttributeFactory();
        $attr->add('class', $classes->get());
        
        // Build inline styles from styleRules
        $styles = new InlineStyleFactory();
        if (isset($this->config['styleRules']) && is_array($this->config['styleRules'])) {
            foreach ($this->config['styleRules'] as $rule) {
                $cssProperty = $rule['property'] ?? null;
                $sourceKey = $rule['source'] ?? null;
                $transform = $rule['transform'] ?? 'string';
                $default = $rule['default'] ?? null;
                
                if (!$cssProperty || !$sourceKey) {
                    continue;
                }
                
                $value = $this->getNestedValue($sourceKey);
                
                // Use default if value is empty
                if (($value === null || $value === false || $value === '') && $default !== null) {
                    $value = $default;
                }
                
                if ($value === null || $value === false || $value === '') {
                    continue;
                }
                
                // Apply transform
                $transformedValue = $this->transformStyleValue($value, $transform, $cssProperty);
                
                if ($transformedValue !== null && $transformedValue !== '') {
                    $styles->add($cssProperty, $transformedValue);
                }
            }
        }
        
        // Add style attribute if styles were built
        $styleString = $styles->get();
        
        // Merge custom style if provided (check if property exists on child class)
        if (property_exists($this, 'style')) {
            /** @phpstan-ignore-next-line */
            $customStyle = $this->style ?? null;
            if ($customStyle) {
                if ($styleString) {
                    $styleString = $styleString . ' ' . $customStyle;
                } else {
                    $styleString = $customStyle;
                }
            }
        }
        
        if ($styleString) {
            $attr->add('style', $styleString);
        }

        // Add component name attribute
        if ($this->name) {
            $attr->add('data-component', $this->name);
        }

        // Handle component-level dynamic attributes
        if (isset($this->config['dynamicAttributes']) && is_array($this->config['dynamicAttributes'])) {
            foreach ($this->config['dynamicAttributes'] as $attrName => $attrConfig) {
                // Handle attribute removal rules
                if ($attrName === '_remove' && is_array($attrConfig)) {
                    foreach ($attrConfig as $removeRule) {
                        $removeAttr = $removeRule['attribute'] ?? null;
                        $whenCondition = $removeRule['when'] ?? null;
                        
                        if ($removeAttr && $whenCondition) {
                            // Check if condition is truthy (supports dot notation like 'link.href')
                            $value = $this->getNestedValue($whenCondition);
                            if ($value !== null && $value !== false && $value !== '') {
                                $attr->remove($removeAttr);
                            }
                        }
                    }
                    continue;
                }
                
                // Handle regular dynamic attributes
                $sourceKey = $attrConfig['source'] ?? null;
                $transform = $attrConfig['transform'] ?? 'string';
                $staticValue = $attrConfig['value'] ?? null;
                
                // If static value is provided, use it when source is truthy
                if ($staticValue !== null && $sourceKey !== null) {
                    $value = $this->getNestedValue($sourceKey);
                    if ($value !== null && $value !== false && $value !== '') {
                        $attr->add($attrName, $staticValue);
                    }
                    continue;
                }
                
                if ($sourceKey === null) {
                    continue;
                }
                
                // Get value (supports dot notation like 'link.href')
                $value = $this->getNestedValue($sourceKey);
                
                if ($value === null || $value === false) {
                    continue;
                }
                
                // Apply transform
                $transformedValue = $this->transformAttributeValue($value, $transform);
                
                if ($transformedValue !== null) {
                    $attr->add($attrName, $transformedValue);
                }
            }
        }

        return $attr->toArray();
    }

    /**
     * Get nested value from component properties (supports dot notation like 'link.href').
     *
     * @param string $key
     * @return mixed
     */
    protected function getNestedValue(string $key)
    {
        $parts = explode('.', $key);
        $value = $this;
        
        foreach ($parts as $part) {
            if (is_object($value) && property_exists($value, $part)) {
                /** @phpstan-ignore-next-line */
                $value = $value->{$part};
            } elseif (is_array($value) && isset($value[$part])) {
                $value = $value[$part];
            } else {
                return null;
            }
        }
        
        return $value;
    }

    /**
     * Transform attribute value based on transform type.
     *
     * @param mixed $value
     * @param string $transform
     * @return mixed
     */
    protected function transformAttributeValue($value, string $transform)
    {
        return match ($transform) {
            'boolToString' => $value ? 'true' : 'false',
            'bool' => (bool) $value,
            'string' => (string) $value,
            'truthy' => $value ? 'true' : null,
            default => $value,
        };
    }

    /**
     * Transform style value based on transform type.
     *
     * @param mixed $value
     * @param string $transform
     * @param string $cssProperty
     * @return string|null
     */
    protected function transformStyleValue($value, string $transform, string $cssProperty): ?string
    {
        return match ($transform) {
            'imageUrl' => $this->transformImageUrl($value),
            'cssUrl' => $this->transformCssUrl($value),
            'focalPoint' => $this->transformFocalPoint($value),
            'string' => (string) $value,
            default => (string) $value,
        };
    }

    /**
     * Transform focal point: numeric attachment ID to CSS position, or pass through string.
     *
     * @param mixed $value Attachment ID (numeric) or CSS string (e.g. "50% 10%", "center")
     * @return string|null
     */
    protected function transformFocalPoint($value): ?string
    {
        if (is_numeric($value)) {
            return FocalPoint::getCssPosition((int) $value);
        }

        if (is_string($value) && $value !== '') {
            return $value;
        }

        return null;
    }

    /**
     * Transform image ID or URL to full URL.
     *
     * @param mixed $value Image ID (numeric) or URL (string)
     * @return string|null
     */
    protected function transformImageUrl($value): ?string
    {
        if (is_numeric($value)) {
            return getImageSrcFromId((int) $value, 'full');
        }
        
        if (is_string($value) && !empty($value)) {
            return esc_url($value);
        }
        
        return null;
    }

    /**
     * Wrap value in CSS url() function.
     *
     * @param string $value
     * @return string
     */
    protected function transformCssUrl(string $value): string
    {
        // Remove existing url() wrapper if present
        $value = preg_replace('/^url\(|\)$/i', '', $value);

        return "url({$value})";
    }

    /**
     * Evaluate a condition structure.
     *
     * @param array|string $condition Condition structure or simple property name
     * @return bool
     */
    protected function evaluateCondition($condition): bool
    {
        // Simple string condition: check if property is truthy
        if (is_string($condition)) {
            $value = $this->getNestedValue($condition);
            return $value !== null && $value !== false && $value !== '';
        }
        
        // Structured condition
        if (!is_array($condition)) {
            return false;
        }
        
        $key = $condition['key'] ?? null;
        $operator = $condition['operator'] ?? 'truthy';
        $expectedValue = $condition['value'] ?? null;
        
        if (!$key) {
            return false;
        }
        
        $value = $this->getNestedValue($key);
        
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
     * Evaluate "any" condition (at least one condition must be true).
     *
     * @param array $condition
     * @return bool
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
     * Evaluate "all" condition (all conditions must be true).
     *
     * @param array $condition
     * @return bool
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

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\View\View|\Closure|string
     */
    public function render()
    {
        $viewPath = $this->getViewPath();
        
        // If we have a structure, render it and pass as $content
        if (!empty($this->structure)) {
            return function (array $data) use ($viewPath) {
                // Extract named slots (Blade slots like icon, badge, after) for propSlot rendering.
                // Use __laravel_slots when available (Laravel stores named slots there), otherwise
                // fall back to filtering $data for Htmlable values. ComponentSlot implements
                // Htmlable but NOT HtmlString, so we must check Htmlable.
                $namedSlots = [];
                if (isset($data['__laravel_slots']) && is_array($data['__laravel_slots'])) {
                    $namedSlots = collect($data['__laravel_slots'])
                        ->except(['__default'])
                        ->filter(fn ($v) => $v instanceof \Illuminate\Contracts\Support\Htmlable)
                        ->all();
                }
                if (empty($namedSlots)) {
                    $namedSlots = collect($data)
                        ->except(['slot', 'attributes', '__laravel_slots'])
                        ->filter(fn ($v) => $v instanceof \Illuminate\Contracts\Support\Htmlable)
                        ->all();
                }

                // Render the structure with slot content
                $content = view('dsl.component-structure', [
                    'structure' => $this->structure,
                    'slotElement' => $this->slotElement,
                    'slot' => $data['slot'] ?? null,
                    'namedSlots' => $namedSlots,
                    'structureAttributes' => $this->getStructureAttributes(),
                    'shouldRenderElement' => fn($key, $struct = null) => $this->shouldRenderElement($key, $struct),
                ])->render();
                
                // Add $content to data
                $data['content'] = $content;
                
                return $this->view($viewPath, $data);
            };
        }
        
        return $this->view($viewPath);
    }

    /**
     * Get the view path for this component.
     * Override this in child classes if view path differs from default.
     *
     * @return string
     */
    protected function getViewPath(): string
    {
        // Get namespace parts (e.g., App\View\Components\Ui\Alert -> ['Ui', 'Alert'])
        $reflection = new \ReflectionClass(static::class);
        $namespaceParts = explode('\\', $reflection->getNamespaceName());
        
        // Find Components namespace index
        $componentsIndex = array_search('Components', $namespaceParts);
        
        if ($componentsIndex !== false && isset($namespaceParts[$componentsIndex + 1])) {
            // Get sub-namespace after Components (e.g., 'Ui')
            $subNamespace = strtolower($namespaceParts[$componentsIndex + 1]);
            $componentName = $this->name;
            
            return "components.{$subNamespace}.{$componentName}";
        }
        
        // Fallback to just component name
        return "components.{$this->name}";
    }
}

