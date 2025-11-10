<?php

namespace App\View\Components\Organizers;

use Roots\Acorn\View\Component;
use App\Utilities\ClassFactory;
use App\Utilities\AttributeFactory;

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
        $classes->apply('px-4 md:px-6 lg:px-8 mx-auto w-full');

        // Size variations (max-width)
        if (!$this->fluid) {
            switch ($this->size) {
                case 'xs':
                    $classes->apply('max-w-xs');
                    break;
                case 'sm':
                    $classes->apply('max-w-sm');
                    break;
                case 'md':
                    $classes->apply('max-w-md');
                    break;
                case 'lg':
                    $classes->apply('max-w-lg');
                    break;
                case 'xl':
                    $classes->apply('max-w-xl');
                    break;
                case '2xl':
                    $classes->apply('max-w-2xl');
                    break;
                case '3xl':
                    $classes->apply('max-w-3xl');
                    break;
                case '4xl':
                    $classes->apply('max-w-4xl');
                    break;
                case '5xl':
                    $classes->apply('max-w-5xl');
                    break;
                case '6xl':
                    $classes->apply('max-w-6xl');
                    break;
                case '7xl':
                    $classes->apply('max-w-7xl');
                    break;
                case '8xl':
                    $classes->apply('max-w-8xl');
                    break;
            }
        }

        // Vertical spacing with space-y- classes
        if (!$this->noVerticalSpacing && $this->verticalSpacing !== false) {
            switch ($this->verticalSpacing) {
                case 0:
                    $classes->apply('space-y-0');
                    break;
                case 1:
                    $classes->apply('space-y-1');
                    break;
                case 2:
                    $classes->apply('space-y-2');
                    break;
                case 3:
                    $classes->apply('space-y-3');
                    break;
                case 4:
                    $classes->apply('space-y-4');
                    break;
                case 5:
                    $classes->apply('space-y-5');
                    break;
                case 6:
                    $classes->apply('space-y-6');
                    break;
                case 7:
                    $classes->apply('space-y-7');
                    break;
                case 8:
                    $classes->apply('space-y-8');
                    break;
                default:
                    $classes->apply('space-y-4');
            }
        }

        // Text alignment
        if ($this->textAlign) {
            switch ($this->textAlign) {
                case 'left':
                    $classes->apply('text-left');
                    break;
                case 'center':
                    $classes->apply('text-center');
                    break;
                case 'right':
                    $classes->apply('text-right');
                    break;
                case 'justify':
                    $classes->apply('text-justify');
                    break;
            }
        }

        // Justify content (for flexbox)
        if ($this->justify) {
            switch ($this->justify) {
                case 'start':
                    $classes->apply('justify-start');
                    break;
                case 'center':
                    $classes->apply('justify-center');
                    break;
                case 'end':
                    $classes->apply('justify-end');
                    break;
                case 'between':
                    $classes->apply('justify-between');
                    break;
                case 'around':
                    $classes->apply('justify-around');
                    break;
                case 'evenly':
                    $classes->apply('justify-evenly');
                    break;
            }
        }

        // Align items (vertical alignment for flexbox)
        if ($this->align) {
            switch ($this->align) {
                case 'start':
                    $classes->apply('items-start');
                    break;
                case 'center':
                    $classes->apply('items-center');
                    break;
                case 'end':
                    $classes->apply('items-end');
                    break;
                case 'stretch':
                    $classes->apply('items-stretch');
                    break;
                case 'baseline':
                    $classes->apply('items-baseline');
                    break;
            }
        }

        if ($this->justify || $this->align) {
            $classes->apply('flex');
            $classes->apply('gap-4');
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

