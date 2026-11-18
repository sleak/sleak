<?php

namespace App\View\Components\Organizers;

use Illuminate\Support\Str;
use Sleak\Parity\View\Component as ParityComponent;
use Sleak\Parity\Component;
use Sleak\Parity\Node;

class TabItem extends ParityComponent
{
    public string $panelId = '';

    public string $tabId = '';

    public string $alpineShow = '';

    public function __construct(
        public string $id = 'tab-item',
        public string|false|null $class = false,
    ) {}

    protected function prepare(): void
    {
        $baseId = Str::slug($this->id) ?: 'tab-item';
        $this->panelId = 'tab-panel-'.$baseId;
        $this->tabId = 'tab-'.$baseId;
        $this->alpineShow = "isActive('".addslashes($this->id)."')";
    }

    /** @return array<string, mixed> */
    public static function compose(): array
    {
        return Component::make('tab-item', tag: 'div')
            ->attrs([
                'role' => 'tabpanel',
                'tabindex' => '0',
                'data-component' => 'tab-item',
            ])
            ->attr('id')->from('panelId')->end()
            ->attr('aria-labelledby')->from('tabId')->end()
            ->attr('x-show')->from('alpineShow')->end()
            ->xCloak()
            ->classes('leading-relaxed')
            ->children([
                Node::make('inner', tag: 'div')
                    ->classes('space-y-default space-nested-y-default')
                    ->slot(),
            ])
            ->toSchema();
    }
}
