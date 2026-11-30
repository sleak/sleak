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

    public string $trackClasses = '';

    public string $panelsClasses = '';

    public string $tablistClasses = '';

    public string $indicatorClasses = '';

    /** Colors that tint the sliding pill. Anything else falls back to primary. */
    protected const THEME_COLORS = ['primary', 'secondary', 'success', 'warning', 'danger', 'gray'];

    /**
     * @param  list<array{id: string, label: string, icon?: string|null}>  $tabs
     */
    public function __construct(
        public array $tabs = [],
        public ?string $defaultTab = null,
        public ?string $themeColor = 'primary',
        public string|false|null $class = false,

        /**
         * Track background: subtle (light grey, default) or page (white). A colored pill keeps its color.
         *
         * @var string
         */
        public string $track = 'subtle',
    ) {}

    protected function prepare(): void
    {
        $this->track = $this->track === 'page' ? 'page' : 'subtle';

        if (! in_array($this->themeColor, self::THEME_COLORS, true)) {
            $this->themeColor = 'primary';
        }

        $this->tabs = $this->normaliseTabs($this->tabs);
        $this->tabIds = array_column($this->tabs, 'id');

        if ($this->defaultTab === null && $this->tabIds !== []) {
            $this->defaultTab = $this->tabIds[0];
        }

        $this->activeTabId = $this->defaultTab ?? '';
        $classes = $this->classesFromSchema();
        $this->activeClasses = $classes['active'];
        $this->inactiveClasses = $classes['idle'];
        $this->trackClasses = $classes['track'];
        $this->panelsClasses = $classes['panels'];
        $this->tablistClasses = $classes['tablist'];
        $this->indicatorClasses = $classes['indicator'];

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
     * @return array{active: string, idle: string, track: string, tablist: string, indicator: string, panels: string}
     */
    protected function classesFromSchema(): array
    {
        $renderer = app(SchemaRenderer::class);
        $children = $this->schema['children'] ?? [];
        $option = is_array($children['option'] ?? null) ? $children['option'] : [];
        $track = is_array($children['track'] ?? null) ? $children['track'] : [];
        $tablist = is_array($track['children']['tablist'] ?? null) ? $track['children']['tablist'] : [];
        $indicator = is_array($children['indicator'] ?? null) ? $children['indicator'] : [];
        $panels = is_array($children['panels'] ?? null) ? $children['panels'] : [];

        return [
            'active' => (string) ($renderer->renderComponentAttributes($option, [
                'selected' => true,
                'themeColor' => $this->themeColor,
            ])['class'] ?? ''),
            'idle' => (string) ($renderer->renderComponentAttributes($option, [
                'selected' => false,
                'themeColor' => $this->themeColor,
            ])['class'] ?? ''),
            'track' => (string) ($renderer->renderComponentAttributes($track, [
                'track' => $this->track,
            ])['class'] ?? ''),
            'tablist' => (string) ($renderer->renderComponentAttributes($tablist, [])['class'] ?? ''),
            'indicator' => (string) ($renderer->renderComponentAttributes($indicator, [
                'themeColor' => $this->themeColor,
                'track' => $this->track,
            ])['class'] ?? ''),
            'panels' => (string) ($renderer->renderComponentAttributes($panels, [])['class'] ?? ''),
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
                // The track holds the background. The tablist inside it scrolls when the
                // tabs do not fit, and its edge fade stays inside the track.
                Node::make('track', tag: 'div')
                    ->classes('inline-flex max-w-full rounded-default p-1')
                    ->match('track')
                        ->case('page')->classes('bg-tabs-track-page')->end()
                        ->default()->classes('bg-tabs-track')->end()
                        ->end()
                    ->children([
                        Node::make('tablist', tag: 'div')
                            ->participates('tablist', 'tabs')
                            ->classes('relative flex min-w-0 items-center gap-1 overflow-x-auto rounded-subtle')
                            ->attr('data-pill-list', 'true')->end()
                            ->attr('aria-label', __('Tabs', 'sleak'))->end()
                            ->slot('tablist'),
                    ]),
                // The sliding pill. resources/js/core/pill.js sets --pill-x and --pill-w from
                // the selected tab and adds data-ready, so the first placement does not
                // animate. Its slide and press transitions come from partials/_pill.css.
                Node::make('indicator', tag: 'span')
                    ->visible('classSource')
                    ->classes('pointer-events-none absolute inset-y-0 left-0 w-(--pill-w) translate-x-(--pill-x) rounded-subtle shadow-sm opacity-0 data-ready:opacity-100')
                    ->match('themeColor')
                        ->case('primary')->classes('bg-tabs-indicator-primary')->end()
                        ->case('secondary')->classes('bg-tabs-indicator-secondary')->end()
                        ->case('success')->classes('bg-tabs-indicator-success')->end()
                        ->case('warning')->classes('bg-tabs-indicator-warning')->end()
                        ->case('danger')->classes('bg-tabs-indicator-danger')->end()
                        ->end()
                    ->match('track')->when('themeColor', 'gray')
                        ->case('page')->classes('bg-tabs-indicator-page')->end()
                        ->default()->classes('bg-tabs-indicator')->end()
                        ->end(),
                // The focus ring follows themeColor, like the pill. Gray uses the accent.
                Node::make('option', tag: 'button')
                    ->visible('classSource')
                    ->classes('relative z-10 inline-flex min-w-22 shrink-0 items-center justify-center gap-compact rounded-subtle px-4 py-2 font-medium cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset')
                    ->match('selected')
                        ->case(false)->classes('text-secondary hover:text-primary')->end()
                        ->end()
                    // The selected label sits on the pill: near-black on a colored pill in dark
                    // mode (tabs-indicator-text), the usual contrast color on the gray pill.
                    ->match('themeColor')->when('selected', true)
                        ->case('gray')->classes('text-contrast')->end()
                        ->default()->classes('text-tabs-indicator-text')->end()
                        ->end()
                    ->match('themeColor')
                        ->case('primary')->classes('focus-visible:ring-tabs-ring-primary')->end()
                        ->case('secondary')->classes('focus-visible:ring-tabs-ring-secondary')->end()
                        ->case('success')->classes('focus-visible:ring-tabs-ring-success')->end()
                        ->case('warning')->classes('focus-visible:ring-tabs-ring-warning')->end()
                        ->case('danger')->classes('focus-visible:ring-tabs-ring-danger')->end()
                        ->default()->classes('focus-visible:ring-accent')->end()
                        ->end(),
                Node::make('panels', tag: 'div')
                    ->classes('mt-4')
                    ->slot(),
            ])
            ->toSchema();
    }
}
