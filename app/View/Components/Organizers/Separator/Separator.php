<?php

namespace App\View\Components\Organizers\Separator;

use Sleak\Parity\Builders\ConditionBuilder;
use Sleak\Parity\View\Component as ParityComponent;
use Sleak\Parity\Component;
use Sleak\Parity\Node;

class Separator extends ParityComponent
{
    /**
     * Create the component instance.
     */
    public function __construct(
        /**
         * Alignment of slot relative to separator lines.
         *
         * @var string
         */
        public $align = 'center',

        /**
         * Line color variant.
         *
         * @var int|string
         */
        public $colorShade = 200,

        /**
         * Optional additional classes.
         *
         * @var string|false
         */
        public $class = false,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public static function compose(): array
    {
        $lineShadeMatch = fn (Node $node) => $node
            ->match('colorShade')
                ->case('100')->classes('bg-subtle')->end()
                ->case('200')->classes('bg-muted')->end()
                ->case('300')->classes('bg-muted')->end()
                ->case('400')->classes('bg-muted')->end()
                ->case('500')->classes('bg-inverse')->end()
                ->case('600')->classes('bg-inverse')->end()
                ->case('700')->classes('bg-inverse')->end()
                ->case('800')->classes('bg-inverse')->end()
                ->case('900')->classes('bg-inverse')->end()
                ->default()->classes('bg-muted')->end()
                ->end();

        return Component::make('separator')
            ->classes('flex items-center gap-default')
            ->children([
                $lineShadeMatch(
                    Node::make('leftLine', tag: 'div')
                        ->classes('h-px flex-1')
                        ->hidden(ConditionBuilder::equals('align', 'start'))
                        ->attrs(['aria-hidden' => 'true'])
                ),
                Node::make('content', tag: 'div')
                    ->classes('flex-shrink-0')
                    ->slot(),
                $lineShadeMatch(
                    Node::make('rightLine', tag: 'div')
                        ->classes('h-px flex-1')
                        ->hidden(ConditionBuilder::equals('align', 'end'))
                        ->attrs(['aria-hidden' => 'true'])
                ),
            ])
            ->toSchema();
    }
}
