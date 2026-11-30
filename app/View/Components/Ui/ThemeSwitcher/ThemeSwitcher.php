<?php

namespace App\View\Components\Ui\ThemeSwitcher;

use Sleak\Parity\Component;
use Sleak\Parity\Node;
use Sleak\Parity\View\Component as ParityComponent;

/**
 * Cycles light, dark, and auto. State lives in the `themeSwitcher` Alpine
 * component (theme-switcher.js) and window.themeManager.
 */
class ThemeSwitcher extends ParityComponent
{
    /** @return array<string, mixed> */
    public static function compose(): array
    {
        return Component::make('theme-switcher', tag: 'div')
            ->attrs(['x-data' => 'themeSwitcher'])
            ->children([
                Node::make('button', tag: 'button')
                    ->classes('flex h-12 cursor-pointer items-center justify-center transition-colors duration-200')
                    ->attrs([
                        'type' => 'button',
                        '@click' => 'cycleTheme()',
                        'x-bind:aria-label' => 'getButtonAriaLabel()',
                        'x-bind:title' => 'getButtonTitle()',
                    ])
                    ->children([
                        self::icon('light', 'heroicon-o-sun', 'size-7 text-brand-warning'),
                        self::icon('dark', 'heroicon-o-moon', 'size-6 text-brand-info-darker'),
                        self::icon('auto', 'heroicon-o-sun', 'size-7 text-secondary'),
                    ]),
            ])
            ->toSchema();
    }

    protected static function icon(string $theme, string $icon, string $classes): Node
    {
        return Node::make($theme, tag: 'span')
            ->classes('contents')
            ->attrs([
                'x-cloak' => 'true',
                'x-show' => "currentTheme === '{$theme}'",
            ])
            ->component($icon)
                ->class($classes)
                ->end();
    }
}
