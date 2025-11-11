<?php

namespace App\Core;

use App\Integrations\AdvancedCustomFields\Acf;
use function Roots\view;
use App\Utilities\AttributeFactory;

class DocumentSidebar
{
    public function __construct()
    {
        if (! function_exists('add_action')) {
            return;
        }

        add_action('wp', [$this, 'init']);
        add_filter('the_content', [$this, 'addIdToHeadingTags']);
        add_action('body_attributes', [$this, 'bodyAttributes']);
    }

    /**
     * Initializes the document template sidebar
     *
     * @return void
     */
    public function init()
    {
        if (! is_page_template('template-document.blade.php')) {
            return;
        }

        add_action('document_template_sidebar', [$this, 'loadTemplate']);
    }

    /**
     * Loads the document template sidebar
     *
     * @return void
     */
    public function loadTemplate()
    {
        echo view('partials.document-sidebar', ['title' => $this->title(), 'navigation' => $this->navigation()])->render();
    }

    /**
     * Adds the body attributes for the document template
     *
     * @param array $attr
     * @return AttributeFactory
     */
    public function bodyAttributes($attr) {
        $attributes = new AttributeFactory();
        
        if (gettype($attr) === 'object') {
            $attr = $attr->toArray();
        }
    
        if ($attr) {
            foreach ($attr as $key => $att) {
                $attributes->add($key, $att);
            }
        }
    
        if (is_page_template('template-document.blade.php')) {
            $attributes->add('data-spy', 'scroll');
            $attributes->add('data-target', '#on-page-navigation');
            $attributes->add('data-class', 'document-navigation-active');
        }
    
        return $attributes;
    }

    /**
     * Returns the "document page" sidebar navigation
     *
     * @return array
     */
    public function navigation()
    {
        $ancestorIds = get_ancestors(get_the_ID(), 'page');
        $parentId = end($ancestorIds);
        $currentId = get_the_ID();
        $headingLevel = Acf::getField('template_document_heading_level');

        if ($parentId) {
            $items = $this->getSubPages($parentId, $currentId);
        } else {
            $items = $this->scrollSpy($currentId, true, $headingLevel);
        }

        return $items;
    }

    /**
     * Returns the sub pages
     *
     * @return array
     */

    public function getSubPages($parentId, $currentId, $depth = 1)
    {
        $items = [];

        $args = [
            'post_type'      => 'page',
            'posts_per_page' => -1,
            'post_parent'    => $parentId,
            'order'          => 'DESC',
            'orderby'        => 'title'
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
    * @return array
    */
    public function scrollSpy($pageId, $parent = false, $element = 'h3')
    {
        $titles = [];
        $content = get_the_content($pageId);
        $content = apply_filters('the_content', $content);

        $pattern = "/<". $element ."[^>]*>(.*?)<\/". $element .">/";
        preg_match_all($pattern, $content, $matches);

        if (! empty($matches)) {
            $titles = $matches[0];
        }

        if (! empty($titles)) {
            $titles = array_map(function ($key, $value) use ($parent) {
                $headingText = strip_tags($value);
                
                // Remove numbers from the beginning of the heading text to match addIdToHeadingTags
                $headingTextForId = preg_replace('/^\d+\.?\s*/', '', $headingText);
                
                $item = (object) [
                    'label' => $headingText,
                    'url' => '#' . sanitize_title($headingTextForId),
                    'target' => false,
                    'title' => false,
                    'children' => [],
                    'classes' => '',
                    'linkClasses' => 'scroll-smooth',
                    'parent' => $parent,
                    'active' => false,
                ];

                return $item;
            }, array_keys($titles), $titles);
        }

        return $titles;
    }

    /**
     * Returns the page sidebar title
    *
    * @return string
    */
    public function title()
    {
        $ancestorIds = get_ancestors(get_the_ID(), 'page');
        $title = __("On this page:", 'sleak');

        return $title;
    }

    /**
     * Processes the provided content, and for each <h> tag found,
    * adds an 'id' attribute with a sanitized version of the tag's content as its value.
    * If the <h> tag already has an 'id' attribute, it leaves it unchanged.
    * Removes numbers from the beginning of headings before creating the ID.
    *
    * @param string $content The content to be processed.
    *
    * @return string The processed content with 'id' attributes added to <h> tags as necessary.
    */
    public function addIdToHeadingTags($content)
    {
        return preg_replace_callback('/(<h[1-6][^>]*>)(.*?)(<\/h[1-6]>)/', function ($matches) {
            // $matches[1] will contain the opening heading tag with any attributes
            // $matches[2] will contain the inner HTML content of the heading tag
            // $matches[3] will contain the closing heading tag

            // If the heading tag has an id attribute already, don't modify it
            if (strpos($matches[1], 'id=') !== false) {
                return $matches[0]; // Return the entire original string
            }

            // Remove numbers from the beginning of the heading text
            $headingText = $matches[2];
            $headingText = preg_replace('/^\d+\.?\s*/', '', $headingText);

            // Construct the modified heading tag with an id attribute
            $modifiedTag = rtrim($matches[1], '>') . ' id="' . sanitize_title($headingText) . '">' . $matches[2] . $matches[3];

            return $modifiedTag;
        }, $content);
    }
}
