<?php

namespace App\View\Components\Organizers\TabItem;

use Sleak\Parity\View\Component as ParityComponent;
use Sleak\Parity\Component;
use Sleak\Parity\Node;

class TabItem extends ParityComponent
{
    public function __construct(
        public string $id = 'tab-item',
        public bool $active = true,
        public string|false|null $class = false,
    ) {}

    /** @return array<string, mixed> */
    public static function compose(): array
    {
        return Component::make('tab-item', tag: 'div')
            ->participates('panel', 'tabs', 'id')
            ->attr('data-component', 'tab-item')->end()
            ->attr('hidden', true)->unless('active')->end()
            ->classes('leading-relaxed')
            ->children([
                Node::make('inner', tag: 'div')
                    ->classes('space-y-default space-nested-y-default')
                    ->slot(),
            ])
            ->toSchema();
    }
}
