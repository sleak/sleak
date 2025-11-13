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
     * The section config.
     *
     * @var array
     */
    protected $config;

    /**
     * The common config.
     *
     * @var array
     */
    protected $commonConfig;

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
         * The segment min height
         *
         * @var string
         */
        public $minHeight = null,

        /**
         * The segment min height small
         *
         * @var string
         */
        public $minHeightSm = null,

        /**
         * The segment min height medium
         *
         * @var string
         */
        public $minHeightMd = null,

        /**
         * The segment min height large
         *
         * @var string
         */
        public $minHeightLg = null,

        /**
         * The segment min height extra large
         *
         * @var string
         */
        public $minHeightXl = null,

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
        $this->config = config('components.section', []);
        $this->commonConfig = config('components.common', []);
        $this->attr = $this->buildAttributes();
    }

    public function buildAttributes()
    {
        $classes = new ClassFactory();
        $styles = new InlineStyleFactory();

        // Base section classes
        if (isset($this->config['base'])) {
            $classes->apply($this->config['base']);
        }

        // Theme color
        if ($this->themeColor && isset($this->config['themeColor'][$this->themeColor])) {
            $classes->apply($this->config['themeColor'][$this->themeColor]);
        }

        // Size variations (padding)
        if ($this->size && isset($this->config['size'][$this->size])) {
            $classes->apply($this->config['size'][$this->size]);
        }

        // Full height
        if ($this->fullHeight) {
            if ($this->fullHeightRespectHeader && isset($this->config['fullHeight']['withHeader'])) {
                $classes->apply($this->config['fullHeight']['withHeader']);
            } else if (isset($this->config['fullHeight']['withoutHeader'])) {
                $classes->apply($this->config['fullHeight']['withoutHeader']);
            }
        } else {
            // Min height (only when full height is disabled)
            // Base min height
            if ($this->minHeight !== null && $this->minHeight !== '') {
                if (isset($this->config['minHeight']['base'][$this->minHeight])) {
                    $classes->apply($this->config['minHeight']['base'][$this->minHeight]);
                }
            }

            // Responsive min height
            if (isset($this->config['minHeight']['responsive'])) {
                $responsiveProps = [
                    'minHeightSm' => 'sm',
                    'minHeightMd' => 'md',
                    'minHeightLg' => 'lg',
                    'minHeightXl' => 'xl',
                ];

                foreach ($responsiveProps as $prop => $breakpoint) {
                    $value = $this->$prop;
                    if ($value !== null && $value !== '') {
                        if (isset($this->config['minHeight'][$breakpoint][$value])) {
                            $classes->apply($this->config['minHeight'][$breakpoint][$value]);
                        }
                    }
                }
            }
        }

        // Justify content (for flexbox)
        if ($this->justify && isset($this->commonConfig['justify'][$this->justify])) {
            $classes->apply($this->commonConfig['justify'][$this->justify]);
        }

        // Align items (vertical alignment for flexbox)
        if ($this->align && isset($this->commonConfig['verticalAlign'][$this->align])) {
            $classes->apply($this->commonConfig['verticalAlign'][$this->align]);
        }

        if ($this->justify || $this->align) {
            if (isset($this->config['flex'])) {
                $classes->apply($this->config['flex']);
            }
        }

        // Vertical spacing (using space-y-* for Laravel)
        if (!$this->noVerticalSpacing && $this->verticalSpacing !== null) {
            if (isset($this->commonConfig['verticalSpacing'][$this->verticalSpacing])) {
                $classes->apply($this->commonConfig['verticalSpacing'][$this->verticalSpacing]);
            }
        }

        // Overlay
        if ($this->overlay) {
            if (isset($this->config['overlayBase'])) {
                $classes->apply($this->config['overlayBase']);
            }

            if (isset($this->config['overlay'][$this->overlay])) {
                $classes->apply($this->config['overlay'][$this->overlay]);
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
            
            if (isset($this->config['backgroundImage'])) {
                $classes->apply($this->config['backgroundImage']);
            }
        }

        if (($this->backgroundImage || $this->themeColor) && $this->contentWidth !== 'full') {
            if (isset($this->config['contrastBorder'])) {
                $classes->apply($this->config['contrastBorder']);
            }
        }

        // Content width
        if ($this->contentWidth !== null && isset($this->config['contentWidth'][$this->contentWidth])) {
            $classes->apply($this->config['contentWidth'][$this->contentWidth]);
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

