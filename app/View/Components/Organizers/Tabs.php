<?php

namespace App\View\Components\Organizers;

use Illuminate\Support\Facades\Blade;
use Sprout\View\Component as SproutComponent;
use Sprout\Component;
use Sprout\Node;
use App\Utilities\ClassFactory;

class Tabs extends SproutComponent
{
    /** @var list<string> */
    public array $tabIds = [];

    public string $activeTabId = '';

    public string $alpineData = '';

    public string $activeClasses = '';

    public string $inactiveClasses = '';

    public string $tablistClasses = '';

    /**
     * @param  list<array{id: string, label: string, icon?: string|null}>  $tabs
     */
    public function __construct(
        public array $tabs = [],
        public ?string $defaultTab = null,
        public ?string $themeColor = 'primary',
        public string|false|null $class = false,
    ) {
        parent::__construct(...func_get_args());
    }

    protected function initialize(...$args): void
    {
        $this->tabs = $this->normaliseTabs($this->tabs);
        $this->tabIds = array_column($this->tabs, 'id');

        if ($this->defaultTab === null && $this->tabIds !== []) {
            $this->defaultTab = $this->tabIds[0];
        }

        $this->activeTabId = $this->defaultTab ?? '';
        $this->activeClasses = $this->buildActiveClasses();
        $this->inactiveClasses = $this->buildInactiveClasses();
        $this->tablistClasses = 'flex items-center gap-6 py-3 overflow-x-auto';

        foreach ($this->tabs as &$tab) {
            $tab['activeClasses'] = $this->activeClasses;
            $tab['inactiveClasses'] = $this->inactiveClasses;
            $tab['iconHtml'] = $this->resolveIcon($tab['icon'] ?? null);
        }
        unset($tab);

        $this->alpineData = 'tabs('.json_encode([
            'tabIds' => $this->tabIds,
            'initial' => $this->activeTabId,
        ], JSON_THROW_ON_ERROR).')';
    }

    /**
     * @param  list<mixed>  $tabs
     * @return list<array{id: string, label: string, icon: string|null}>
     */
    protected function normaliseTabs(array $tabs): array
    {
        $normalised = [];

        foreach ($tabs as $tab) {
            if (is_array($tab) && isset($tab['id'], $tab['label'])) {
                $normalised[] = [
                    'id' => (string) $tab['id'],
                    'label' => (string) $tab['label'],
                    'icon' => isset($tab['icon']) && is_string($tab['icon']) ? $tab['icon'] : null,
                ];
            }
        }

        return $normalised;
    }

    protected function resolveIcon(mixed $icon): ?string
    {
        if (empty($icon) || ! is_string($icon)) {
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

    protected function buildActiveClasses(): string
    {
        $classes = new ClassFactory;
        $classes->apply('inline-flex shrink-0 items-center gap-2 px-5 py-3 rounded font-medium transition-colors duration-150 text-black cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-offset-0');

        $themeColors = [
            'primary' => 'bg-primary-100 focus-visible:ring-primary-500',
            'secondary' => 'bg-secondary-100 focus-visible:ring-secondary-500',
            'success' => 'bg-green-100 focus-visible:ring-green-500',
            'warning' => 'bg-orange-100 focus-visible:ring-orange-500',
            'danger' => 'bg-red-100 focus-visible:ring-red-500',
            'gray' => 'bg-gray-100 focus-visible:ring-gray-500',
        ];

        if ($this->themeColor && isset($themeColors[$this->themeColor])) {
            $classes->apply($themeColors[$this->themeColor]);
        } else {
            $classes->apply('bg-gray-100');
        }

        return $classes->get();
    }

    protected function buildInactiveClasses(): string
    {
        $classes = new ClassFactory;
        $classes->apply('inline-flex shrink-0 items-center gap-2 font-medium text-gray-900 cursor-pointer underline underline-offset-3 hover:text-gray-950 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gray-500 focus-visible:ring-offset-0 py-3 rounded transition-colors duration-150');

        return $classes->get();
    }

    /** @return array<string, mixed> */
    public static function schema(): array
    {
        return Component::make('tabs', tag: 'nav')
            ->slot('content')
            ->attr('data-component', 'tabs')->end()
            ->attr('x-data')->from('alpineData')->end()
            ->xInit('init()')
            ->children([
                Node::make('tablist')->fragment()->holdsNamedSlot('tablist'),
                Node::make('panels', tag: 'div')
                    ->classes('mt-4')
                    ->holdsDefaultSlot(),
            ])
            ->toSchema();
    }
}
