<?php

namespace App\View\Components\Navigation;

use Roots\Acorn\View\Component;
use App\Utilities\ClassFactory;
use App\Utilities\AttributeFactory;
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

        $classes->apply('hidden lg:flex lg:gap-x-4');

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
            $item->wrapperClasses = $this->mergeClasses(
                $this->defaultWrapperClasses($item, $hasChildren, $depth),
                $item->wrapperClasses ?? ''
            );

            $item->triggerClasses = $this->mergeClasses(
                $this->defaultTriggerClasses($item, $hasChildren, $depth),
                $item->classes ?? ''
            );

            $item->classes = $item->triggerClasses;
            $item->linkClasses = $item->triggerClasses;

            $item->toggleIconClasses = $hasChildren
                ? $this->mergeClasses(
                    $this->defaultToggleIconClasses($item, $depth),
                    $item->toggleIconClasses ?? ''
                )
                : '';

            $item->indicatorIconClasses = $this->mergeClasses(
                $this->defaultIndicatorIconClasses($item, $depth),
                $item->indicatorIconClasses ?? ''
            );

            $item->dropdownClasses = $hasChildren
                ? $this->mergeClasses(
                    $this->defaultDropdownClasses($item, $depth),
                    $item->dropdownClasses ?? ''
                )
                : '';

            $item->dropdownInnerClasses = $hasChildren
                ? $this->mergeClasses(
                    $this->defaultDropdownInnerClasses($item, $depth),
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

    /**
     * Get default wrapper classes for an item.
     *
     * @param  object  $item
     * @param  bool  $hasChildren
     * @return string
     */
    protected function defaultWrapperClasses($item, $hasChildren, int $depth)
    {
        if ($depth === 0 && $hasChildren) {
            return 'relative flex';
        }

        if ($depth > 0) {
            return 'group relative flex items-center gap-x-6 rounded-lg p-3 text-sm/6 hover:bg-gray-50';
        }

        return '';
    }

    /**
     * Get default trigger classes for an item.
     *
     * @param  object  $item
     * @param  bool  $hasChildren
     * @return string
     */
    protected function defaultTriggerClasses($item, $hasChildren, int $depth)
    {
        if ($depth === 0) {
            return 'flex items-center gap-x-1 text-sm/6 font-semibold';
        }

        return 'block text-md font-semibold flex items-center gap-x-2';
    }

    /**
     * Get default dropdown panel classes.
     *
     * @param  object  $item
     * @return string
     */
    protected function defaultDropdownClasses($item, int $depth)
    {
        return 'absolute top-full -right-8 z-50 mt-3 w-screen max-w-2xs overflow-hidden rounded-xl bg-white shadow-md ring-1 ring-gray-900/5';
    }

    /**
     * Get default dropdown inner wrapper classes.
     *
     * @param  object  $item
     * @return string
     */
    protected function defaultDropdownInnerClasses($item, int $depth)
    {
        return 'p-4';
    }

    /**
     * Get default toggle icon classes.
     *
     * @param  object  $item
     * @param  int  $depth
     * @return string
     */
    protected function defaultToggleIconClasses($item, int $depth)
    {
        if ($depth === 0) {
            return 'size-5 flex-none text-gray-400 transition-transform duration-200';
        }

        return 'size-4 flex-none text-gray-400 transition-transform duration-200';
    }

    /**
     * Get default indicator icon classes.
     *
     * @param  object  $item
     * @param  int  $depth
     * @return string
     */
    protected function defaultIndicatorIconClasses($item, int $depth)
    {
        if ($depth === 0) {
            return '';
        }

        return 'ml-auto';
    }
}