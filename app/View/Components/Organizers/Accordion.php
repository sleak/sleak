<?php

namespace App\View\Components\Organizers;

use Illuminate\Support\Str;
use Roots\Acorn\View\Component;
use App\Utilities\ClassFactory;
use App\Utilities\AttributeFactory;

class Accordion extends Component
{
    /**
     * Name.
     *
     * @var string
     */
    public $name = 'accordion';

    /**
     * The accordion computed html attributes.
     *
     * @var array
     */
    public $attr = [];

    /**
     * Unique accordion id used for aria attributes.
     *
     * @var string
     */
    public string $id;

    /**
     * The accordion config.
     *
     * @var array
     */
    protected array $config = [];

    /**
     * Create the component instance.
     */
    public function __construct(
        /**
         * Allow only a single accordion item to be open at a time.
         *
         * @var bool
         */
        public bool $single = false,

        /**
         * Add FAQ schema markup (itemscope itemtype="https://schema.org/FAQPage").
         * Only enable for accordions displaying Q&A content.
         *
         * @var bool
         */
        public bool $faq = false,

        /**
         * Custom wrapper classes supplied by the caller.
         *
         * @var string|null
         */
        public ?string $class = null,
    ) {
        // Load config once
        $this->config = config('components.accordion', []);

        $this->id = 'accordion-' . Str::uuid()->toString();
        $this->attr = $this->buildAttributes();
    }

    public function buildAttributes()
    {
        $classes = new ClassFactory();

        // Base accordion classes from config
        if (isset($this->config['base'])) {
            $classes->apply($this->config['base']);
        }

        if ($this->class) {
            $classes->add($this->class);
        }

        $attr = new AttributeFactory();
        $attr->add('class', $classes->get());
        $attr->add('data-accordion-id', $this->id);
        $attr->add('data-single', $this->single ? 'true' : 'false');

        if ($this->name) {
            $attr->add('data-component', $this->name);
        }

        if ($this->faq) {
            $attr->add('itemscope', null);
            $attr->add('itemtype', 'https://schema.org/FAQPage');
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
        return $this->view('components.organizers.accordion');
    }
}


