<?php

namespace App\View\Components\Organizers;

use Roots\Acorn\View\Component;
use Consid\Helpers\ClassFactory;
use Consid\Helpers\AttributeFactory;

class Container extends Component
{
    /**
     * Name.
     *
     * @var string
     */
    public $name = 'container';

    /**
     * The container computed html attributes.
     *
     * @var array
     */
    public $attr = [];

    /**
     * Create the component instance.
     */
    public function __construct(
        /**
         * The container size
         *
         * @var string
         */
        public $size = '6xl',

        /**
         * The container verticalSpacing
         *
         * @var int
         */
        public $verticalSpacing = 4,

        /**
         * The container noVerticalSpacing
         *
         * @var bool
         */
        public $noVerticalSpacing = false,

        /**
         * If the container is fluid
         *
         * @var bool
         */
        public $fluid = false,

        /**
         * The container text align
         *
         * @var string
         */
        public $textAlign = false,

        /**
         * The container justify
         *
         * @var string
         */
        public $justify = false,

        /**
         * The container vertical align
         *
         * @var string
         */
        public $align = false,

        /**
         * The container class
         *
         * @var string
         */
        public $class = false,
    ) {
        $this->attr = $this->buildAttributes();
    }

    public function buildAttributes()
    {
        $classes = new ClassFactory();

        // Base container classes
        $classes->add('px-4 md:px-6 lg:px-8 mx-auto');

        // Size variations (max-width)
        if (!$this->fluid) {
            switch ($this->size) {
                case 'xs':
                    $classes->add('max-w-xs');
                    break;
                case 'sm':
                    $classes->add('max-w-sm');
                    break;
                case 'md':
                    $classes->add('max-w-md');
                    break;
                case 'lg':
                    $classes->add('max-w-lg');
                    break;
                case 'xl':
                    $classes->add('max-w-xl');
                    break;
                case '2xl':
                    $classes->add('max-w-2xl');
                    break;
                case '3xl':
                    $classes->add('max-w-3xl');
                    break;
                case '4xl':
                    $classes->add('max-w-4xl');
                    break;
                case '5xl':
                    $classes->add('max-w-5xl');
                    break;
                case '6xl':
                    $classes->add('max-w-6xl');
                    break;
                case '7xl':
                    $classes->add('max-w-7xl');
                    break;
                case '8xl':
                    $classes->add('max-w-8xl');
                    break;
            }
        }

        // Vertical spacing with space-y- classes
        if (!$this->noVerticalSpacing && $this->verticalSpacing !== false) {
            switch ($this->verticalSpacing) {
                case 0:
                    $classes->add('space-y-0');
                    break;
                case 1:
                    $classes->add('space-y-1');
                    break;
                case 2:
                    $classes->add('space-y-2');
                    break;
                case 3:
                    $classes->add('space-y-3');
                    break;
                case 4:
                    $classes->add('space-y-4');
                    break;
                case 5:
                    $classes->add('space-y-5');
                    break;
                case 6:
                    $classes->add('space-y-6');
                    break;
                case 7:
                    $classes->add('space-y-7');
                    break;
                case 8:
                    $classes->add('space-y-8');
                    break;
                default:
                    $classes->add('space-y-4');
            }
        }

        // Text alignment
        if ($this->textAlign) {
            switch ($this->textAlign) {
                case 'left':
                    $classes->add('text-left');
                    break;
                case 'center':
                    $classes->add('text-center');
                    break;
                case 'right':
                    $classes->add('text-right');
                    break;
                case 'justify':
                    $classes->add('text-justify');
                    break;
            }
        }

        // Justify content (for flexbox)
        if ($this->justify) {
            switch ($this->justify) {
                case 'start':
                    $classes->add('justify-start');
                    break;
                case 'center':
                    $classes->add('justify-center');
                    break;
                case 'end':
                    $classes->add('justify-end');
                    break;
                case 'between':
                    $classes->add('justify-between');
                    break;
                case 'around':
                    $classes->add('justify-around');
                    break;
                case 'evenly':
                    $classes->add('justify-evenly');
                    break;
            }
        }

        // Align items (vertical alignment for flexbox)
        if ($this->align) {
            switch ($this->align) {
                case 'start':
                    $classes->add('items-start');
                    break;
                case 'center':
                    $classes->add('items-center');
                    break;
                case 'end':
                    $classes->add('items-end');
                    break;
                case 'stretch':
                    $classes->add('items-stretch');
                    break;
                case 'baseline':
                    $classes->add('items-baseline');
                    break;
            }
        }

        if ($this->justify || $this->align) {
            $classes->add('flex');
            $classes->add('gap-4');
        }
        
        // Class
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
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\View\View|string
     */
    public function render()
    {
        return $this->view('components.organizers.container');
    }
}

