<?php

namespace App\View\Components\Navigation;

use Roots\Acorn\View\Component;
use Sleak\Support\AttributeFactory;
use Sleak\Support\ClassFactory;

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
        $this->attr = $this->buildAttributes();
        $this->listAttr = $this->buildListAttributes();
        $this->items = $this->normaliseItems($this->items);
    }

    protected function buildAttributes(): array
    {
        $classes = new ClassFactory;
        $classes->apply('flex flex-col space-y-compact w-full');

        if ($this->class) {
            $classes->add($this->class);
        }

        $attr = new AttributeFactory;
        $attr->add('class', $classes->get());

        if ($this->name) {
            $attr->add('data-component', $this->name);
        }

        return $attr->toArray();
    }

    protected function buildListAttributes(): string
    {
        $classes = new ClassFactory;
        $classes->apply('flex flex-col w-auto');
        $classes->apply($this->size === 'sm' ? 'space-y-compact' : 'space-y-default');

        $attr = new AttributeFactory;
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
        $classes = new ClassFactory;
        $classes->apply('flex flex-col');
        $classes->apply($item->wrapperClasses ?? '');

        return $classes->get();
    }

    /**
     * Build content wrapper classes (icon, text, arrow container).
     */
    protected function buildContentWrapperClasses($item, int $depth): string
    {
        $classes = new ClassFactory;
        $classes->apply($item->size === 'sm'
            ? 'relative group flex w-full items-center gap-x-compact py-0.5 text-base font-medium transition-colors duration-150 underline-offset-3 hover:underline focus-within:underline'
            : 'relative group flex w-full items-center gap-x-default rounded-large pl-2 py-2 pr-4 text-lg font-semibold text-primary transition-colors duration-150 contrast-more:ring-1 contrast-more:ring-contrast underline-offset-3 hover:underline focus-within:underline');

        // Sm size: no background, use underline and activeSm color for active
        if ($item->size === 'sm') {
            if ($item->active) {
                $classes->apply('underline');
                $classes->apply('text-contrast');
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
     * Build link classes.
     *
     * The anchor stretches its hit area with ::after. The parent content wrapper
     * stays `relative`; do not add `relative` on the anchor.
     */
    protected function buildLinkClasses($item): string
    {
        $classes = new ClassFactory;
        $classes->apply('flex-1 min-w-0 after:absolute after:inset-0 after:z-10 after:rounded-large after:bg-transparent underline-offset-3 hover:underline focus-visible:outline-none focus-visible:underline focus-visible:after:ring-2 focus-visible:after:ring-offset-2');

        // Get color classes for focus outline
        $colorClasses = $this->getColorClasses($item->color ?? null);
        $classes->apply($colorClasses['focus']);

        // Active state focus outline
        if ($item->active) {
            $classes->apply('focus-visible:after:ring-contrast');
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
        $classes = new ClassFactory;
        $classes->apply('flex-none ml-auto');

        if ($item->size === 'sm') {
            $classes->apply($item->active
                ? 'text-contrast'
                : 'text-faint contrast-more:text-contrast');
        }

        if (! empty($item->target)) {
            $classes->apply('-rotate-45');
        }

        return $classes->get();
    }

    /**
     * Build toggle button classes.
     */
    protected function buildToggleClasses($item): string
    {
        $classes = new ClassFactory;
        $classes->apply($item->size === 'sm'
            ? 'ml-auto -mr-1.5 z-20 flex-none transition-transform duration-200'
            : 'ml-auto z-20 flex-none transition-transform duration-200 group-hover:text-on-inverse');
        $classes->apply($item->toggleIconClasses ?? '');

        return $classes->get();
    }

    /**
     * Build children wrapper classes.
     */
    protected function buildChildrenWrapperClasses($item): string
    {
        $classes = new ClassFactory;
        $classes->apply($item->size === 'sm'
            ? 'mt-3 mb-2 flex flex-col space-y-compact'
            : 'mt-4 mb-3 pr-4 flex flex-col space-y-compact');
        $classes->apply($item->childrenWrapperClasses ?? '');

        return $classes->get();
    }

    /**
     * Build children list classes.
     */
    protected function buildChildrenListClasses($item): string
    {
        $classes = new ClassFactory;
        $classes->apply('flex flex-col space-y-compact pl-5');
        $classes->apply($item->childrenListClasses ?? '');

        return $classes->get();
    }

    /**
     * Get toggle inactive classes.
     */
    protected function getToggleInactiveClasses(): string
    {
        return 'text-primary';
    }

    /**
     * Get toggle active classes.
     */
    protected function getToggleActiveClasses($item): string
    {
        if ($item->size === 'sm') {
            return 'text-contrast';
        }

        return 'text-on-inverse';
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
     * @param  string|null  $color  Color name (primary, secondary, success, warning, danger, gray) or null for gray
     * @return array Array with keys: base, hover, active, focus
     */
    protected function getColorClasses(?string $color): array
    {
        $colors = [
            'primary' => [
                'base' => 'bg-brand-primary-subtle',
                'hover' => 'hover:bg-brand-primary hover:text-on-inverse',
                'active' => 'bg-brand-primary-deep hover:bg-brand-primary-darker',
                'focus' => 'focus-visible:after:ring-accent',
            ],
            'secondary' => [
                'base' => 'bg-brand-secondary-subtle',
                'hover' => 'hover:bg-brand-secondary hover:text-on-inverse',
                'active' => 'bg-brand-secondary-deep hover:bg-brand-secondary-darker',
                'focus' => 'focus-visible:after:ring-brand-secondary',
            ],
            'success' => [
                'base' => 'bg-brand-success-subtle',
                'hover' => 'hover:bg-brand-success hover:text-on-inverse',
                'active' => 'bg-brand-success-deep hover:bg-brand-success-darker',
                'focus' => 'focus-visible:after:ring-brand-success',
            ],
            'warning' => [
                'base' => 'bg-brand-warning-subtle',
                'hover' => 'hover:bg-brand-warning hover:text-on-inverse',
                'active' => 'bg-brand-warning-deep hover:bg-brand-warning-darker',
                'focus' => 'focus-visible:after:ring-brand-warning',
            ],
            'danger' => [
                'base' => 'bg-brand-error-subtle',
                'hover' => 'hover:bg-brand-error hover:text-on-inverse',
                'active' => 'bg-brand-error-deep hover:bg-brand-error-darker',
                'focus' => 'focus-visible:after:ring-brand-error',
            ],
            'gray' => [
                'base' => 'bg-subtle',
                'hover' => 'hover:bg-muted',
                'active' => 'bg-inverse hover:bg-inverse',
                'focus' => 'focus-visible:after:ring-border-subtle',
            ],
        ];

        return $colors[$color ?: 'gray'] ?? $colors['gray'];
    }

    /**
     * Build link attributes using AttributeFactory.
     *
     * @param  object  $item
     */
    protected function buildLinkAttributes($item): string
    {
        $attr = new AttributeFactory;

        // Add class
        $attr->add('class', $item->linkClasses ?? '');

        // Add href
        if (! empty($item->href)) {
            $attr->add('href', esc_url($item->href));
        }

        // Add target if present
        if (! empty($item->target)) {
            $attr->add('target', esc_attr($item->target));
        }

        // Add title if present
        if (! empty($item->titleAttribute)) {
            $attr->add('title', esc_attr($item->titleAttribute));
        }

        if (! empty($item->isCurrent)) {
            $attr->add('aria-current', 'page');
        }

        return $attr->get();
    }
}
