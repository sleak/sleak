<?php

namespace App\View\Components\Organizers;

use Illuminate\Support\Str;
use Roots\Acorn\View\Component;
use App\Utilities\ClassFactory;
use App\Utilities\AttributeFactory;

class AccordionItem extends Component
{
    /**
     * Name.
     *
     * @var string
     */
    public $name = 'accordion-item';

    /**
     * The accordion item computed html attributes.
     *
     * @var array
     */
    public $attr = [];

    /**
     * Panel and trigger IDs.
     */
    public string $panelId;
    public string $triggerId;

    /**
     * Trigger classes (base and active).
     */
    public string $triggerClasses = '';
    public string $triggerActiveClasses = '';
    public string $iconClasses = '';
    public string $contentClasses = '';
    public string $contentInnerClasses = '';

    /**
     * Create the component instance.
     */
    public function __construct(
        /**
         * The accordion item title used when no trigger slot is provided.
         *
         * @var string|null
         */
        public ?string $title = null,

        /**
         * Unique id for this item. When omitted one will be generated.
         *
         * @var string|null
         */
        public ?string $id = null,

        /**
         * Whether the item is expanded by default.
         *
         * @var bool
         */
        public bool $open = false,

        /**
         * Render item with boxed styling.
         *
         * @var bool
         */
        public bool $boxed = true,

        /**
         * Custom item wrapper class.
         *
         * @var string|null
         */
        public ?string $class = null,
    ) {
        $baseId = Str::slug($this->id ?: Str::uuid()->toString());
        $this->panelId = 'accordion-panel-' . $baseId;
        $this->triggerId = 'accordion-trigger-' . $baseId;

        $this->triggerClasses = $this->buildTriggerClasses();
        $this->triggerActiveClasses = $this->buildTriggerActiveClasses();
        $this->iconClasses = $this->buildIconClasses();
        $this->contentClasses = $this->buildContentClasses();
        $this->contentInnerClasses = $this->buildContentInnerClasses();

        $this->attr = $this->buildAttributes();
    }

    protected function buildTriggerClasses(): string
    {
        $classes = new ClassFactory();
        $classes->apply('flex w-full items-center justify-between gap-4 text-left font-medium transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary-500');

        $classes->apply('focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary-500 focus-visible:ring-inset focus-visible:ring-offset-0');

        if ($this->boxed) {
            $classes->apply('px-5 py-4 text-gray-800 bg-white hover:bg-gray-100/70 focus-visible:ring-2');
        } else {
            $classes->apply('px-0 py-3 text-gray-800 hover:text-gray-900 focus-visible:ring-offset-0');
        }

        return $classes->get();
    }

    protected function buildTriggerActiveClasses(): string
    {
        $classes = new ClassFactory();
        $classes->apply('font-semibold text-gray-900');

        if ($this->boxed) {
            $classes->apply('!bg-gray-100/70');
        }

        return $classes->get();
    }

    protected function buildIconClasses(): string
    {
        $classes = new ClassFactory();
        $classes->apply('size-5 shrink-0 transition-transform duration-200 text-current/70');

        return $classes->get();
    }

    protected function buildContentClasses(): string
    {
        $classes = new ClassFactory();
        $classes->apply('w-full');

        if ($this->boxed) {
            $classes->apply('px-5 pt-0');
        } else {
            $classes->apply('px-0 pt-0');
        }

        return $classes->get();
    }

    protected function buildContentInnerClasses(): string
    {
        $classes = new ClassFactory();
        $classes->apply('text-sm leading-relaxed space-y-3 text-gray-600');

        if ($this->boxed) {
            $classes->apply('py-5');
        } else {
            $classes->apply('pb-4');
        }

        return $classes->get();
    }

    public function buildAttributes()
    {
        $classes = new ClassFactory();
        $classes->apply('relative');

        if ($this->boxed) {
            $classes->apply('overflow-hidden border border-gray-200 bg-white text-gray-900 shadow-sm');
            $classes->apply('first:rounded-t-xl last:rounded-b-xl');
            $classes->apply('first:border-t last:border-b');
            $classes->apply('-mt-px first:mt-0');
            $classes->apply('contrast-more:border-black');
        } else {
            $classes->apply('bg-transparent text-gray-900');
        }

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
        return $this->view('components.organizers.accordion-item');
    }
}


