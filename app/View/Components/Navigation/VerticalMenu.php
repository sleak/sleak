<?php

namespace App\View\Components\Navigation;

use App\Utilities\AttributeFactory;
use App\Utilities\ClassFactory;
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
         * The menu type (e.g., 'table-of-contents').
         *
         * @var string|null
         */
        public $type = null,
    ) {
        $this->attr = $this->buildAttributes();
        $this->items = $this->normaliseItems($this->items);
    }

    protected function buildAttributes(): array
    {
        $classes = new ClassFactory();
        
        // Adjust spacing based on type
        if ($this->type === 'table-of-contents') {
            $classes->apply('flex flex-col space-y-1 w-full');
        } else {
            $classes->apply('flex flex-col space-y-2 w-full');
        }

        if ($this->class) {
            $classes->add($this->class);
        }

        $attr = new AttributeFactory();
        $attr->add('class', $classes->get());

        if ($this->name) {
            $attr->add('data-component', $this->name);
        }

        if ($this->type) {
            $attr->add('data-type', $this->type);
        }

        return $attr->toArray();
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

            $hasChildren = $this->itemHasChildren($item);
            $item->hasChildren = $hasChildren;
            $item->depth = $depth;

            $item->href = $item->link['href'] ?? $item->url ?? '#';
            $item->target = $item->link['target'] ?? ($item->target ?? null);
            $item->titleAttribute = $item->link['title'] ?? ($item->title ?? null);

            $item->isCurrent = (bool) ($item->current ?? false);
            $item->isAncestor = (bool) ($item->current_item_ancestor ?? false);
            $item->active = (bool) ($item->active ?? $item->isCurrent);

            $item->wrapperClasses = $this->mergeClasses(
                'flex flex-col',
                $item->wrapperClasses ?? ''
            );

            // Adjust classes based on type and depth
            if ($depth === 0) {
                $contentBaseClasses = 'flex w-full items-center gap-x-4 rounded-xl px-3 py-2 text-lg font-semibold text-gray-900 transition-colors duration-150 hover:bg-gray-100 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-500';
            } else {
                $contentBaseClasses = 'flex w-full items-center gap-x-3 rounded-xl px-3 py-2 text-base font-medium text-gray-900 transition-colors duration-150 hover:bg-gray-100 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-500';
            }

            if ($item->active) {
                $contentBaseClasses = $this->mergeClasses(
                    $contentBaseClasses,
                    'bg-primary-600 text-white hover:bg-primary-600 focus-visible:outline-white'
                );
            }

            $item->contentClasses = $this->mergeClasses(
                $contentBaseClasses,
                $item->contentClasses ?? ''
            );

            // Adjust link classes based on type and depth
            if ($this->type === 'table-of-contents' && $depth === 0) {
                $linkBaseClasses = 'flex-1 min-w-0 text-left text-base inline-flex items-center gap-x-2';
            } elseif ($depth === 0) {
                $linkBaseClasses = 'flex-1 min-w-0 text-left inline-flex items-center gap-x-3';
            } else {
                $linkBaseClasses = 'flex-1 min-w-0 text-left text-base inline-flex items-center gap-x-2';
            }

            if ($item->active) {
                $linkBaseClasses = $this->mergeClasses(
                    $linkBaseClasses,
                    'text-white'
                );
            }

            $item->linkClasses = $this->mergeClasses(
                $linkBaseClasses,
                $item->linkClasses ?? ''
            );

            $toggleBaseClasses = $depth === 0
                ? 'ml-3 size-6 flex-none transition-transform duration-200'
                : 'ml-2 size-5 flex-none transition-transform duration-200';

            $item->toggleIconClasses = $this->mergeClasses(
                $toggleBaseClasses,
                $item->toggleIconClasses ?? ''
            );

            // Adjust children wrapper spacing based on type and depth
            if ($this->type === 'table-of-contents' && $depth === 0) {
                $childrenWrapperDefault = 'mt-2 mb-1 flex flex-col space-y-1';
            } elseif ($depth === 0) {
                $childrenWrapperDefault = 'mt-3 mb-2 flex flex-col space-y-2';
            } else {
                $childrenWrapperDefault = 'mt-2 mb-1 flex flex-col space-y-2';
            }

            $item->childrenWrapperClasses = $this->mergeClasses(
                $childrenWrapperDefault,
                $item->childrenWrapperClasses ?? ''
            );

            $item->childrenListClasses = $this->mergeClasses(
                'flex flex-col space-y-2 ml-3 pl-3 border-l-2 border-gray-100',
                $item->childrenListClasses ?? ''
            );

            $item->openClasses = $this->mergeClasses(
                'bg-gray-50 shadow-sm',
                $item->openClasses ?? ''
            );

            $item->contentStyle = '';

            $item->toggleInactiveClasses = 'text-gray-500';
            $item->toggleActiveClasses = 'text-white';

            if ($hasChildren) {
                $item->children = $this->normaliseItems($item->children, $depth + 1);
            }

            $item->hasActiveDescendant = $hasChildren
                ? ($this->hasActiveDescendant($item->children) || $item->isAncestor)
                : false;

            $item->defaultOpen = $hasChildren && $item->hasActiveDescendant;
        }

        return $array;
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

    protected function mergeClasses($default = '', $additional = '')
    {
        $classes = new ClassFactory();

        $classes->apply($default);
        $classes->apply($additional);

        return $classes->get();
    }
}

