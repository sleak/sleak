<?php

namespace App\View\Components\Organizers;

use Roots\Acorn\View\Component;
use Sleak\Support\ClassFactory;
use Sleak\Support\AttributeFactory;

class Carousel extends Component
{
    /**
     * Name.
     *
     * @var string
     */
    public $name = 'carousel';

    /**
     * The carousel computed html attributes.
     *
     * @var array
     */
    public $attr = [];

    /**
     * Unique ID for this carousel instance.
     *
     * @var string
     */
    public $uniqueId = '';

    /**
     * The processed embla options with breakpoints.
     *
     * @var array
     */
    public $emblaOptions = [];

    /**
     * Create the component instance.
     */
    public function __construct(
        /**
         * The embla carousel options
         *
         * @var array
         */
        public $options = [],

        /**
         * Breakpoint-specific options for sm (40rem+)
         *
         * @var array
         */
        public $sm = [],

        /**
         * Breakpoint-specific options for md (48rem+)
         *
         * @var array
         */
        public $md = [],

        /**
         * Breakpoint-specific options for lg (64rem+)
         *
         * @var array
         */
        public $lg = [],

        /**
         * Breakpoint-specific options for xl (80rem+)
         *
         * @var array
         */
        public $xl = [],

        /**
         * Breakpoint-specific options for 2xl (96rem+)
         *
         * @var array
         */
        public $xxl = [],

        /**
         * Show navigation arrows
         *
         * @var bool
         */
        public $showArrows = true,

        /**
         * Show dot indicators
         *
         * @var bool
         */
        public $showDots = true,

        /**
         * Show progress indicator
         *
         * @var bool
         */
        public $showProgress = false,

        /**
         * The carousel class
         *
         * @var string|false
         */
        public $class = false,

        /**
         * The carousel container element (the sliding track with data-embla-container).
         *
         * @var string
         */
        public $element = 'div',
    ) {
        $this->uniqueId = 'carousel-' . uniqid();
        $this->emblaOptions = $this->buildEmblaOptions();
        $this->attr = $this->buildAttributes();
    }

    /**
     * Build Embla options with Tailwind breakpoints converted to media queries.
     *
     * @return array
     */
    protected function buildEmblaOptions()
    {
        $options = $this->options ?: [];
        $breakpoints = [];

        // Tailwind breakpoint mappings to media queries
        $breakpointMap = [
            'sm' => '(min-width: 40rem)',
            'md' => '(min-width: 48rem)',
            'lg' => '(min-width: 64rem)',
            'xl' => '(min-width: 80rem)',
            'xxl' => '(min-width: 96rem)',
        ];

        // Add breakpoint-specific options
        foreach (['sm', 'md', 'lg', 'xl', 'xxl'] as $bp) {
            if (!empty($this->$bp)) {
                $breakpoints[$breakpointMap[$bp]] = $this->$bp;
            }
        }

        // Merge breakpoints into options if any exist
        if (!empty($breakpoints)) {
            $options['breakpoints'] = $breakpoints;
        }

        return $options;
    }

    public function buildAttributes()
    {
        $classes = new ClassFactory();

        // Base carousel wrapper class
        $classes->apply('xl:overflow-x-clip');

        // Custom class
        if ($this->class) {
            $classes->add($this->class);
        }

        $attr = new AttributeFactory();
        $attr->add('class', $classes->get());

        if ($this->name) {
            $attr->add('data-component', $this->name);
        }

        // Add embla options as JSON (with breakpoints processed)
        $attr->data('embla-options', $this->emblaOptions);

        // Add unique ID
        $attr->data('embla-id', $this->uniqueId);

        // Add navigation flags
        $attr->data('show-arrows', $this->showArrows ? 'true' : 'false');
        $attr->data('show-dots', $this->showDots ? 'true' : 'false');
        $attr->data('show-progress', $this->showProgress ? 'true' : 'false');

        return $attr->toArray();
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\View\View|string
     */
    public function render()
    {
        return $this->view('components.organizers.carousel');
    }
}

