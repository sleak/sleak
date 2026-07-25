<?php

namespace App\View\Components\Organizers;

use Illuminate\Support\Str;
use Sprout\View\Component as SproutComponent;
use Sprout\Component;
use Sprout\Node;

class TabItem extends SproutComponent
{
    public string $panelId = '';

    public string $tabId = '';

    public string $alpineShow = '';

    public function __construct(
        public string $id = 'tab-item',
        public string|false|null $class = false,
    ) {
        parent::__construct(...func_get_args());
    }

    protected function initialize(...$args): void
    {
        $baseId = Str::slug($this->id) ?: 'tab-item';
        $this->panelId = 'tab-panel-'.$baseId;
        $this->tabId = 'tab-'.$baseId;
        $this->alpineShow = "isActive('".addslashes($this->id)."')";
    }

    /** @return array<string, mixed> */
    public static function schema(): array
    {
        return Component::make('tab-item', tag: 'div')
            ->slot('content')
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
                    ->classes('space-y-4 space-nested-y-4')
                    ->holdsDefaultSlot(),
            ])
            ->toSchema();
    }
}
