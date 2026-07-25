<?php

namespace App\View\Components\Organizers;

use Sprout\View\Component as SproutComponent;
use Sprout\Component;
use Sprout\Node;

class Buttons extends SproutComponent
{
    public function __construct(
        public bool $wrap = true,
        public string|int|null $gap = '3',
        public ?string $verticalAlign = 'center',
        public ?string $justify = null,
        public string|false|null $class = false,
    ) {
        parent::__construct(...func_get_args());
    }

    /** @return array<string, mixed> */
    public static function schema(): array
    {
        return Component::make('buttons', tag: 'div')
            ->slot('content')
            ->classes('flex')
            ->classes('flex-wrap')->when('wrap', true)
            ->match('gap')
                ->case('1')->classes('gap-1')->end()
                ->case('2')->classes('gap-2')->end()
                ->case('3')->classes('gap-3')->end()
                ->case('4')->classes('gap-4')->end()
                ->case('5')->classes('gap-5')->end()
                ->end()
            ->includeCommon('justify')
            ->includeCommon('verticalAlign')
            ->children([
                Node::make('content')->fragment()->holdsDefaultSlot(),
            ])
            ->toSchema();
    }
}
