<?php

namespace App\View\Components\Organizers;

use Roots\Acorn\View\Component;
use Consid\Helpers\ClassFactory;
use Consid\Helpers\AttributeFactory;
use Consid\Helpers\InlineStyleFactory;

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
     * The section unique identifier
     *
     * @var string
     */
    public $sectionId;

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
         * @var bool
         */
        public $overlay = false,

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
        $this->sectionId = 'section-' . uniqid();
        $this->attr = $this->buildAttributes();
    }

    public function buildAttributes()
    {
        $classes = new ClassFactory();
        $styles = new InlineStyleFactory();

        // Base section classes
        $classes->add('relative');

        // Theme color
        if ($this->themeColor) {
            switch ($this->themeColor) {
                case 'primary':
                    $classes->add('bg-primary-50');
                    break;
                case 'secondary':
                    $classes->add('bg-secondary-50');
                    break;
                case 'dark':
                    $classes->add('bg-gray-100 dark');
                    break;
                case 'light':
                    $classes->add('bg-gray-100');
                    break;
            }
        }

        // Size variations (padding)
        if ($this->size) {
            switch ($this->size) {
                case 'xs':
                    $classes->add('py-4');
                    break;
                case 'sm':
                    $classes->add('py-6');
                    break;
                case 'md':
                    $classes->add('py-8');
                    break;
                case 'lg':
                    $classes->add('py-12');
                    break;
                case 'xl':
                    $classes->add('py-16');
                    break;
                case '2xl':
                    $classes->add('py-20');
                    break;
            }
        }

        // Full height
        if ($this->fullHeight) {
            if ($this->fullHeightRespectHeader) {
                $classes->add('min-h-[calc(100vh-theme(spacing.header))]');
            } else {
                $classes->add('min-h-screen');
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

        // Vertical spacing
        if (!$this->noVerticalSpacing && $this->verticalSpacing !== null) {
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
                case 8:
                    $classes->add('space-y-8');
                    break;
                case 10:
                    $classes->add('space-y-10');
                    break;
                case 12:
                    $classes->add('space-y-12');
                    break;
            }
        }

        // Overlay
        if ($this->overlay) {
            $classes->add('before:absolute before:inset-0 before:bg-black/50 dark:before:bg-white/50 before:z-10');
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
            
            $classes->add('bg-cover bg-center bg-no-repeat');
        }

        if ($this->backgroundImage || $this->themeColor) {
            $classes->add('contrast-more:border contrast-more:border-black');
        }

        // Content width
        if ($this->contentWidth !== null) {
            switch ($this->contentWidth) {
                case 'wide':
                    $classes->add('max-w-7xl mx-auto');
                    break;

                case '':
                    $classes->add('max-w-6xl mx-auto');
                    break;
            }
        }

        // Class
        if ($this->class) {
            $classes->add($this->class);
        }

        $attr = new AttributeFactory();
        $attr->add('class', $classes->get());
        $attr->add('data-section-id', $this->sectionId);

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

