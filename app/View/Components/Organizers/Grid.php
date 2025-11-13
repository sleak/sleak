<?php

namespace App\View\Components\Organizers;

use Roots\Acorn\View\Component;
use App\Utilities\ClassFactory;
use App\Utilities\AttributeFactory;

class Grid extends Component
{
    /**
     * Name.
     *
     * @var string
     */
    public $name = 'grid';

    /**
     * The grid computed html attributes.
     *
     * @var array
     */
    public $attr = [];

    /**
     * The grid config.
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
         * The grid columns
         *
         * @var int|false
         */
        public $cols = false,

        /**
         * The grid columns sm
         *
         * @var int|false
         */
        public $colsSm = false,

        /**
         * The grid columns md
         *
         * @var int|false
         */
        public $colsMd = false,

        /**
         * The grid columns lg
         *
         * @var int|false
         */
        public $colsLg = false,

        /**
         * The grid columns xl
         *
         * @var int|false
         */
        public $colsXl = false,

        /**
         * The grid gap
         *
         * @var int|false
         */
        public $gap = false,

        /**
         * The grid gap sm
         *
         * @var int|false
         */
        public $gapSm = false,

        /**
         * The grid gap md
         *
         * @var int|false
         */
        public $gapMd = false,

        /**
         * The grid gap lg
         *
         * @var int|false
         */
        public $gapLg = false,

        /**
         * The grid gap xl
         *
         * @var int|false
         */
        public $gapXl = false,

        /**
         * The grid align
         *
         * @var string|false
         */
        public $align = false,

        /**
         * The grid fluid
         *
         * @var bool
         */
        public $fluid = false,

        /**
         * The grid class
         *
         * @var string|false
         */
        public $class = false,
    ) {
        $this->config = config('components.grid', []);
        $this->commonConfig = config('components.common', []);
        $this->attr = $this->buildAttributes();
    }

    public function buildAttributes()
    {
        $classes = new ClassFactory();

        // Base grid class
        $classes->apply('grid');

        // Column count (default to 12 if not specified)
        if ($this->cols !== false && isset($this->config['cols']['base'][$this->cols])) {
            $classes->apply($this->config['cols']['base'][$this->cols]);
        } else {
            // Default to 12 columns
            $classes->apply($this->config['cols']['base'][12]);
        }

        // Responsive column counts
        if (isset($this->config['cols']['responsive'])) {
            foreach ($this->config['cols']['responsive'] as $prop => $breakpoint) {
                $value = $this->$prop;
                if ($value !== false && isset($this->config['cols'][$breakpoint][$value])) {
                    $classes->apply($this->config['cols'][$breakpoint][$value]);
                }
            }
        }

        // Gap
        if ($this->gap !== false && ($this->gap === 0 || isset($this->config['gap']['base'][$this->gap]))) {
            $gapClass = $this->gap === 0 ? $this->config['gap']['base'][0] : $this->config['gap']['base'][$this->gap];
            $classes->apply($gapClass);
        }

        // Responsive gaps
        if (isset($this->config['gap']['responsive'])) {
            foreach ($this->config['gap']['responsive'] as $prop => $breakpoint) {
                $value = $this->$prop;
                if ($value !== false && ($value === 0 || isset($this->config['gap'][$breakpoint][$value]))) {
                    $gapClass = $value === 0 ? $this->config['gap'][$breakpoint][0] : $this->config['gap'][$breakpoint][$value];
                    $classes->apply($gapClass);
                }
            }
        }

        // Align
        if ($this->align && isset($this->commonConfig['align'][$this->align])) {
            $classes->apply($this->commonConfig['align'][$this->align]);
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
        return $this->view('components.organizers.grid');
    }
}

