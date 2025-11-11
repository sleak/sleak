<?php

namespace App\View\Components\UI;

use Roots\Acorn\View\Component;
use App\Utilities\ClassFactory;
use App\Utilities\AttributeFactory;
use App\Utilities\General;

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
     * Display chevron on the left side.
     *
     * @var bool
     */
    public bool $chevronLeft = false;

    /**
     * Display chevron on the right side.
     *
     * @var bool
     */
    public bool $chevronRight = false;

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
         * @var string|bool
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
        $this->normaliseChevron();
        $this->attr = $this->buildAttributes();
    }

    public function buildAttributes()
    {
        $classes = new ClassFactory();

        // Base button classes
        $classes->apply('inline-flex items-center justify-center cursor-pointer font-semibold transition-colors duration-200 focus-visible:outline-2 focus-visible:outline-offset-2 no-underline contrast-more:ring-1 contrast-more:ring-black');

        // Theme type and color combinations
        switch ($this->themeColor) {
            case 'primary':
                if ($this->themeType == 'outline') {
                    $classes->apply('border border-primary-500 text-primary-600 hover:bg-primary-50 focus-visible:outline-primary-600');
                } else {
                    $classes->apply('bg-primary-500 text-white shadow-sm hover:bg-primary-600 focus-visible:outline-primary-600');
                }
                break;
            case 'secondary':
                if ($this->themeType == 'outline') {
                    $classes->apply('border border-secondary-300 text-secondary-700 hover:bg-secondary-50 focus-visible:outline-secondary-600');
                } else {
                    $classes->apply('bg-secondary-500 text-white shadow-sm hover:bg-secondary-600 focus-visible:outline-secondary-600');
                }
                break;
            case 'success':
                if ($this->themeType == 'outline') {
                    $classes->apply('border border-green-500 text-green-600 hover:bg-green-50 focus-visible:outline-green-600');
                } else {
                    $classes->apply('bg-green-500 text-white shadow-sm hover:bg-green-600 focus-visible:outline-green-600');
                }
                break;
            case 'danger':
                if ($this->themeType == 'outline') {
                    $classes->apply('border border-red-500 text-red-600 hover:bg-red-50 focus-visible:outline-red-600');
                } else {
                    $classes->apply('bg-red-500 text-white shadow-sm hover:bg-red-600 focus-visible:outline-red-600');
                }
                break;
            case 'warning':
                if ($this->themeType == 'outline') {
                    $classes->apply('border border-yellow-500 text-yellow-600 hover:bg-yellow-50 focus-visible:outline-yellow-600');
                } else {
                    $classes->apply('bg-yellow-500 text-white shadow-sm hover:bg-yellow-600 focus-visible:outline-yellow-600');
                }
                break;
            default:
                if ($this->themeType == 'outline') {
                    $classes->apply('border border-gray-800 text-gray-800 hover:bg-gray-100/50 dark:hover:bg-gray-900/20 focus-visible:outline-gray-600');
                } else {
                    $classes->apply('bg-gray-900 text-white shadow-sm hover:bg-gray-700 focus-visible:outline-gray-600');
                }
        }

        // Pill styling
        if ($this->pill) {
            $classes->apply('rounded-full');
        } else {
            $classes->apply('rounded-lg');
        }

        switch ($this->size) {
            case 'xs':
                $classes->apply('px-3 py-1.5 text-xs');
                break;
            case 'sm':
                $classes->apply('px-4 py-2.5 text-sm');
                break;
            case 'md':
                $classes->apply('px-6 py-3 text-sm');
                break;
            case 'lg':
                $classes->apply('px-7 py-3.5 text-base');
                break;
            case 'xl':
                $classes->apply('px-9 py-4 text-lg');
                break;
        }

        // Chevron styling
        if ($this->chevronLeft || $this->chevronRight) {
            $classes->apply('gap-x-1');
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
            $this->link = (object) ($this->link ?: []);
        }

        /** @var object $link */
        $link = $this->link;

        if (isset($link->href) && $link->href) {
            $attr->add('href', $link->href);
            $attr->add('role', 'button');
            $attr->remove('type');

            $this->element = 'a';
        }

        if (isset($link->url) && $link->url) {
            $attr->add('href', $link->url);

            $attr->add('role', 'button');
            $attr->remove('type');

            $this->element = 'a';
        }

        if (isset($link->title) && $link->title) {
            $attr->add('title', $link->title);
        }

        if (isset($link->target) && $link->target) {
            $attr->add('target', $link->target);
        }

        if (isset($link->rel) && $link->rel) {
            $attr->add('rel', $link->rel);
        }

        if (isset($link->download) && $link->download) {
            $attr->add('download', $link->download);
        }

        if ($this->name) {
            $attr->add('data-component', $this->name);
        }

        return $attr->toArray();
    }

    protected function normaliseChevron($direction = null): void
    {
        $value = $this->chevron;

        if (is_string($value)) {
            $value = strtolower($value);
        }

        $this->chevronLeft = in_array($value, ['left'], true);
        $this->chevronRight = in_array($value, ['right', true], true);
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