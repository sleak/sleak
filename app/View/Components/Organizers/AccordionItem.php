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
     * The accordion item config.
     *
     * @var array
     */
    protected array $config = [];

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
        // Load config once
        $this->config = config('components.accordion-item', []);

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

        // Base trigger classes from config
        if (isset($this->config['trigger']['base'])) {
            $classes->apply($this->config['trigger']['base']);
        }

        // Boxed variant trigger classes
        if (isset($this->config['trigger']['boxed'])) {
            $boxedValue = $this->boxed ? 'true' : 'false';
            if (isset($this->config['trigger']['boxed'][$boxedValue])) {
                $classes->apply($this->config['trigger']['boxed'][$boxedValue]);
            }
        }

        return $classes->get();
    }

    protected function buildTriggerActiveClasses(): string
    {
        $classes = new ClassFactory();

        // Base trigger active classes from config
        if (isset($this->config['triggerActive']['base'])) {
            $classes->apply($this->config['triggerActive']['base']);
        }

        // Boxed variant trigger active classes
        if (isset($this->config['triggerActive']['boxed'])) {
            $boxedValue = $this->boxed ? 'true' : 'false';
            if (isset($this->config['triggerActive']['boxed'][$boxedValue])) {
                $classes->apply($this->config['triggerActive']['boxed'][$boxedValue]);
            }
        }

        return $classes->get();
    }

    protected function buildIconClasses(): string
    {
        $classes = new ClassFactory();

        // Icon classes from config
        if (isset($this->config['icon'])) {
            $classes->apply($this->config['icon']);
        }

        return $classes->get();
    }

    protected function buildContentClasses(): string
    {
        $classes = new ClassFactory();

        // Base content classes from config
        if (isset($this->config['content']['base'])) {
            $classes->apply($this->config['content']['base']);
        }

        // Boxed variant content classes
        if (isset($this->config['content']['boxed'])) {
            $boxedValue = $this->boxed ? 'true' : 'false';
            if (isset($this->config['content']['boxed'][$boxedValue])) {
                $classes->apply($this->config['content']['boxed'][$boxedValue]);
            }
        }

        return $classes->get();
    }

    protected function buildContentInnerClasses(): string
    {
        $classes = new ClassFactory();

        // Base content inner classes from config
        if (isset($this->config['contentInner']['base'])) {
            $classes->apply($this->config['contentInner']['base']);
        }

        // Boxed variant content inner classes
        if (isset($this->config['contentInner']['boxed'])) {
            $boxedValue = $this->boxed ? 'true' : 'false';
            if (isset($this->config['contentInner']['boxed'][$boxedValue])) {
                $classes->apply($this->config['contentInner']['boxed'][$boxedValue]);
            }
        }

        return $classes->get();
    }

    public function buildAttributes()
    {
        $classes = new ClassFactory();

        // Base accordion item classes from config
        if (isset($this->config['base'])) {
            $classes->apply($this->config['base']);
        }

        // Boxed variant classes
        if (isset($this->config['boxed'])) {
            $boxedValue = $this->boxed ? 'true' : 'false';
            if (isset($this->config['boxed'][$boxedValue])) {
                $classes->apply($this->config['boxed'][$boxedValue]);
            }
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