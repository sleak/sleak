<?php

namespace App\View\Components\Organizers;

use Sprout\View\Component as SproutComponent;
use Sprout\Builders\ConditionBuilder;
use Sprout\Component;
use Sprout\Node;

class Container extends SproutComponent
{
    /**
     * Create the component instance.
     */
    public function __construct(
        /**
         * The container element.
         *
         * @var string
         */
        public $element = null,

        /**
         * The container size
         *
         * @var string
         */
        public $size = '6xl',

        /**
         * The container verticalSpacing
         *
         * @var int
         */
        public $verticalSpacing = 4,

        /**
         * The container noVerticalSpacing
         *
         * @var bool
         */
        public $noVerticalSpacing = false,

        /**
         * The container noHorizontalPadding
         *
         * @var bool
         */
        public $noHorizontalPadding = false,

        /**
         * If the container is fluid
         *
         * @var bool
         */
        public $fluid = false,

        /**
         * The container text align
         *
         * @var string
         */
        public $textAlign = false,

        /**
         * The container justify
         *
         * @var string
         */
        public $justify = false,

        /**
         * The container vertical align
         *
         * @var string
         */
        public $align = false,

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
        return Component::make('container')
            ->slot('content')
            ->classes('w-full mx-auto')
            ->includeCommon('containerSize', 'size', ConditionBuilder::notEquals('fluid', true)->toArray())
            ->includeCommon('verticalSpacing', condition: ConditionBuilder::notEquals('noVerticalSpacing', true)->toArray())
            ->includeCommon('textAlign')
            ->includeCommon('justify', 'justify')
            ->includeCommon('verticalAlign', 'align')
            ->classes('flex')->when('justify')
            ->classes('flex')->when('align')
            ->classes('gap-4')->when('justify')
            ->classes('gap-4')->when('align')
            ->classes('px-4 md:px-6 lg:px-8')->unless('noHorizontalPadding', true)
            ->children([
                Node::make('content')->fragment()->holdsDefaultSlot(),
            ])
            ->toSchema();
    }
}
