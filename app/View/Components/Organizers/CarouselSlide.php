<?php

namespace App\View\Components\Organizers;

use Roots\Acorn\View\Component;
use Sleak\Support\ClassFactory;
use Sleak\Support\AttributeFactory;

class CarouselSlide extends Component
{
    /**
     * Name.
     *
     * @var string
     */
    public $name = 'carousel-slide';

    /**
     * The carousel slide computed html attributes.
     *
     * @var array
     */
    public $attr = [];

    /**
     * The carousel slide config.
     *
     * @var array
     */
    protected $config;

    /**
     * Create the component instance.
     */
    public function __construct(
        /**
         * The carousel slide root element.
         *
         * @var string
         */
        public $element = 'div',

        /**
         * The carousel slide size
         *
         * @var integer|null
         */
        public $size = null,

        /**
         * The carousel slide size sm
         *
         * @var integer|null
         */
        public $sizeSm = null,

        /**
         * The carousel slide size md
         *
         * @var integer|null
         */
        public $sizeMd = null,

        /**
         * The carousel slide size lg
         *
         * @var integer|null
         */
        public $sizeLg = null,

        /**
         * The carousel slide size xl
         *
         * @var integer|null
         */
        public $sizeXl = null,

        /**
         * The carousel slide class
         *
         * @var integer|false
         */
        public $class = false,
    ) {
        $this->config = config('components.carousel-slide', []);
        $this->attr = $this->buildAttributes();
    }

    public function buildAttributes()
    {
        $classes = new ClassFactory();

        // Base class
        if (isset($this->config['base'])) {
            $classes->apply($this->config['base']);
        }

        // Size
        if ($this->size !== null && isset($this->config['size']['base'][$this->size])) {
            $classes->apply($this->config['size']['base'][$this->size]);
        }

        // Responsive sizes
        if (isset($this->config['size']['responsive'])) {
            foreach ($this->config['size']['responsive'] as $prop => $breakpoint) {
                $value = $this->$prop;
                if ($value !== null && isset($this->config['size'][$breakpoint][$value])) {
                    $classes->apply($this->config['size'][$breakpoint][$value]);
                }
            }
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
        return $this->view('components.organizers.carousel-slide');
    }
}

