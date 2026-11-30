<?php

namespace App\View\Components\Ui\PlainCard;

use Sleak\Parity\View\Component as ParityComponent;
use Sleak\Parity\Component;
use Sleak\Parity\Node;

class PlainCard extends ParityComponent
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
    ) {}

    /**
     * @return array<string, mixed>
     */
    public static function compose(): array
    {
        return Component::make('plain-card')
            ->classes('rounded-large overflow-hidden')
            ->match('relative')
                ->case(true)->classes('relative')->end()
                ->end()
            ->match('themeColor')
                ->case('primary')->classes('bg-brand-primary-subtle')->end()
                ->case('secondary')->classes('bg-brand-secondary-subtle')->end()
                ->case('success')->classes('bg-brand-success-subtle')->end()
                ->case('warning')->classes('bg-brand-warning-subtle')->end()
                ->case('danger')->classes('bg-brand-error-subtle')->end()
                ->case('info')->classes('bg-brand-info-subtle')->end()
                ->case('dark-gray')->classes('dark bg-page')->end()
                ->case('gray')->classes('bg-subtle')->end()
                ->end()
            ->match('size')
                ->case('sm')->classes('p-6 lg:p-8')->end()
                ->case('md')->classes('p-8 lg:p-12')->end()
                ->case('lg')->classes('p-10 lg:p-14')->end()
                ->end()
            ->children([
                Node::make('inner', tag: 'div')
                    ->classes('space-y-default space-nested-y-default')
                    ->match('relative')
                        ->case(true)->classes('relative')->end()
                        ->case(false)->classes('')->end()
                        ->end()
                    ->match('dark')
                        ->case(true)->classes('dark')->end()
                        ->end()
                    ->slot(),
                Node::make('after', tag: 'div')
                    ->slot('after'),
            ])
            ->toSchema();
    }
}
