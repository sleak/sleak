<?php

namespace App\View\Components\Organizers;

use Illuminate\Support\Facades\Blade;
use Roots\Acorn\View\Component;
use App\Utilities\ClassFactory;
use App\Utilities\AttributeFactory;

class Tabs extends Component
{
    /**
     * Component name.
     *
     * @var string
     */
    public $name = 'tabs';

    /**
     * The computed html attributes for the wrapper element.
     *
     * @var array
     */
    public $attr = [];

    /**
     * Tab IDs for Alpine.js.
     *
     * @var array
     */
    public array $tabIds = [];

    /**
     * The active tab ID on load (resolved from defaultTab).
     *
     * @var string
     */
    public string $activeTabId = '';

    /**
     * HTML attributes for the tablist container (role, aria-label, class).
     *
     * @var string
     */
    public string $tablistAttr = '';

    /**
     * The tabs config.
     *
     * @var array
     */
    protected array $config = [];

    /**
     * Create the component instance.
     */
    public function __construct(
        /**
         * The tab items. Format: [['id' => 'about', 'label' => 'About'], ...]
         *
         * @var array
         */
        public array $tabs = [],

        /**
         * ID of tab to show on load. Default: first tab.
         *
         * @var string|null
         */
        public ?string $defaultTab = null,

        /**
         * Theme color for active tab (primary, secondary, success, warning, danger, gray).
         *
         * @var string|null
         */
        public ?string $themeColor = 'primary',

        /**
         * Additional wrapper classes.
         *
         * @var string|null
         */
        public ?string $class = null,
    ) {
        // Load config once
        $this->config = config('components.tabs', []);

        $this->tabs = $this->normaliseTabs($this->tabs);
        $this->enrichTabsWithClasses();
        $this->tabIds = array_column($this->tabs, 'id');

        if ($this->defaultTab === null && !empty($this->tabIds)) {
            $this->defaultTab = $this->tabIds[0];
        }

        $this->activeTabId = $this->defaultTab ?? '';

        $this->tablistAttr = $this->buildTablistAttributes();
        $this->attr = $this->buildAttributes();
    }

    /**
     * Normalise tabs array.
     */
    protected function normaliseTabs(array $tabs): array
    {
        $normalised = [];

        foreach ($tabs as $tab) {
            if (is_array($tab) && isset($tab['id'], $tab['label'])) {
                $normalised[] = [
                    'id' => $tab['id'],
                    'label' => $tab['label'],
                    'icon' => $tab['icon'] ?? null,
                ];
            }
        }

        return $normalised;
    }

    /**
     * Add active and inactive classes to each tab.
     */
    protected function enrichTabsWithClasses(): void
    {
        $activeClasses = $this->buildActiveClasses();
        $inactiveClasses = $this->buildInactiveClasses();

        foreach ($this->tabs as &$tab) {
            $tab['activeClasses'] = $activeClasses;
            $tab['inactiveClasses'] = $inactiveClasses;
            $tab['iconHtml'] = $this->resolveIcon($tab['icon'] ?? null);
        }
    }

    /**
     * Convert icon definitions into HTML string.
     */
    protected function resolveIcon(mixed $icon): ?string
    {
        if (empty($icon) || !is_string($icon)) {
            return null;
        }

        $trimmed = trim($icon);

        if ($trimmed === '') {
            return null;
        }

        if (str_starts_with($trimmed, '<svg') || str_starts_with($trimmed, '<span') || str_starts_with($trimmed, '<i')) {
            return $trimmed;
        }

        if (str_starts_with($trimmed, 'far-') || str_starts_with($trimmed, 'fas-') || str_starts_with($trimmed, 'fab-')) {
            return Blade::render(sprintf('<x-%s class="size-4 shrink-0" />', $trimmed));
        }

        return Blade::render(sprintf('@svg("%s", \'size-4 shrink-0\')', $trimmed));
    }

    /**
     * Build tab button classes for active state.
     */
    protected function buildActiveClasses(): string
    {
        $classes = new ClassFactory();

        $classes->apply($this->config['active']['base'] ?? '');

        if ($this->themeColor && isset($this->config['themeColors'][$this->themeColor])) {
            $classes->apply($this->config['themeColors'][$this->themeColor]);
        } else {
            $classes->apply($this->config['active']['default'] ?? 'bg-gray-100');
        }

        return $classes->get();
    }

    /**
     * Build tab button classes for inactive state.
     */
    protected function buildInactiveClasses(): string
    {
        $classes = new ClassFactory();
        $classes->apply($this->config['inactive']['base'] ?? '');
        return $classes->get();
    }

    /**
     * Build tablist container attributes (role, aria-label, class).
     */
    protected function buildTablistAttributes(): string
    {
        $classes = new ClassFactory();
        $classes->apply($this->config['base'] ?? '');

        $attr = new AttributeFactory();
        $attr->add('role', 'tablist');
        $attr->add('aria-label', __('Tabs', 'sleak'));
        $attr->add('class', $classes->get());

        return $attr->get();
    }

    /**
     * Build the wrapper attributes.
     */
    protected function buildAttributes(): array
    {
        $classes = new ClassFactory();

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
        return $this->view('components.organizers.tabs');
    }
}
