<?php

namespace App\View\Components\UI;

use App\Utilities\AttributeFactory;
use App\Utilities\ClassFactory;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Blade;
use Roots\Acorn\View\Component;

class Dropdown extends Component
{
    /**
     * Component name for data attributes.
     */
    public string $name = 'dropdown';

    /**
     * Unique ID for this dropdown instance.
     */
    public string $uniqueId = '';

    /**
     * Menu ID for aria-controls.
     */
    public string $menuId = '';

    /**
     * Menu sections.
     *
     * @var array<int, array<string, mixed>>
     */
    public array $menuSections = [];

    /**
     * Trigger button class attribute HTML.
     */
    public string $triggerAttrHtml = '';

    /**
     * Dropdown wrapper attributes for merge.
     *
     * @var array<string, mixed>
     */
    public array $wrapperAttr = [];

    /**
     * Dropdown menu attribute HTML.
     */
    public string $menuAttrHtml = '';

    /**
     * Create the component instance.
     */
    public function __construct(
        /**
         * Menu sections with items (each item requires label, link, icon optional).
         *
         * @var array<int, array<string, mixed>>
         */
        public array $menuItems = [],

        /**
         * Menu alignment relative to trigger: start | center | end.
         */
        public string $align = 'start',

        /**
         * Whether trigger should render combobox-like border & padding.
         */
        public bool $showBorderPadding = true,

        /**
         * Default trigger label when trigger slot not supplied.
         */
        public string $triggerLabel = '',

        /**
         * Additional classes for the outer wrapper.
         */
        public string $class = '',
    ) {
        // Generate unique IDs for ARIA relationships
        $this->uniqueId = 'dropdown-' . uniqid();
        $this->menuId = $this->uniqueId . '-menu';

        $this->menuSections = $this->normaliseMenuSections($this->menuItems);

        if ($this->triggerLabel === '') {
            $this->triggerLabel = __('Dropdown Menu', 'sleak');
        }

        $this->wrapperAttr = $this->buildWrapperAttributes();
        $this->triggerAttrHtml = $this->buildTriggerAttributes();
        $this->menuAttrHtml = $this->buildMenuAttributes();
    }

    /**
     * Normalise menu sections/items for consistent template handling.
     *
     * @param  array<int, mixed>  $sections
     * @return array<int, array<string, mixed>>
     */
    protected function normaliseMenuSections(array $sections): array
    {
        $normalised = [];

        foreach ($sections as $section) {
            $items = [];

            foreach (Arr::get($section, 'items', []) as $item) {
                if (!is_array($item)) {
                    continue;
                }

                $label = trim((string) Arr::get($item, 'label'));
                $link = Arr::get($item, 'link', []);

                if ($label === '') {
                    continue;
                }

                if (is_string($link)) {
                    $link = ['href' => $link];
                }

                $items[] = [
                    'label' => $label,
                    'link' => is_array($link) ? $link : [],
                    'icon' => $this->resolveIcon(Arr::get($item, 'icon')),
                ];
            }

            if (!empty($items)) {
                $normalised[] = [
                    'label' => Arr::get($section, 'label'),
                    'items' => $items,
                ];
            }
        }

        return $normalised;
    }

    /**
     * Build wrapper attributes.
     */
    protected function buildWrapperAttributes(): array
    {
        $classes = new ClassFactory();
        $classes->apply('relative w-fit');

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
     * Build trigger button attributes.
     */
    protected function buildTriggerAttributes(): string
    {
        $classes = new ClassFactory();
        $classes->apply('inline-flex items-center whitespace-nowrap transition focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2');

        if ($this->showBorderPadding) {
            $classes->apply('border border-gray-300 gap-2 contrast-more:border-black rounded-lg bg-white px-4 py-2.5 text-sm text-gray-900 hover:bg-gray-50 focus-visible:ring-primary-500 focus-visible:ring-2 focus-visible:ring-offset-1 ring-offset-white');
        } else {
            $classes->apply('px-0 py-0 text-sm gap-1 font-bold text-black');
        }

        $attr = new AttributeFactory();
        $attr->add('type', 'button');
        $attr->add('class', $classes->get());
        $attr->add('aria-haspopup', 'true');
        $attr->add('aria-controls', $this->menuId);
        $attr->add('aria-expanded', 'false');

        return $attr->get();
    }

    /**
     * Build dropdown menu attributes based on alignment.
     */
    protected function buildMenuAttributes(): string
    {
        $classes = new ClassFactory();
        $classes->apply('absolute z-100 top-full mt-1 min-w-56 flex max-h-70 flex-col overflow-hidden overflow-y-auto border bg-white rounded-lg shadow-lg p-2');
        $classes->apply('border-gray-300 contrast-more:border-black');
        $classes->apply('dark:bg-gray-900 dark:border-gray-800 dark:text-white');
        
        $align = match ($this->align) {
            'center' => 'left-1/2 -translate-x-1/2',
            'end' => 'right-0',
            default => 'left-0',
        };

        $classes->apply($align);

        $attr = new AttributeFactory();
        $attr->add('class', $classes->get());
        $attr->add('role', 'menu');
        $attr->add('id', $this->menuId);
        $attr->add('aria-label', __('Dropdown menu', 'sleak'));

        return $attr->get();
    }

    /**
     * Render the component view.
     */
    public function render()
    {
        return $this->view('components.ui.dropdown');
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

        if (str_starts_with($trimmed, '<svg')) {
            return $trimmed;
        }

        if (str_starts_with($trimmed, '<span') || str_starts_with($trimmed, '<i')) {
            return $trimmed;
        }

        if (str_contains($trimmed, 'heroicon-')) {
            return Blade::render(sprintf('<x-%s class="w-full h-full" />', $trimmed));
        }

        return Blade::render(sprintf('@svg("%s")', $trimmed));
    }
}


