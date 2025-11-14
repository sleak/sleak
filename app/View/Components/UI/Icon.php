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
     * The icon config.
     *
     * @var array
     */
    protected $config;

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
        $this->config = config('components.icon', []);
        $this->attr = $this->buildAttributes();
    }

    public function buildAttributes()
    {
        $classes = new ClassFactory();

        // Base icon classes
        if (isset($this->config['base'])) {
            $classes->apply($this->config['base']);
        }

        // Size classes
        $sizeClasses = '';
        if ($this->size && isset($this->config['size'][$this->size])) {
            $sizeClasses = $this->config['size'][$this->size];
        }

        // Boxed styling
        if ($this->type === 'boxed') {
            // Padding based on size
            if ($this->size && isset($this->config['type']['boxed'][$this->size])) {
                $classes->apply($this->config['type']['boxed'][$this->size]);
            }

            // Inner div gets the size classes when boxed
            $innerDivBoxed = $this->config['innerDiv']['boxed'] ?? 'flex items-center justify-center [&>svg]:w-full [&>svg]:h-full';
            $this->innerDivClasses = "{$sizeClasses} {$innerDivBoxed}";

            // Pill styling (only applies when boxed)
            $pillKey = $this->pill ? 'true' : 'false';
            if (isset($this->config['pill'][$pillKey])) {
                $classes->apply($this->config['pill'][$pillKey]);
            }

            // Theme colors (only applies when boxed)
            $themeKey = $this->theme ?: 'default';
            if (isset($this->config['theme'][$themeKey])) {
                $classes->apply($this->config['theme'][$themeKey]);
            }
        } else {
            // Wrapper gets the size classes when not boxed
            if ($sizeClasses) {
                $classes->apply($sizeClasses);
            }
            
            // Default color for regular icons
            if (isset($this->config['defaultColor'])) {
                $classes->apply($this->config['defaultColor']);
            }
            
            // Inner div fills the wrapper when not boxed
            $this->innerDivClasses = $this->config['innerDiv']['default'] ?? 'w-full h-full flex items-center justify-center [&>svg]:w-full [&>svg]:h-full';
        }

        // Cursor style
        if ($this->cursor && isset($this->config['cursor'][$this->cursor])) {
            $classes->apply($this->config['cursor'][$this->cursor]);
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
            if (!$this->cursor && isset($this->config['interactive']['cursor'])) {
                $classes->apply($this->config['interactive']['cursor']);
            }

            // Add interactive base classes
            if (isset($this->config['interactive']['base'])) {
                $classes->apply($this->config['interactive']['base']);
            }
            
            // Theme-specific focus ring colors
            $focusRingKey = ($this->type === 'boxed' && $this->theme) ? $this->theme : 'default';
            if (isset($this->config['focusRing'][$focusRingKey])) {
                $classes->apply($this->config['focusRing'][$focusRingKey]);
            }
        }

        // Rotation
        if ($this->rotate) {
            if (isset($this->config['rotate'][$this->rotate])) {
                $classes->apply($this->config['rotate'][$this->rotate]);
            } else {
                // For custom rotation values, use inline style
                $classes->apply('transform');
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

