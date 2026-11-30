<?php

namespace App\View\Components\Ui\ThemeSwitcher;

use Sleak\Parity\Component;
use Sleak\Parity\Node;
use Sleak\Parity\View\Component as ParityComponent;

/**
 * Light, system, and dark theme as a segmented control. A brand pill slides
 * under the active theme. State lives in the `themeSwitcher` Alpine component
 * (theme-switcher.js) and window.themeManager.
 */
class ThemeSwitcher extends ParityComponent
{
    public function __construct(
        /**
         * Track background: subtle (light grey, default) or page (white). The pill keeps the brand color.
         *
         * @var string
         */
        public string $track = 'subtle',

        /**
         * Accessible name of the group. Defaults to a translated "Theme".
         *
         * @var string|null
         */
        public ?string $label = null,

        /**
         * Labels for the light, system, and dark buttons. Default to translated strings.
         *
         * @var string|null
         */
        public ?string $lightLabel = null,
        public ?string $darkLabel = null,
        public ?string $systemLabel = null,
    ) {}

    /**
     * Translate at render time, so a cached schema never freezes one language.
     */
    protected function prepare(): void
    {
        $this->label ??= __('Theme', 'sleak');
        $this->lightLabel ??= __('Light theme', 'sleak');
        $this->darkLabel ??= __('Dark theme', 'sleak');
        $this->systemLabel ??= __('System theme', 'sleak');
    }

    /** @return array<string, mixed> */
    public static function compose(): array
    {
        return Component::make('theme-switcher', tag: 'div')
            ->classes('relative inline-flex items-center rounded-pill p-1')
            ->match('track')
                ->case('page')->classes('bg-theme-switcher-track-page')->end()
                ->default()->classes('bg-theme-switcher-track')->end()
                ->end()
            ->attrs([
                'x-data' => 'themeSwitcher',
                'role' => 'group',
            ])
            ->attr('aria-label')->from('label')->end()
            ->children([
                Node::make('thumb', tag: 'span')
                    ->classes('pointer-events-none absolute top-1 left-1 size-9 rounded-pill bg-theme-switcher-thumb shadow-sm')
                    ->attrs([
                        'aria-hidden' => 'true',
                        'data-pill' => 'true',
                        'x-cloak' => 'true',
                        'x-bind:style' => "{ transform: 'translateX(' + index * 100 + '%)' }",
                    ]),
                self::option('light', 'heroicon-o-sun', 'lightLabel'),
                self::option('system', 'heroicon-o-computer-desktop', 'systemLabel'),
                self::option('dark', 'heroicon-o-moon', 'darkLabel'),
            ])
            ->toSchema();
    }

    /**
     * One theme button. "system" stores the theme manager's "auto".
     */
    protected static function option(string $key, string $icon, string $labelProp): Node
    {
        $theme = $key === 'system' ? 'auto' : $key;

        return Node::make($key, tag: 'button')
            ->classes('relative z-10 grid size-9 cursor-pointer place-items-center rounded-pill text-primary aria-pressed:text-theme-switcher-thumb-text focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent')
            ->attrs([
                'type' => 'button',
                'data-press' => 'true',
                '@click' => "setTheme('{$theme}')",
                'x-bind:aria-pressed' => "currentTheme === '{$theme}' ? 'true' : 'false'",
            ])
            ->attr('aria-label')->from($labelProp)->end()
            ->attr('title')->from($labelProp)->end()
            ->component($icon)
                ->class('size-5')
                ->end();
    }
}
