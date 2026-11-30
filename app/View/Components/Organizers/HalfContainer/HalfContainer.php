<?php

namespace App\View\Components\Organizers\HalfContainer;

use Sleak\Parity\View\Component as ParityComponent;
use Sleak\Parity\Builders\ConditionBuilder;
use Sleak\Parity\Component;
use Sleak\Parity\Node;

class HalfContainer extends ParityComponent
{
    /**
     * Create the component instance.
     */
    public function __construct(
        /**
         * The half container element.
         *
         * @var string
         */
        public $element = null,

        /**
         * The container size
         *
         * @var string
         */
        public $size = 'page',

        /**
         * The container alignment (left or right)
         *
         * @var string
         */
        public $align = 'left',

        /**
         * The container text align
         *
         * @var string
         */
        public $textAlign = false,

        /**
         * The container verticalSpacing
         *
         * @var int
         */
        public $verticalSpacing = 'relaxed',

        /**
         * The container noVerticalSpacing
         *
         * @var bool
         */
        public $noVerticalSpacing = false,

        /**
         * The container class
         *
         * @var string
         */
        public $class = false,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public static function compose(): array
    {
        return Component::make('half-container')
            ->classes('w-full px-4 md:px-6 lg:px-8 pt-7 pb-8 lg:pb-14 relative z-2')
            ->match('size')
                ->case('prose')->classes('lg:max-w-[var(--container-half-prose)]')->end()
                ->case('content')->classes('lg:max-w-[var(--container-half-content)]')->end()
                ->case('page')->classes('lg:max-w-[var(--container-half-page)]')->end()
                ->case('wide')->classes('lg:max-w-[var(--container-half-wide)]')->end()
                ->end()
            ->match('align')
                ->case('left')->classes('lg:pr-15 lg:ml-auto lg:mr-0')->end()
                ->case('right')->classes('lg:pl-15 lg:mr-auto lg:ml-0')->end()
                ->end()
            ->preset('verticalSpacing', condition: ConditionBuilder::notEquals('noVerticalSpacing', true)->toArray())
            ->preset('textAlign')
            ->children([
                Node::make('content')->fragment()->slot(),
            ])
            ->toSchema();
    }
}
