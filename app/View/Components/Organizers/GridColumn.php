<?php

namespace App\View\Components\Organizers;

use Roots\Acorn\View\Component;
use App\Utilities\ClassFactory;
use App\Utilities\AttributeFactory;

class GridColumn extends Component
{
    /**
     * Name.
     *
     * @var string
     */
    public $name = 'grid-column';

    /**
     * The grid column computed html attributes.
     *
     * @var array
     */
    public $attr = [];

    /**
     * The grid column config.
     *
     * @var array
     */
    protected $config;

    /**
     * Create the component instance.
     */
    public function __construct(
        /**
         * The grid column size
         *
         * @var int|null
         */
        public $size = null,

        /**
         * The grid column size sm
         *
         * @var int|null
         */
        public $sizeSm = null,

        /**
         * The grid column size md
         *
         * @var int|null
         */
        public $sizeMd = null,

        /**
         * The grid column size lg
         *
         * @var int|null
         */
        public $sizeLg = null,

        /**
         * The grid column size xl
         *
         * @var int|null
         */
        public $sizeXl = null,

        /**
         * The grid column start
         *
         * @var int|null
         */
        public $start = null,

        /**
         * The grid column start sm
         *
         * @var int|null
         */
        public $startSm = null,

        /**
         * The grid column start md
         *
         * @var int|null
         */
        public $startMd = null,

        /**
         * The grid column start lg
         *
         * @var int|null
         */
        public $startLg = null,

        /**
         * The grid column start xl
         *
         * @var int|null
         */
        public $startXl = null,

        /**
         * The grid column order
         *
         * @var string|int|null
         */
        public $order = null,

        /**
         * The grid column order sm
         *
         * @var string|int|null
         */
        public $orderSm = null,

        /**
         * The grid column order md
         *
         * @var string|int|null
         */
        public $orderMd = null,

        /**
         * The grid column order lg
         *
         * @var string|int|null
         */
        public $orderLg = null,

        /**
         * The grid column order xl
         *
         * @var string|int|null
         */
        public $orderXl = null,

        /**
         * The grid column vertical spacing
         *
         * @var int
         */
        public $verticalSpacing = 4,

        /**
         * The grid column no vertical spacing
         *
         * @var bool
         */
        public $noVerticalSpacing = false,

        /**
         * The grid column align
         *
         * @var string|false
         */
        public $align = false,

        /**
         * The grid column justify
         *
         * @var string|false
         */
        public $justify = false,

        /**
         * The grid column text align
         *
         * @var string|false
         */
        public $textAlign = false,

        /**
         * The grid column class
         *
         * @var string|false
         */
        public $class = false,
    ) {
        $this->config = config('components.grid-column', []);
        $this->attr = $this->buildAttributes();
    }

    public function buildAttributes()
    {
        $classes = new ClassFactory();

        // Size
        if ($this->size !== null && isset($this->config['size'][$this->size])) {
            $classes->apply($this->config['size'][$this->size]);
        }

        // Responsive sizes
        $responsiveSizes = [
            'sizeSm' => 'sizeSm',
            'sizeMd' => 'sizeMd',
            'sizeLg' => 'sizeLg',
            'sizeXl' => 'sizeXl',
        ];

        foreach ($responsiveSizes as $prop => $configKey) {
            $value = $this->$prop;
            if ($value !== null && isset($this->config[$configKey][$value])) {
                $classes->apply($this->config[$configKey][$value]);
            }
        }

        // Start
        if ($this->start !== null && isset($this->config['start'][$this->start])) {
            $classes->apply($this->config['start'][$this->start]);
        }

        // Responsive starts
        $responsiveStarts = [
            'startSm' => 'startSm',
            'startMd' => 'startMd',
            'startLg' => 'startLg',
            'startXl' => 'startXl',
        ];

        foreach ($responsiveStarts as $prop => $configKey) {
            $value = $this->$prop;
            if ($value !== null && isset($this->config[$configKey][$value])) {
                $classes->apply($this->config[$configKey][$value]);
            }
        }

        // Order
        if ($this->order !== null && isset($this->config['order'][$this->order])) {
            $classes->apply($this->config['order'][$this->order]);
        }

        // Responsive orders
        $responsiveOrders = [
            'orderSm' => 'orderSm',
            'orderMd' => 'orderMd',
            'orderLg' => 'orderLg',
            'orderXl' => 'orderXl',
        ];

        foreach ($responsiveOrders as $prop => $configKey) {
            $value = $this->$prop;
            if ($value !== null && isset($this->config[$configKey][$value])) {
                $classes->apply($this->config[$configKey][$value]);
            }
        }

        // Vertical spacing
        if (!$this->noVerticalSpacing && $this->verticalSpacing !== null) {
            if (isset($this->config['verticalSpacing'][$this->verticalSpacing])) {
                $classes->apply($this->config['verticalSpacing'][$this->verticalSpacing]);
            }
        }

        // Align
        if ($this->align && isset($this->config['align'][$this->align])) {
            $classes->apply($this->config['align'][$this->align]);
        }

        // Justify
        if ($this->justify && isset($this->config['justify'][$this->justify])) {
            $classes->apply($this->config['justify'][$this->justify]);
        }

        // Text align
        if ($this->textAlign && isset($this->config['textAlign'][$this->textAlign])) {
            $classes->apply($this->config['textAlign'][$this->textAlign]);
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
        return $this->view('components.organizers.grid-column');
    }
}

