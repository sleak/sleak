<?php

namespace App\View\Components\Organizers;

use Parity\View\Component as ParityComponent;
use Parity\Component;
use Parity\Node;

class Buttons extends ParityComponent
{
    public function __construct(
        public bool $wrap = true,
        public string|int|null $gap = '3',
        public ?string $verticalAlign = 'center',
        public ?string $justify = null,
        public string|false|null $class = false,
    ) {}

    /** @return array<string, mixed> */
    public static function compose(): array
    {
        return Component::make('buttons', tag: 'div')
            ->classes('flex')
            ->classes('flex-wrap')->when('wrap', true)
            ->match('gap')
                ->case('1')->classes('gap-1')->end()
                ->case('2')->classes('gap-2')->end()
                ->case('3')->classes('gap-3')->end()
                ->case('4')->classes('gap-4')->end()
                ->case('5')->classes('gap-5')->end()
                ->end()
            ->preset('justify')
            ->preset('verticalAlign')
            ->children([
                Node::make('content')->fragment()->slot(),
            ])
            ->toSchema();
    }
}
