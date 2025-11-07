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
         * Custom wrapper classes supplied by the caller.
         *
         * @var string|null
         */
        public ?string $class = null,
    ) {
        $this->id = 'accordion-' . Str::uuid()->toString();
        $this->attr = $this->buildAttributes();
    }

    public function buildAttributes()
    {
        $classes = new ClassFactory();

        // Base accordion classes
        $classes->apply('w-full divide-y divide-gray-200 contrast-more:divide-black');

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


