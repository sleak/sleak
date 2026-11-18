<?php

namespace App\View\Components\Navigation;

use Sleak\Support\AttributeFactory;
use Sleak\Support\ClassFactory;
use Roots\Acorn\View\Component;
use function App\is_iterable;
use function App\navigationArrayStandard;

class VerticalMenu extends Component
{
    /**
     * Component name.
     *
     * @var string
     */
    public $name = 'vertical-menu';

    /**
     * The computed html attributes.
     *
     * @var array
     */
    public $attr = [];

    /**
     * The computed list element html attributes.
     *
     * @var string
     */
    public $listAttr = '';

    /**
     * The vertical menu config.
     *
     * @var array
     */
    protected array $config = [];

    /**
     * Create the component instance.
     */
    public function __construct(
        /**
         * The menu items.
         *
         * @var array
         */
        public $items = [],

        /**
         * Additional wrapper classes.
         *
         * @var string|null
         */
        public $class = null,

        /**
         * Menu size variant ('sm' for small, null for default).
         * When 'sm' is set, all items use small sizing regardless of depth.
         *
         * @var string|null
         */
        public ?string $size = null,
    ) {
        // Load config once
        $this->config = config('components.vertical-menu', []);

        $this->attr = $this->buildAttributes();
        $this->listAttr = $this->buildListAttributes();
        $this->items = $this->normaliseItems($this->items);
    }

    protected function buildAttributes(): array
    {
        $classes = new ClassFactory();

        // Base classes from config
        if (isset($this->config['base'])) {
            $classes->apply($this->config['base']);
        }

        if ($this->class) {
            $classes->add($this->class);
        }

        $attr = new AttributeFactory();
        $attr->add('class', $classes->get());

        if ($this->name) {
            $attr->add('data-component', $this->name);
        }

        return $attr->toArray();
    }

    protected function buildListAttributes(): string
    {
        $classes = new ClassFactory();
        $classes->apply('flex flex-col w-auto');
        $classes->apply($this->size === 'sm' ? 'space-y-compact' : 'space-y-default');

        $attr = new AttributeFactory();
        $attr->add('role', 'list');
        $attr->add('class', $classes->get());

        return $attr->get();
    }

    protected function normaliseItems(&$array, int $depth = 0)
    {
        if (! is_array($array)) {
            return $array;
        }

        navigationArrayStandard($array);

        foreach ($array as &$item) {
            if (is_array($item)) {
                $this->normaliseItems($item, $depth);
                continue;
            }

            if (! is_object($item)) {
                continue;
            }

            // Setup basic item properties
            $this->setupItemProperties($item, $depth);

            // Build all classes using dedicated methods
            $item->wrapperClasses = $this->buildWrapperClasses($item);
            $item->contentWrapperClasses = $this->buildContentWrapperClasses($item, $depth);
            $item->linkClasses = $this->buildLinkClasses($item);
            $item->linkAttributesHtml = $this->buildLinkAttributes($item);
            $item->arrowIconClasses = $this->buildArrowIconClasses($item);
            $item->toggleIconClasses = $this->buildToggleClasses($item);
            $item->childrenWrapperClasses = $this->buildChildrenWrapperClasses($item);
            $item->childrenListClasses = $this->buildChildrenListClasses($item);
            $item->toggleInactiveClasses = $this->getToggleInactiveClasses();
            $item->toggleActiveClasses = $this->getToggleActiveClasses($item);

            // Process children recursively
            if ($item->hasChildren) {
                $item->children = $this->normaliseItems($item->children, $depth + 1);
                $item->hasActiveDescendant = $this->hasActiveDescendant($item->children) || $item->isAncestor;
                $item->defaultOpen = $item->hasActiveDescendant;
            }
        }

        return $array;
    }

    /**
     * Setup basic item properties.
     */
    protected function setupItemProperties($item, int $depth): void
    {
        $item->hasChildren = $this->itemHasChildren($item);
        $item->depth = $depth;
        $item->size = $this->determineItemSize($depth);
        
        $item->href = $item->link['href'] ?? $item->url ?? '#';
        $item->target = $item->link['target'] ?? ($item->target ?? null);
        $item->titleAttribute = $item->link['title'] ?? ($item->title ?? null);
        
        $item->isCurrent = (bool) ($item->current ?? false);
        $item->isAncestor = (bool) ($item->current_item_ancestor ?? false);
        $item->active = (bool) ($item->active ?? $item->isCurrent);
    }

    /**
     * Determine item size based on component size prop or depth.
     */
    protected function determineItemSize(int $depth): string
    {
        if ($this->size === 'sm') {
            return 'sm';
        }
        
        return $depth === 0 ? 'default' : 'sm';
    }

    /**
     * Build wrapper classes for menu item.
     */
    protected function buildWrapperClasses($item): string
    {
        $classes = new ClassFactory();
        $classes->apply($this->config['item']['wrapper'] ?? 'flex flex-col');
        $classes->apply($item->wrapperClasses ?? '');
        
        return $classes->get();
    }

    /**
     * Build content wrapper classes (icon, text, arrow container).
     */
    protected function buildContentWrapperClasses($item, int $depth): string
    {
        $classes = new ClassFactory();

        // Base classes from config based on size
        $baseClasses = $this->config['contentWrapper'][$item->size] ?? '';
        $classes->apply($baseClasses);

        // Sm size: no background, use underline and activeSm color for active
        if ($item->size === 'sm') {
            if ($item->active) {
                $classes->apply('underline');
                $classes->apply($this->config['toggle']['activeSm'] ?? 'text-primary');
            } else {
                $classes->apply('text-muted');
            }

            return $classes->get();
        }

        // Default: apply background colors
        $colorClasses = $this->getColorClasses($depth === 0 ? $item->color ?? null : null);
        if (! $item->active) {
            $classes->apply($colorClasses['base']);
            $classes->apply($colorClasses['hover']);
        }

        if ($item->active) {
            $classes->apply($colorClasses['active']);
            $classes->unapply('text-primary');
            $classes->apply('text-on-inverse');
        }

        return $classes->get();
    }

    /**
     * Build link classes (stretch hit area via ::after; see vertical-menu link config).
     */
    protected function buildLinkClasses($item): string
    {
        $classes = new ClassFactory();
        
        // Base link classes from config
        $classes->apply($this->config['link']['base'] ?? '');
        
        // Get color classes for focus outline
        $colorClasses = $this->getColorClasses($item->color ?? null);
        $classes->apply($colorClasses['focus']);
        
        // Active state focus outline
        if ($item->active) {
            $classes->apply($this->config['link']['activeFocus'] ?? '');
        }
        
        // Apply any custom link classes
        $classes->apply($item->linkClasses ?? '');
        
        return $classes->get();
    }

    /**
     * Build arrow icon classes.
     */
    protected function buildArrowIconClasses($item): string
    {
        $classes = new ClassFactory();
        $classes->apply('flex-none ml-auto');

        if ($item->size === 'sm') {
            $classes->apply($item->active
                ? ($this->config['toggle']['activeSm'] ?? 'text-primary')
                : ($this->config['link']['arrowSm'] ?? 'text-muted'));
        }

        if (!empty($item->target)) {
            $classes->apply('-rotate-45');
        }

        return $classes->get();
    }

    /**
     * Build toggle button classes.
     */
    protected function buildToggleClasses($item): string
    {
        $classes = new ClassFactory();
        $classes->apply($this->config['toggle'][$item->size] ?? '');
        $classes->apply($item->toggleIconClasses ?? '');
        
        return $classes->get();
    }

    /**
     * Build children wrapper classes.
     */
    protected function buildChildrenWrapperClasses($item): string
    {
        $classes = new ClassFactory();
        $classes->apply($this->config['children']['wrapper'][$item->size] ?? '');
        $classes->apply($item->childrenWrapperClasses ?? '');
        
        return $classes->get();
    }

    /**
     * Build children list classes.
     */
    protected function buildChildrenListClasses($item): string
    {
        $classes = new ClassFactory();
        $classes->apply($this->config['children']['list'] ?? '');
        $classes->apply($item->childrenListClasses ?? '');
        
        return $classes->get();
    }

    /**
     * Get toggle inactive classes.
     */
    protected function getToggleInactiveClasses(): string
    {
        return $this->config['toggle']['inactive'] ?? 'text-primary';
    }

    /**
     * Get toggle active classes.
     */
    protected function getToggleActiveClasses($item): string
    {
        if ($item->size === 'sm') {
            return $this->config['toggle']['activeSm'] ?? 'text-primary';
        }

        return $this->config['toggle']['active'] ?? 'text-on-inverse';
    }

    public function render()
    {
        return $this->view('components.navigation.vertical-menu');
    }

    protected function itemHasChildren($item): bool
    {
        if (! property_exists($item, 'children')) {
            return false;
        }

        $children = $item->children;

        if (is_iterable($children)) {
            foreach ($children as $_) {
                return true;
            }
        }

        return false;
    }

    protected function hasActiveDescendant($children): bool
    {
        if (! is_iterable($children)) {
            return false;
        }

        foreach ($children as $child) {
            if (! is_object($child)) {
                continue;
            }

            if (! empty($child->active) || ! empty($child->isCurrent)) {
                return true;
            }

            if (! empty($child->hasActiveDescendant)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Get Tailwind color classes for menu items based on color name.
     *
     * @param string|null $color Color name (primary, secondary, success, warning, danger, gray) or null for gray
     * @return array Array with keys: base, hover, active, focus
     */
    protected function getColorClasses(?string $color): array
    {
        $color = $color ?: 'gray'; // Default to gray

        // Get color classes from config
        $colors = $this->config['colors'] ?? [];
        
        return $colors[$color] ?? $colors['gray'];
    }

    /**
     * Build link attributes using AttributeFactory.
     *
     * @param object $item
     * @return string
     */
    protected function buildLinkAttributes($item): string
    {
        $attr = new AttributeFactory();
        
        // Add class
        $attr->add('class', $item->linkClasses ?? '');

        // Add href
        if (!empty($item->href)) {
            $attr->add('href', esc_url($item->href));
        }

        // Add target if present
        if (!empty($item->target)) {
            $attr->add('target', esc_attr($item->target));
        }

        // Add title if present
        if (!empty($item->titleAttribute)) {
            $attr->add('title', esc_attr($item->titleAttribute));
        }

        if (!empty($item->isCurrent)) {
            $attr->add('aria-current', 'page');
        }

        return $attr->get();
    }
}

