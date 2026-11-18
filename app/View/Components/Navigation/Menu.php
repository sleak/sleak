<?php

namespace App\View\Components\Navigation;

use Roots\Acorn\View\Component;
use Sleak\Support\ClassFactory;
use Sleak\Support\AttributeFactory;
use function App\is_iterable;
use function App\navigationArrayStandard;

class Menu extends Component
{
    /**
     * Name.
     *
     * @var string
     */
    public $name = 'menu';

    /**
     * The card computed html attributes.
     *
     * @var array
     */
    public $attr = [];

    /**
     * Create the component instance.
     */
    public function __construct(
        /**
         * The menu items
         *
         * @var array
         */
        public $items = [],

        /**
         * The card class
         *
         * @var string
         */
        public $class = null,
    ) {
        $this->attr = $this->buildAttributes();
        $this->items = $this->normaliseItems($this->items);
    }

    public function buildAttributes()
    {
        $classes = new ClassFactory();

        $classes->apply('hidden lg:flex lg:gap-x-default');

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

    /**
     * Normalise the menu items.
     *
     * @param array $items
     * @return array
     */
    public function normaliseItems(&$array, int $depth = 0)
    {
        if (! is_array($array)) {
            return $array;
        }

        /**
         * Loop trough the navigation array and apply the component classes
         */
        navigationArrayStandard($array);

        foreach ($array as &$item) {
            if (is_array($item)) {
                $this->normaliseItems($item, $depth);

                continue;
            }

            if (! is_object($item)) {
                continue;
            }

            $hasChildren = $this->itemHasChildren($item);

            $item->hasChildren = $hasChildren;

            $defaultWrapperClasses = '';

            if ($depth === 0 && $hasChildren) {
                $defaultWrapperClasses = 'relative flex';
            } elseif ($depth > 0) {
                $defaultWrapperClasses = 'group relative flex items-center gap-x-relaxed rounded-default p-3 text-sm/6 hover:bg-subtle';
            }

            $item->wrapperClasses = $this->mergeClasses(
                $defaultWrapperClasses,
                $item->wrapperClasses ?? ''
            );

            $defaultTriggerClasses = $depth === 0
                ? 'flex items-center gap-x-compact text-sm/6 font-semibold cursor-pointer'
                : 'block text-md font-semibold flex items-center gap-x-default';

            $item->triggerClasses = $this->mergeClasses(
                $defaultTriggerClasses,
                $item->classes ?? ''
            );

            $item->classes = $item->triggerClasses;
            $item->linkClasses = $item->triggerClasses;

            $defaultToggleIconClasses = $depth === 0
                ? 'size-5 flex-none text-current transition-transform duration-200'
                : 'size-4 flex-none text-current transition-transform duration-200';

            $item->toggleIconClasses = $hasChildren
                ? $this->mergeClasses(
                    $defaultToggleIconClasses,
                    $item->toggleIconClasses ?? ''
                )
                : '';

            $defaultIndicatorIconClasses = $depth === 0 ? '' : 'ml-auto';

            $item->indicatorIconClasses = $this->mergeClasses(
                $defaultIndicatorIconClasses,
                $item->indicatorIconClasses ?? ''
            );

            $defaultDropdownClasses = 'absolute top-full -right-8 z-50 mt-3 w-screen max-w-2xs overflow-hidden rounded-large bg-page shadow-md ring-1 ring-border-subtle contrast-more:ring-contrast';

            $item->dropdownClasses = $hasChildren
                ? $this->mergeClasses(
                    $defaultDropdownClasses,
                    $item->dropdownClasses ?? ''
                )
                : '';

            $defaultDropdownInnerClasses = 'p-4';

            $item->dropdownInnerClasses = $hasChildren
                ? $this->mergeClasses(
                    $defaultDropdownInnerClasses,
                    $item->dropdownInnerClasses ?? ''
                )
                : '';

            if ($hasChildren) {
                $item->children = $this->normaliseItems($item->children, $depth + 1);
            }
        }

        return $array;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\View\View|string
     */
    public function render()
    {
        return $this->view('components.navigation.menu');
    }

    /**
     * Determine if the current item has children.
     *
     * @param  object  $item
     * @return bool
     */
    protected function itemHasChildren($item)
    {
        if (! property_exists($item, 'children')) {
            return false;
        }

        $children = $item->children;

        if (is_iterable($children)) {
            foreach ($children as $child) {
                return true;
            }
        }

        return false;
    }

    /**
     * Merge classes together while keeping Tailwind class uniqueness.
     *
     * @param  string|array  $default
     * @param  string|array  $additional
     * @return string
     */
    protected function mergeClasses($default = '', $additional = '')
    {
        $classes = new ClassFactory();

        $classes->apply($default);
        $classes->apply($additional);

        return $classes->get();
    }

    // Class definitions are handled entirely within normaliseItems().
}