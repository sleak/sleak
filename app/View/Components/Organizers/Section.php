<?php

namespace App\View\Components\Organizers;

use Roots\Acorn\View\Component;
use App\Utilities\ClassFactory;
use App\Utilities\AttributeFactory;
use App\Utilities\InlineStyleFactory;

use function App\getImageSrcFromId;

class Section extends Component
{
    /**
     * Name.
     *
     * @var string
     */
    public $name = 'section';

    /**
     * The section computed html attributes.
     *
     * @var array
     */
    public $attr = [];

    /**
     * Create the component instance.
     */
    public function __construct(
        /**
         * The segment element.
         *
         * @var string
         */
        public $element = 'section',

        /**
         * The segment theme color
         *
         * @var string
         */
        public $themeColor = null,

        /**
         * The segment size
         *
         * @var string
         */
        public $size = 'md',

        /**
         * The segment full height
         *
         * @var bool
         */
        public $fullHeight = false,

        /**
         * The segment full height respect header
         *
         * @var bool
         */
        public $fullHeightRespectHeader = false,

        /**
         * The segment justify
         *
         * @var string
         */
        public $justify = null,

        /**
         * The segment align
         *
         * @var string
         */
        public $align = null,

        /**
         * The segment background image
         *
         * @var string
         */
        public $backgroundImage = null,

        /**
         * The segment background position
         *
         * @var string
         */
        public $backgroundPosition = null,

        /**
         * The segment background size
         *
         * @var string
         */
        public $backgroundSize = 'cover',

        /**
         * The segment background repeat
         *
         * @var string
         */
        public $backgroundRepeat = 'no-repeat',

        /**
         * The segment overlay
         *
         * @var string
         */
        public $overlay = null,

        /**
         * The segment vertical spacing
         *
         * @var int
         */
        public $verticalSpacing = 4,

        /**
         * The segment no vertical spacing
         *
         * @var bool
         */
        public $noVerticalSpacing = false,

        /**
         * The segment class
         *
         * @var string
         */
        public $class = null,

        /**
         * The segment id
         *
         * @var string
         */
        public $id = null,

        /**
         * The segment content width
         *
         * @var string
         */
        public $contentWidth = 'full',

        /**
         * The segment style
         *
         * @var string
         */
        public $style = null,
    ) {
        $this->attr = $this->buildAttributes();
    }

    public function buildAttributes()
    {
        $classes = new ClassFactory();
        $styles = new InlineStyleFactory();

        // Base section classes
        $classes->apply('relative');

        // Theme color
        if ($this->themeColor) {
            switch ($this->themeColor) {
                case 'primary':
                    $classes->apply('bg-primary-50');
                    break;
                case 'secondary':
                    $classes->apply('bg-secondary-50');
                    break;
                case 'dark':
                    $classes->apply('bg-gray-100 dark');
                    break;
                case 'light':
                    $classes->apply('bg-gray-100');
                    break;
            }
        }

        // Size variations (padding)
        if ($this->size) {
            switch ($this->size) {
                case 'xs':
                    $classes->apply('py-4');
                    break;
                case 'sm':
                    $classes->apply('py-6');
                    break;
                case 'md':
                    $classes->apply('py-8');
                    break;
                case 'lg':
                    $classes->apply('py-12');
                    break;
                case 'xl':
                    $classes->apply('py-16');
                    break;
                case '2xl':
                    $classes->apply('py-20');
                    break;
            }
        }

        // Full height
        if ($this->fullHeight) {
            if ($this->fullHeightRespectHeader) {
                $classes->apply('min-h-[calc(100vh-70px)]');
            } else {
                $classes->apply('min-h-screen');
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
                case 'bottom':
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
        }

        // Vertical spacing
        if (!$this->noVerticalSpacing && $this->verticalSpacing !== null) {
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
                case 8:
                    $classes->apply('space-y-8');
                    break;
                case 10:
                    $classes->apply('space-y-10');
                    break;
                case 12:
                    $classes->apply('space-y-12');
                    break;
            }
        }

        // Overlay
        if ($this->overlay) {
            $classes->apply('relative before:absolute before:inset-0 before:z-10 overflow-hidden');

            if ($this->overlay === 'default') {
                $classes->apply('before:bg-black/35 dark:before:bg-white/35');
            } else if ($this->overlay === 'bottom') {
                $classes->apply('before:bg-gradient-to-t before:from-black/35 before:to-transparent dark:before:from-white/35');
            } else if ($this->overlay === 'top') {
                $classes->apply('before:bg-gradient-to-b before:from-black/35 before:to-transparent dark:before:from-white/35');
            }
        }

        // Background image and related styles
        if ($this->backgroundImage) {
            if (is_numeric($this->backgroundImage)) {
                $url = getImageSrcFromId($this->backgroundImage, 'full');
                $styles->add('background-image', $url);
            } else {
                $url = \esc_url($this->backgroundImage);
                
                $styles->add('background-image', $url);
            }

            if ($this->backgroundPosition) {
                $styles->add('background-position', $this->backgroundPosition);
            } else {
                $styles->add('background-position', 'center');
            }

            if ($this->backgroundSize) {
                $styles->add('background-size', $this->backgroundSize);
            }

            if ($this->backgroundRepeat) {
                $styles->add('background-repeat', $this->backgroundRepeat);
            }
            
            $classes->apply('bg-cover bg-center bg-no-repeat');
        }

        if (($this->backgroundImage || $this->themeColor) && $this->contentWidth !== 'full') {
            $classes->apply('contrast-more:border contrast-more:border-black');
        }

        // Content width
        if ($this->contentWidth !== null) {
            switch ($this->contentWidth) {
                case 'wide':
                    $classes->apply('max-w-7xl mx-auto');
                    break;

                case 'boxed':
                    $classes->apply('max-w-6xl mx-auto');
                    break;
            }
        }

        // Class
        if ($this->class) {
            $classes->add($this->class);
        }

        $attr = new AttributeFactory();
        $attr->add('class', $classes->get());

        $styleString = '';
        if ($styles->get()) {
            $styleString = $styles->get();
        }

        if ($this->style) {
            if ($styleString) {
                $styleString .= ' ' . $this->style;
            } else {
                $styleString = $this->style;
            }
        }

        if ($styleString) {
            $attr->add('style', $styleString);
        }

        if ($this->name) {
            $attr->add('data-component', $this->name);
        }

        if ($this->id) {
            $attr->add('id', $this->id);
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
        return $this->view('components.organizers.section');
    }
}

