<?php

namespace App\View\Components\Organizers;

use Sprout\View\Component as SproutComponent;
use Sprout\Builders\ConditionBuilder;
use Sprout\Component;
use Sprout\Node;

class HalfContainer extends SproutComponent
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
        public $size = '7xl',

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
        public $verticalSpacing = 6,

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
    ) {
        parent::__construct(...func_get_args());
    }

    /**
     * @return array<string, mixed>
     */
    public static function schema(): array
    {
        return Component::make('half-container')
            ->slot('content')
            ->classes('w-full px-4 md:px-6 lg:px-8 pt-7 pb-8 lg:pb-14 relative z-2')
            ->match('size')
                ->case('xs')->classes('lg:max-w-[var(--container-half-xs)]')->end()
                ->case('sm')->classes('lg:max-w-[var(--container-half-sm)]')->end()
                ->case('md')->classes('lg:max-w-[var(--container-half-md)]')->end()
                ->case('lg')->classes('lg:max-w-[var(--container-half-lg)]')->end()
                ->case('xl')->classes('lg:max-w-[var(--container-half-xl)]')->end()
                ->case('2xl')->classes('lg:max-w-[var(--container-half-2xl)]')->end()
                ->case('3xl')->classes('lg:max-w-[var(--container-half-3xl)]')->end()
                ->case('4xl')->classes('lg:max-w-[var(--container-half-4xl)]')->end()
                ->case('5xl')->classes('lg:max-w-[var(--container-half-5xl)]')->end()
                ->case('6xl')->classes('lg:max-w-[var(--container-half-6xl)]')->end()
                ->case('7xl')->classes('lg:max-w-[var(--container-half-7xl)]')->end()
                ->case('8xl')->classes('lg:max-w-[var(--container-half-8xl)]')->end()
                ->case('9xl')->classes('lg:max-w-[var(--container-half-9xl)]')->end()
                ->end()
            ->match('align')
                ->case('left')->classes('lg:pr-15 lg:ml-auto lg:mr-0')->end()
                ->case('right')->classes('lg:pl-15 lg:mr-auto lg:ml-0')->end()
                ->end()
            ->includeCommon('verticalSpacing', condition: ConditionBuilder::notEquals('noVerticalSpacing', true)->toArray())
            ->includeCommon('textAlign')
            ->children([
                Node::make('content')->fragment()->holdsDefaultSlot(),
            ])
            ->toSchema();
    }
}
