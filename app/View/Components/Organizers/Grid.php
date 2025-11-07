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
        $this->attr = $this->buildAttributes();
    }

    public function buildAttributes()
    {
        $classes = new ClassFactory();

        // Base grid class
        $classes->apply('grid');

        // Column count (default to 12 if not specified)
        if ($this->cols !== false && isset($this->config['cols'][$this->cols])) {
            $classes->apply($this->config['cols'][$this->cols]);
        } else {
            // Default to 12 columns
            $classes->apply($this->config['cols'][12]);
        }

        // Responsive column counts
        $responsiveCols = [
            'colsSm' => 'colsSm',
            'colsMd' => 'colsMd',
            'colsLg' => 'colsLg',
            'colsXl' => 'colsXl',
        ];

        foreach ($responsiveCols as $prop => $configKey) {
            $value = $this->$prop;
            if ($value !== false && isset($this->config[$configKey][$value])) {
                $classes->apply($this->config[$configKey][$value]);
            }
        }

        // Gap
        if ($this->gap !== false && ($this->gap === 0 || isset($this->config['gap'][$this->gap]))) {
            $gapClass = $this->gap === 0 ? $this->config['gap'][0] : $this->config['gap'][$this->gap];
            $classes->apply($gapClass);
        }

        // Responsive gaps
        $responsiveGaps = [
            'gapSm' => 'gapSm',
            'gapMd' => 'gapMd',
            'gapLg' => 'gapLg',
            'gapXl' => 'gapXl',
        ];

        foreach ($responsiveGaps as $prop => $configKey) {
            $value = $this->$prop;
            if ($value !== false && ($value === 0 || isset($this->config[$configKey][$value]))) {
                $gapClass = $value === 0 ? $this->config[$configKey][0] : $this->config[$configKey][$value];
                $classes->apply($gapClass);
            }
        }

        // Align
        if ($this->align && isset($this->config['align'][$this->align])) {
            $classes->apply($this->config['align'][$this->align]);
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

