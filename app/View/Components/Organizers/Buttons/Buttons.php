<?php

namespace App\View\Components\Organizers\Buttons;

use Sleak\Parity\View\Component as ParityComponent;
use Sleak\Parity\Component;
use Sleak\Parity\Node;

class Buttons extends ParityComponent
{
    public function __construct(
        public bool $wrap = true,
        public string|int|null $gap = 'default',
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
                ->case('none')->classes('gap-none')->end()
                ->case('subtle')->classes('gap-subtle')->end()
                ->case('compact')->classes('gap-compact')->end()
                ->case('default')->classes('gap-default')->end()
                ->case('relaxed')->classes('gap-relaxed')->end()
                ->case('large')->classes('gap-large')->end()
                ->end()
            ->preset('justify')
            ->preset('verticalAlign')
            ->children([
                Node::make('content')->fragment()->slot(),
            ])
            ->toSchema();
    }
}
