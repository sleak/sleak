<?php

namespace App\View\Components\Organizers;

use Illuminate\Support\Str;
use Roots\Acorn\View\Component;
use App\Utilities\ClassFactory;
use App\Utilities\AttributeFactory;

class TabItem extends Component
{
    /**
     * Component name.
     *
     * @var string
     */
    public $name = 'tab-item';

    /**
     * The computed html attributes for the panel element.
     *
     * @var array
     */
    public $attr = [];

    /**
     * Panel ID for ARIA.
     *
     * @var string
     */
    public string $panelId;

    /**
     * Tab button ID for aria-labelledby.
     *
     * @var string
     */
    public string $tabId;

    /**
     * The tab item config.
     *
     * @var array
     */
    protected array $config = [];

    /**
     * Create the component instance.
     */
    public function __construct(
        /**
         * Unique id for this tab. Must match parent's tabs config.
         *
         * @var string
         */
        public string $id,

        /**
         * Custom panel wrapper class.
         *
         * @var string|null
         */
        public ?string $class = null,
    ) {
        // Load config once
        $this->config = config('components.tab-item', []);

        $baseId = Str::slug($id);
        $this->panelId = 'tab-panel-' . $baseId;
        $this->tabId = 'tab-' . $baseId;

        $this->attr = $this->buildAttributes();
    }

    /**
     * Build panel classes.
     */
    protected function buildPanelClasses(): string
    {
        $classes = new ClassFactory();
        $classes->apply($this->config['base'] ?? '');
        $classes->apply($this->config['inner'] ?? '');
        
        return $classes->get();
    }

    /**
     * Build the panel attributes.
     */
    protected function buildAttributes(): array
    {
        $classes = new ClassFactory();
        $classes->apply($this->buildPanelClasses());

        if ($this->class) {
            $classes->add($this->class);
        }

        $attr = new AttributeFactory();
        $attr->add('role', 'tabpanel');
        $attr->add('id', $this->panelId);
        $attr->add('aria-labelledby', $this->tabId);
        $attr->add('tabindex', '0');
        $attr->add('x-cloak', true);
        $attr->add('x-show', "isActive('" . addslashes($this->id) . "')");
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
        return $this->view('components.organizers.tab-item');
    }
}
