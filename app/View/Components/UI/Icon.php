<?php

namespace App\View\Components\UI;

use Roots\Acorn\View\Component;
use App\Utilities\ClassFactory;
use App\Utilities\AttributeFactory;
use App\Utilities\General;

class Icon extends Component
{
    /**
     * Name.
     *
     * @var string
     */
    public $name = 'icon';

    /**
     * The icon computed html attributes.
     *
     * @var array
     */
    public $attr = [];

    /**
     * The inner div classes.
     *
     * @var string
     */
    public $innerDivClasses = '';

    /**
     * Create the component instance.
     */
    public function __construct(
        /**
         * The icon size.
         *
         * @var string
         */
        public $size = 'md',

        /**
         * The icon cursor style.
         *
         * @var string|false
         */
        public $cursor = false,

        /**
         * The icon rotation value.
         *
         * @var string|false
         */
        public $rotate = false,

        /**
         * The icon element.
         *
         * @var string
         */
        public $element = 'div',

        /**
         * The icon type.
         *
         * @var string|false
         */
        public $type = false,

        /**
         * The icon theme color.
         *
         * @var string|false
         */
        public $theme = false,

        /**
         * The icon pill style.
         *
         * @var bool
         */
        public $pill = false,

        /**
         * The icon link.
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
         * The icon class.
         *
         * @var string|false
         */
        public $class = false,
    ) {
        $this->attr = $this->buildAttributes();
    }

    public function buildAttributes()
    {
        $classes = new ClassFactory();

        // Base icon classes
        $classes->apply('inline-flex items-center justify-center relative');

        // Size classes
        $sizeClasses = '';
        switch ($this->size) {
            case 'xs':
                $sizeClasses = 'size-5';
                break;
            case 'sm':
                $sizeClasses = 'size-6';
                break;
            case 'md':
                $sizeClasses = 'size-8';
                break;
            case 'lg':
                $sizeClasses = 'size-10';
                break;
            case 'xl':
                $sizeClasses = 'size-14';
                break;
        }

        // Boxed styling
        if ($this->type === 'boxed') {
            // Padding based on size
            switch ($this->size) {
                case 'xs':
                    $classes->apply('p-1.5');
                    break;
                case 'sm':
                    $classes->apply('p-2');
                    break;
                case 'md':
                    $classes->apply('p-2.5');
                    break;
                case 'lg':
                    $classes->apply('p-3');
                    break;
                case 'xl':
                    $classes->apply('p-4');
                    break;
            }

            // Inner div gets the size classes when boxed
            $this->innerDivClasses = "{$sizeClasses} flex items-center justify-center [&>svg]:w-full [&>svg]:h-full";

            // Pill styling (only applies when boxed)
            if ($this->pill) {
                $classes->apply('rounded-full');
            } else {
                $classes->apply('rounded-lg');
            }

            // Theme colors (only applies when boxed)
            // Use light backgrounds with 500 text colors
            switch ($this->theme) {
                case 'primary':
                    $classes->apply('bg-primary-50 text-primary-500 fill-primary-500 contrast-more:ring-1 contrast-more:ring-black');
                    break;
                case 'secondary':
                    $classes->apply('bg-secondary-50 text-secondary-500 fill-secondary-500 contrast-more:ring-1 contrast-more:ring-black');
                    break;
                case 'success':
                    $classes->apply('bg-green-50 text-green-500 fill-green-500 contrast-more:ring-1 contrast-more:ring-black');
                    break;
                case 'warning':
                    $classes->apply('bg-orange-50 text-orange-500 fill-orange-500 contrast-more:ring-1 contrast-more:ring-black');
                    break;
                case 'danger':
                    $classes->apply('bg-red-50 text-red-500 fill-red-500 contrast-more:ring-1 contrast-more:ring-black');
                    break;
                default:
                    $classes->apply('bg-gray-100 text-gray-700 fill-gray-700 contrast-more:ring-1 contrast-more:ring-black');
                    break;
            }
        } else {
            // Wrapper gets the size classes when not boxed
            $classes->apply($sizeClasses);
            
            // Default black color for regular icons
            $classes->apply('text-current fill-current');
            
            // Inner div fills the wrapper when not boxed
            $this->innerDivClasses = 'w-full h-full flex items-center justify-center [&>svg]:w-full [&>svg]:h-full';
        }

        // Cursor style
        if ($this->cursor) {
            $classes->apply("cursor-{$this->cursor}");
        }

        // Handle link conversion (needed to check if element becomes 'a')
        if (gettype($this->link) === 'string') {
            $this->link = General::buildLink($this->link);
        } else {
            $this->link = (object) $this->link;
        }

        // Check if link is provided
        $isLink = (isset($this->link->href) && $this->link->href) || (isset($this->link->url) && $this->link->url);

        // Interactive styles for buttons and links
        if ($this->element === 'button' || $isLink) {
            // Add cursor pointer if not already set
            if (!$this->cursor) {
                $classes->apply('cursor-pointer');
            }

            // Add hover zoom effect
            $classes->apply('transition-transform duration-200 hover:scale-110');
            
            // Add focus ring for keyboard accessibility
            $classes->apply('focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-offset-2');
            
            // Theme-specific focus ring colors
            if ($this->type === 'boxed' && $this->theme) {
                switch ($this->theme) {
                    case 'primary':
                        $classes->apply('focus-visible:ring-primary-500');
                        break;
                    case 'secondary':
                        $classes->apply('focus-visible:ring-secondary-500');
                        break;
                    case 'success':
                        $classes->apply('focus-visible:ring-green-500');
                        break;
                    case 'warning':
                        $classes->apply('focus-visible:ring-yellow-500');
                        break;
                    case 'danger':
                        $classes->apply('focus-visible:ring-red-500');
                        break;
                    default:
                        $classes->apply('focus-visible:ring-gray-500');
                        break;
                }
            } else {
                $classes->apply('focus-visible:ring-gray-500');
            }
        }

        // Rotation
        if ($this->rotate) {
            switch ($this->rotate) {
                case '0':
                    $classes->apply('rotate-0');
                    break;
                case '90':
                    $classes->apply('rotate-90');
                    break;
                case '180':
                    $classes->apply('rotate-180');
                    break;
                case '270':
                    $classes->apply('rotate-[270deg]');
                    break;
                case '360':
                    $classes->apply('rotate-360');
                    break;
                default:
                    // For custom rotation values, use inline style
                    $classes->apply('transform');
                    break;
            }
        }

        // Custom class
        if ($this->class) {
            $classes->add($this->class);
        }

        $attr = new AttributeFactory();
        $attr->add('class', $classes->get());

        // Link attributes (link already converted above)
        if (isset($this->link->href) && $this->link->href) {
            $attr->add('href', $this->link->href);
            $attr->add('role', 'button');
            $this->element = 'a';
        }

        if (isset($this->link->url) && $this->link->url) {
            $attr->add('href', $this->link->url);
            $attr->add('role', 'button');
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

        // Custom rotation value (if not standard)
        if ($this->rotate && !in_array($this->rotate, ['0', '90', '180', '270', '360'])) {
            $attr->add('style', "transform: rotate({$this->rotate}deg);");
        }

        // Component name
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
        return $this->view('components.ui.icon');
    }
}

