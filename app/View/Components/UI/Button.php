<?php

namespace App\View\Components\UI;

use Roots\Acorn\View\Component;
use Consid\Helpers\ClassFactory;
use Consid\Helpers\AttributeFactory;
use Consid\Utilities\General as General;

class Button extends Component
{
    /**
     * Name.
     *
     * @var string
     */
    public $name = 'button';

    /**
     * The button computed html attributes.
     *
     * @var array
     */
    public $attr = [];

    /**
     * Create the component instance.
     */
    public function __construct(
        /**
         * The button element.
         *
         * @var string
         */
        public $element = 'button',

        /**
         * The button theme type.
         *
         * @var string
         */
        public $themeType = 'solid',

        /**
         * The button theme color
         *
         * @var string
         */
        public $themeColor = false,

        /**
         * The button size
         *
         * @var string
         */
        public $size = 'md',

        /**
         * The button chevron
         *
         * @var string
         */
        public $chevron = false,

        /**
         * The button pill
         *
         * @var bool
         */
        public $pill = false,

        /**
         * The button type
         *
         * @var string
         */
        public $type = false,

        /**
         * The button link
         *
         * @var mixed
         */
        public $link = [
            'href' => false,
            'title' => false,
            'target' => false,
            'rel' => false,
            'download' => false
        ],

        /**
         * The button class
         *
         * @var string
         */
        public $class = false,

        /**
         * The button custom attributes.
         *
         * @var array
         */
        public $atts = false,
    ) {
        $this->attr = $this->buildAttributes();
    }

    public function buildAttributes()
    {
        $classes = new ClassFactory();

        // Base button classes
        $classes->add('inline-flex items-center justify-center font-semibold transition-colors duration-200 focus-visible:outline-2 focus-visible:outline-offset-2 no-underline contrast-more:ring-1 contrast-more:ring-black');

        // Theme type and color combinations
        if ($this->themeColor) {
            switch ($this->themeColor) {
                case 'primary':
                    if ($this->themeType == 'outline') {
                        $classes->add('border border-primary-600 text-primary-600 hover:bg-primary-50 focus-visible:outline-primary-600');
                    } else {
                        $classes->add('bg-primary-600 text-white shadow-sm hover:bg-primary-500 focus-visible:outline-primary-600');
                    }
                    break;
                case 'secondary':
                    if ($this->themeType == 'outline') {
                        $classes->add('border border-secondary-300 text-secondary-700 hover:bg-secondary-50 focus-visible:outline-secondary-600');
                    } else {
                        $classes->add('bg-secondary-600 text-white shadow-sm hover:bg-secondary-500 focus-visible:outline-secondary-600');
                    }
                    break;
                case 'success':
                    if ($this->themeType == 'outline') {
                        $classes->add('border border-green-600 text-green-600 hover:bg-green-50 focus-visible:outline-green-600');
                    } else {
                        $classes->add('bg-green-600 text-white shadow-sm hover:bg-green-500 focus-visible:outline-green-600');
                    }
                    break;
                case 'danger':
                    if ($this->themeType == 'outline') {
                        $classes->add('border border-red-600 text-red-600 hover:bg-red-50 focus-visible:outline-red-600');
                    } else {
                        $classes->add('bg-red-600 text-white shadow-sm hover:bg-red-500 focus-visible:outline-red-600');
                    }
                    break;
                case 'warning':
                    if ($this->themeType == 'outline') {
                        $classes->add('border border-yellow-600 text-yellow-600 hover:bg-yellow-50 focus-visible:outline-yellow-600');
                    } else {
                        $classes->add('bg-yellow-600 text-white shadow-sm hover:bg-yellow-500 focus-visible:outline-yellow-600');
                    }
                    break;
                default:
                    if ($this->themeType == 'outline') {
                        $classes->add('border border-gray-300 text-gray-700 hover:bg-gray-50 focus-visible:outline-gray-600');
                    } else {
                        $classes->add('bg-gray-900 text-white shadow-sm hover:bg-gray-700 focus-visible:outline-gray-600');
                    }
            }
        } else {
            // Default styling if no theme color specified
            if ($this->themeType == 'outline') {
                $classes->add('border border-gray-300 text-gray-700 hover:bg-gray-50 focus-visible:outline-gray-600');
            } else {
                $classes->add('bg-gray-900 text-white shadow-sm hover:bg-gray-700 focus-visible:outline-gray-600');
            }
        }

        // Pill styling
        if ($this->pill) {
            $classes->add('rounded-full');
        } else {
            $classes->add('rounded-lg');
        }

        switch ($this->size) {
            case 'xs':
                $classes->add('px-3 py-1.5 text-xs');
                break;
            case 'sm':
                $classes->add('px-3.5 py-2 text-sm');
                break;
            case 'md':
                $classes->add('px-5 py-2.5 text-sm');
                break;
            case 'lg':
                $classes->add('px-6 py-3 text-base');
                break;
            case 'xl':
                $classes->add('px-8 py-3.5 text-lg');
                break;
        }

        // Chevron styling
        if ($this->chevron) {
            $classes->add('gap-x-1');
        }

        if ($this->class) {
            $classes->add($this->class);
        }

        $attr = new AttributeFactory();
        $attr->add('class', $classes->get());

        if ($this->type) {
            $attr->add('type', $this->type);
        }

        if (gettype($this->link) === 'string') {
            $this->link = General::buildLink($this->link);
        } else {
            $this->link = (object) $this->link;
        }

        if (isset($this->link->href) && $this->link->href) {
            $attr->add('href', $this->link->href);
            $attr->add('role', 'button');
            $attr->remove('type');

            $this->element = 'a';
        }

        if (isset($this->link->url) && $this->link->url) {
            $attr->add('href', $this->link->url);

            $attr->add('role', 'button');
            $attr->remove('type');

            $this->element = 'a';
        }

        if (isset($this->link->title) && $this->link->title) {
            $attr->add('title', $this->link->title);
        }

        if (isset($this->link->target) && $this->link->target) {
            $attr->add('target', $this->link->target);
        }

        if (isset($this->link->rel) && $this->link->rel) {
            $attr->add('rel', $this->link->rel);
        }

        if (isset($this->link->download) && $this->link->download) {
            $attr->add('download', $this->link->download);
        }

        if ($this->name) {
            $attr->add('data-component', $this->name);
        }

        return $attr->toArray();
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\View\View|string
     */
    public function render()
    {
        return $this->view('components.ui.button');
    }
}