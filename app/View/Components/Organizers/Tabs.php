<?php

namespace App\View\Components\Organizers;

use Sleak\Parity\View\Component as ParityComponent;
use Sleak\Parity\Component;
use Sleak\Parity\Node;
use Sleak\Support\ClassFactory;

class Tabs extends ParityComponent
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
    ) {}

    protected function prepare(): void
    {
        $this->tabs = $this->normaliseTabs($this->tabs);
        $this->tabIds = array_column($this->tabs, 'id');

        if ($this->defaultTab === null && $this->tabIds !== []) {
            $this->defaultTab = $this->tabIds[0];
        }

        $this->activeTabId = $this->defaultTab ?? '';
        $this->activeClasses = $this->buildActiveClasses();
        $this->inactiveClasses = $this->buildInactiveClasses();
        $this->tablistClasses = 'flex items-center gap-relaxed py-3 overflow-x-auto';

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

        try {
            return svg($trimmed, 'size-4 shrink-0')->toHtml();
        } catch (\Throwable) {
            return null;
        }
    }

    protected function buildActiveClasses(): string
    {
        $classes = new ClassFactory;
        $classes->add('inline-flex shrink-0 items-center gap-compact px-5 py-3 rounded-subtle font-medium transition-colors duration-150 text-contrast cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-offset-0');

        $themeColors = [
            'primary' => 'bg-brand-primary-subtle focus-visible:ring-accent',
            'secondary' => 'bg-brand-secondary-subtle focus-visible:ring-brand-secondary',
            'success' => 'bg-brand-success-subtle focus-visible:ring-brand-success',
            'warning' => 'bg-brand-warning-subtle focus-visible:ring-brand-warning',
            'danger' => 'bg-brand-error-subtle focus-visible:ring-brand-error',
            'gray' => 'bg-subtle focus-visible:ring-border-subtle',
        ];

        if ($this->themeColor && isset($themeColors[$this->themeColor])) {
            $classes->add($themeColors[$this->themeColor]);
        } else {
            $classes->add('bg-subtle');
        }

        return $classes->get();
    }

    protected function buildInactiveClasses(): string
    {
        $classes = new ClassFactory;
        $classes->add('inline-flex shrink-0 items-center gap-compact font-medium text-primary cursor-pointer underline underline-offset-3 hover:text-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-border-subtle focus-visible:ring-offset-0 py-3 rounded-subtle transition-colors duration-150');

        return $classes->get();
    }

    /** @return array<string, mixed> */
    public static function compose(): array
    {
        return Component::make('tabs', tag: 'nav')
            ->attr('data-component', 'tabs')->end()
            ->attr('x-data')->from('alpineData')->end()
            ->children([
                Node::make('tablist')->fragment()->slot('tablist'),
                Node::make('panels', tag: 'div')
                    ->classes('mt-4')
                    ->slot(),
            ])
            ->toSchema();
    }
}
