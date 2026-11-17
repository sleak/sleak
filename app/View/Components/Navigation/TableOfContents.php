<?php

namespace App\View\Components\Navigation;

use App\Utilities\AttributeFactory;
use App\Utilities\ClassFactory;
use Roots\Acorn\View\Component;
use function App\navigationArrayStandard;

class TableOfContents extends Component
{
    /**
     * Component name.
     *
     * @var string
     */
    public $name = 'table-of-contents';

    /**
     * The computed html attributes.
     *
     * @var array
     */
    public $attr = [];

    /**
     * The table of contents config.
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
    ) {
        // Load config once
        $this->config = config('components.table-of-contents', []);

        $this->attr = $this->buildAttributes();
        $this->items = $this->normaliseItems($this->items);
    }

    protected function buildAttributes(): array
    {
        $classes = new ClassFactory();
        
        // Base classes from config
        $classes->apply($this->config['base'] ?? 'flex flex-col space-y-subtle w-full relative');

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

    protected function normaliseItems(&$array)
    {
        if (! is_array($array)) {
            return $array;
        }

        navigationArrayStandard($array);

        foreach ($array as &$item) {
            if (is_array($item)) {
                $this->normaliseItems($item);
                
                continue;
            }

            if (! is_object($item)) {
                continue;
            }

            // Setup basic item properties
            $this->setupItemProperties($item);

            // Build all classes using dedicated methods
            $item->wrapperClasses = $this->buildWrapperClasses($item);
            $item->linkClasses = $this->buildLinkClasses($item);
            $item->linkAttributesHtml = $this->buildLinkAttributes($item);
        }

        return $array;
    }

    /**
     * Setup basic item properties.
     */
    protected function setupItemProperties($item): void
    {
        $item->href = $item->link['href'] ?? $item->url ?? '#';
        $item->target = $item->link['target'] ?? ($item->target ?? null);
        $item->titleAttribute = $item->link['title'] ?? ($item->title ?? null);
        
        $item->isCurrent = (bool) ($item->current ?? false);
        $item->active = (bool) ($item->active ?? $item->isCurrent);
    }

    /**
     * Build wrapper classes for TOC item.
     */
    protected function buildWrapperClasses($item): string
    {
        $classes = new ClassFactory();
        $classes->apply($this->config['item']['wrapper'] ?? '');
        $classes->apply($item->wrapperClasses ?? '');
        
        return $classes->get();
    }

    /**
     * Build link classes for TOC item.
     */
    protected function buildLinkClasses($item): string
    {
        $classes = new ClassFactory();
        
        // Base link classes from config
        $classes->apply($this->config['link']['base'] ?? '');
        
        // Focus outline classes from config
        $classes->apply($this->config['link']['focus'] ?? '');
        
        // Apply any custom link classes
        $classes->apply($item->linkClasses ?? '');
        
        return $classes->get();
    }

    public function render()
    {
        return $this->view('components.navigation.table-of-contents');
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

        return $attr->get();
    }
}
