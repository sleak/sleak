<?php

namespace App\View\Components\Organizers;

use Sprout\View\Component as SproutComponent;
use Sprout\Component;
use Sprout\Node;

class Separator extends SproutComponent
{
    /**
     * Whether the left line should render.
     *
     * @var bool
     */
    public bool $showLeftLine = true;

    /**
     * Whether the right line should render.
     *
     * @var bool
     */
    public bool $showRightLine = true;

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
    ) {
        parent::__construct(...func_get_args());
    }

    /**
     * @return array<string, mixed>
     */
    public static function schema(): array
    {
        $lineShadeMatch = fn (Node $node) => $node
            ->match('colorShade')
                ->case('100')->classes('bg-gray-100')->end()
                ->case('200')->classes('bg-gray-200')->end()
                ->case('300')->classes('bg-gray-300')->end()
                ->case('400')->classes('bg-gray-400')->end()
                ->case('500')->classes('bg-gray-500')->end()
                ->case('600')->classes('bg-gray-600')->end()
                ->case('700')->classes('bg-gray-700')->end()
                ->case('800')->classes('bg-gray-800')->end()
                ->case('900')->classes('bg-gray-900')->end()
                ->default()->classes('bg-gray-200')->end()
                ->end();

        return Component::make('separator')
            ->slot('content')
            ->classes('flex items-center gap-4')
            ->children([
                $lineShadeMatch(
                    Node::make('leftLine', tag: 'div')
                        ->classes('h-px flex-1')
                        ->visible('showLeftLine')
                        ->attrs(['aria-hidden' => 'true'])
                ),
                Node::make('content', tag: 'div')
                    ->classes('flex-shrink-0')
                    ->holdsDefaultSlot(),
                $lineShadeMatch(
                    Node::make('rightLine', tag: 'div')
                        ->classes('h-px flex-1')
                        ->visible('showRightLine')
                        ->attrs(['aria-hidden' => 'true'])
                ),
            ])
            ->toSchema();
    }

    /**
     * @param mixed ...$args
     * @return void
     */
    protected function initialize(...$args): void
    {
        parent::initialize(...$args);

        $this->showLeftLine = ($this->align ?? 'center') !== 'start';
        $this->showRightLine = ($this->align ?? 'center') !== 'end';
    }
}
