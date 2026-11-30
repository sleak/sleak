<?php

namespace App\View\Components\Organizers\Tabs;

use Sleak\Parity\View\Component as ParityComponent;
use Sleak\Parity\Component;
use Sleak\Parity\Node;
use Sleak\Parity\Render\SchemaRenderer;

class Tabs extends ParityComponent
{
    /** @var list<string> */
    public array $tabIds = [];

    public string $activeTabId = '';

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
        $classes = $this->classesFromSchema();
        $this->activeClasses = $classes['active'];
        $this->inactiveClasses = $classes['idle'];
        $this->tablistClasses = $classes['tablist'];

        foreach ($this->tabs as &$tab) {
            $tab['activeClasses'] = $this->activeClasses;
            $tab['inactiveClasses'] = $this->inactiveClasses;
            $tab['iconHtml'] = $this->resolveIcon($tab['icon'] ?? null);
        }
        unset($tab);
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

    /**
     * @return array{active: string, idle: string, tablist: string}
     */
    protected function classesFromSchema(): array
    {
        $renderer = app(SchemaRenderer::class);
        $children = $this->schema['children'] ?? [];
        $option = is_array($children['option'] ?? null) ? $children['option'] : [];
        $tablist = is_array($children['tablist'] ?? null) ? $children['tablist'] : [];

        return [
            'active' => (string) ($renderer->renderComponentAttributes($option, [
                'selected' => true,
                'themeColor' => $this->themeColor,
            ])['class'] ?? ''),
            'idle' => (string) ($renderer->renderComponentAttributes($option, [
                'selected' => false,
            ])['class'] ?? ''),
            'tablist' => (string) ($renderer->renderComponentAttributes($tablist, [])['class'] ?? ''),
        ];
    }

    /** @return array<string, mixed> */
    public static function compose(): array
    {
        return Component::make('tabs', tag: 'nav')
            ->attr('data-component', 'tabs')->end()
            ->interaction('selection', name: 'tabs')
                ->state('defaultTab')
                ->end()
            ->children([
                Node::make('tablist', tag: 'div')
                    ->participates('tablist', 'tabs')
                    ->classes('flex items-center gap-relaxed py-3 overflow-x-auto')
                    ->attr('aria-label', __('Tabs', 'sleak'))->end()
                    ->slot('tablist'),
                Node::make('option', tag: 'button')
                    ->visible('classSource')
                    ->match('selected')
                        ->case(false)->classes('inline-flex shrink-0 items-center gap-compact font-medium text-primary cursor-pointer underline underline-offset-3 hover:text-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-border-subtle focus-visible:ring-offset-0 py-3 rounded-subtle transition-colors duration-150')->end()
                        ->case(true)->classes('inline-flex shrink-0 items-center gap-compact px-5 py-3 rounded-subtle font-medium transition-colors duration-150 text-contrast cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-offset-0')->end()
                        ->end()
                    ->match('themeColor')->when('selected', true)
                        ->case('primary')->classes('bg-brand-primary-subtle focus-visible:ring-accent')->end()
                        ->case('secondary')->classes('bg-brand-secondary-subtle focus-visible:ring-brand-secondary')->end()
                        ->case('success')->classes('bg-brand-success-subtle focus-visible:ring-brand-success')->end()
                        ->case('warning')->classes('bg-brand-warning-subtle focus-visible:ring-brand-warning')->end()
                        ->case('danger')->classes('bg-brand-error-subtle focus-visible:ring-brand-error')->end()
                        ->case('gray')->classes('bg-subtle focus-visible:ring-border-subtle')->end()
                        ->default()->classes('bg-subtle')->end()
                        ->end(),
                Node::make('panels', tag: 'div')
                    ->classes('mt-4')
                    ->slot(),
            ])
            ->toSchema();
    }
}
