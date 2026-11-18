<?php

namespace App\Features\TableOfContents;

use App\Integrations\AdvancedCustomFields\Acf;
use Roots\Acorn\View\Component;
use Sleak\Support\AttributeFactory;
use Sleak\Support\ClassFactory;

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

        /**
         * The heading above the list.
         *
         * @var string|null
         */
        public $title = null,
    ) {
        $this->config = config('table-of-contents', []);

        if ($this->title === null) {
            $this->title = __('On this page:', 'sleak');
        }

        if (empty($this->items)) {
            $this->items = $this->navigation();
        }

        $this->attr = $this->buildAttributes();
        $this->items = $this->normaliseItems($this->items);
    }

    /**
     * Adds the body attributes for the document template.
     *
     * @param  array|AttributeFactory  $attr
     * @return AttributeFactory
     */
    public static function bodyAttributes($attr)
    {
        $attributes = new AttributeFactory;

        if (gettype($attr) === 'object') {
            $attr = $attr->toArray();
        }

        if ($attr) {
            foreach ($attr as $key => $att) {
                $attributes->add($key, $att);
            }
        }

        if (function_exists('is_page_template') && is_page_template('template-document.blade.php')) {
            $attributes->add('data-spy', 'scroll');
            $attributes->add('data-target', '#on-page-navigation');
            $attributes->add('data-class', 'document-navigation-active');
        }

        return $attributes;
    }

    /**
     * Returns the document page navigation.
     *
     * @return array
     */
    public function navigation()
    {
        if (! function_exists('get_the_ID') || ! get_the_ID()) {
            return [];
        }

        $ancestorIds = get_ancestors(get_the_ID(), 'page');
        $parentId = end($ancestorIds);
        $currentId = get_the_ID();
        $headingLevel = Acf::getField('template_document_heading_level') ?: 'h3';

        if ($parentId) {
            return $this->getSubPages($parentId, $currentId);
        }

        return $this->scrollSpy($currentId, true, $headingLevel);
    }

    /**
     * Returns the sub pages.
     *
     * @param  int  $parentId
     * @param  int  $currentId
     * @param  int  $depth
     * @return array
     */
    public function getSubPages($parentId, $currentId, $depth = 1)
    {
        $items = [];

        $args = [
            'post_type' => 'page',
            'posts_per_page' => -1,
            'post_parent' => $parentId,
            'order' => 'DESC',
            'orderby' => 'title',
        ];

        $subpages = new \WP_Query($args);

        if ($subpages->have_posts()) {
            while ($subpages->have_posts()) {
                $subpages->the_post();

                $id = get_the_ID();
                $title = get_the_title();
                $permalink = get_permalink();
                $firstLevel = $depth === 1;

                $childrenIds = get_children(['post_parent' => $id, 'post_type' => 'page', 'fields' => 'ids']);

                if ($childrenIds) {
                    $subPages = $this->getSubPages($id, $currentId, $depth + 1);

                    if ($currentId === $id) {
                        $scrollSpy = $this->scrollSpy($id);
                        $children = array_merge($scrollSpy, $subPages);
                    } else {
                        $children = $subPages;
                    }
                } else {
                    $children = $currentId === $id ? $this->scrollSpy($id) : [];
                }

                array_push($items, (object) [
                    'label' => $title,
                    'url' => $permalink,
                    'target' => false,
                    'title' => false,
                    'children' => $children,
                    'classes' => '',
                    'linkClasses' => '',
                    'parent' => $firstLevel,
                    'active' => in_array($currentId, $childrenIds) || $currentId === $id ? true : false,
                ]);
            }
        }

        wp_reset_postdata();

        return $items;
    }

    /**
     * Returns the current page scroll-spy.
     *
     * @param  int  $pageId
     * @param  bool  $parent
     * @param  string  $element
     * @return array
     */
    public function scrollSpy($pageId, $parent = false, $element = 'h3')
    {
        $titles = [];
        $content = get_the_content($pageId);
        $content = apply_filters('the_content', $content);

        $pattern = '/<'.$element."[^>]*>(.*?)<\/".$element.'>/';
        preg_match_all($pattern, $content, $matches);

        if (! empty($matches)) {
            $titles = $matches[0];
        }

        if (! empty($titles)) {
            $titles = array_map(function ($key, $value) use ($parent) {
                $headingText = strip_tags($value);
                $headingTextForId = preg_replace('/^\d+\.?\s*/', '', $headingText);

                return (object) [
                    'label' => $headingText,
                    'url' => '#'.sanitize_title($headingTextForId),
                    'target' => false,
                    'title' => false,
                    'children' => [],
                    'classes' => '',
                    'linkClasses' => 'scroll-smooth',
                    'parent' => $parent,
                    'active' => false,
                ];
            }, array_keys($titles), $titles);
        }

        return $titles;
    }

    /**
     * Adds an id to each heading that does not already have one.
     * Leading numbers are stripped before the id is built.
     *
     * @param  string  $content
     * @return string
     */
    public static function addIdToHeadingTags($content)
    {
        return preg_replace_callback('/(<h[1-6][^>]*>)(.*?)(<\/h[1-6]>)/', function ($matches) {
            if (strpos($matches[1], 'id=') !== false) {
                return $matches[0];
            }

            $headingText = preg_replace('/^\d+\.?\s*/', '', $matches[2]);
            $modifiedTag = rtrim($matches[1], '>').' id="'.sanitize_title($headingText).'">'.$matches[2].$matches[3];

            return $modifiedTag;
        }, $content);
    }

    /**
     * @return \Illuminate\Contracts\View\View
     */
    public function render()
    {
        return $this->view('features.table-of-contents.table-of-contents');
    }

    /**
     * @return array
     */
    protected function buildAttributes(): array
    {
        $classes = new ClassFactory;

        $classes->apply($this->config['base'] ?? 'flex flex-col space-y-subtle w-full relative');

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

    /**
     * @param  array  $array
     * @return array
     */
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

            $this->setupItemProperties($item);

            $item->wrapperClasses = $this->buildWrapperClasses($item);
            $item->linkClasses = $this->buildLinkClasses($item);
            $item->linkAttributesHtml = $this->buildLinkAttributes($item);
        }

        return $array;
    }

    /**
     * Setup basic item properties.
     *
     * @param  object  $item
     * @return void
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
     * Build wrapper classes for a table of contents item.
     *
     * @param  object  $item
     * @return string
     */
    protected function buildWrapperClasses($item): string
    {
        $classes = new ClassFactory;
        $classes->apply($this->config['item']['wrapper'] ?? '');
        $classes->apply($item->wrapperClasses ?? '');

        return $classes->get();
    }

    /**
     * Build link classes for a table of contents item.
     *
     * @param  object  $item
     * @return string
     */
    protected function buildLinkClasses($item): string
    {
        $classes = new ClassFactory;

        $classes->apply($this->config['link']['base'] ?? '');
        $classes->apply($this->config['link']['focus'] ?? '');
        $classes->apply($item->linkClasses ?? '');

        return $classes->get();
    }

    /**
     * Build link attributes using AttributeFactory.
     *
     * @param  object  $item
     * @return string
     */
    protected function buildLinkAttributes($item): string
    {
        $attr = new AttributeFactory;

        $attr->add('class', $item->linkClasses ?? '');

        if (! empty($item->href)) {
            $attr->add('href', esc_url($item->href));
        }

        if (! empty($item->target)) {
            $attr->add('target', esc_attr($item->target));
        }

        if (! empty($item->titleAttribute)) {
            $attr->add('title', esc_attr($item->titleAttribute));
        }

        return $attr->get();
    }
}
