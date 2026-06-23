<?php

namespace App\View\Components\Ui;

use Sprout\View\Component as SproutComponent;
use Sprout\Component;
use Sprout\Node;

class PlainCard extends SproutComponent
{
    /**
     * Create the component instance.
     */
    public function __construct(
        /**
         * Wrapper element.
         *
         * @var string
         */
        public $element = null,

        /**
         * Theme color (background class mapping).
         *
         * @var string|null
         */
        public $themeColor = null,

        /**
         * Dark mode toggle.
         *
         * @var bool
         */
        public $dark = false,

        /**
         * Padding size.
         *
         * @var string
         */
        public $size = 'md',

        /**
         * Additional classes.
         *
         * @var string|null
         */
        public $class = null,

        /**
         * Whether to apply relative positioning.
         *
         * @var bool
         */
        public $relative = true,
    ) {
        parent::__construct(...func_get_args());
    }

    /**
     * @return array<string, mixed>
     */
    public static function schema(): array
    {
        return Component::make('plain-card')
            ->slot('inner')
            ->classes('rounded-xl overflow-hidden')
            ->match('relative')
                ->case(true)->classes('relative')->end()
                ->end()
            ->match('themeColor')
                ->case('primary')->classes('bg-primary-100')->end()
                ->case('secondary')->classes('bg-secondary-100')->end()
                ->case('success')->classes('bg-green-100')->end()
                ->case('warning')->classes('bg-orange-100')->end()
                ->case('danger')->classes('bg-red-100')->end()
                ->case('info')->classes('bg-blue-100')->end()
                ->case('dark-gray')->classes('bg-gray-100 dark')->end()
                ->case('gray')->classes('bg-gray-100 dark:bg-gray-200')->end()
                ->end()
            ->match('size')
                ->case('sm')->classes('p-6 lg:p-8')->end()
                ->case('md')->classes('p-8 lg:p-12')->end()
                ->case('lg')->classes('p-10 lg:p-14')->end()
                ->end()
            ->children([
                Node::make('inner', tag: 'div')
                    ->classes('space-y-4 space-nested-y-4')
                    ->match('relative')
                        ->case(true)->classes('relative')->end()
                        ->case(false)->classes('')->end()
                        ->end()
                    ->match('dark')
                        ->case(true)->classes('dark')->end()
                        ->end()
                    ->holdsDefaultSlot(),
                Node::make('after', tag: 'div')
                    ->holdsNamedSlot('after'),
            ])
            ->toSchema();
    }
}
