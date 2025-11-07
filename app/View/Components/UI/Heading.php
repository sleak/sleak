<?php

namespace App\View\Components\UI;

use Roots\Acorn\View\Component;
use App\Utilities\ClassFactory;
use App\Utilities\AttributeFactory;

class Heading extends Component
{
    /**
     * Name.
     *
     * @var string
     */
    public $name = 'heading';

    /**
     * The heading computed html attributes.
     *
     * @var array
     */
    public $attr = [];

    /**
     * The heading config.
     *
     * @var array
     */
    protected $config;

    /**
     * Create the component instance.
     */
    public function __construct(
        /**
         * The heading level (1-6)
         *
         * @var int
         */
        public $level = 2,

        /**
         * The heading size
         *
         * @var string|false
         */
        public $size = false,

        /**
         * The heading class
         *
         * @var string|false
         */
        public $class = false,
    ) {
        // Ensure level is between 1 and 6
        $this->level = max(1, min(6, (int) $this->level));
        
        $this->config = config('components.heading', []);
        $this->attr = $this->buildAttributes();
    }

    public function buildAttributes()
    {
        $classes = new ClassFactory();

        $classes->apply('tracking-tight text-balance');

        // Get size class - use size prop if provided, otherwise use level-based default
        if ($this->size !== false && isset($this->config['sizes'][$this->size])) {
            $classes->apply($this->config['sizes'][$this->size]);
        } elseif (isset($this->config['levels'][$this->level])) {
            $classes->apply($this->config['levels'][$this->level]);
        }

        // Add custom class if provided
        if ($this->class) {
            $classes->apply($this->class);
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
        return $this->view('components.ui.heading');
    }
}

