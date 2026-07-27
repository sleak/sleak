<?php

namespace App\View\Components\Ui;

use Sprout\View\Component as SproutComponent;
use Sprout\Component;
use Sprout\Node;

class Alert extends SproutComponent
{
    /**
     * Create the component instance.
     */
    public function __construct(
        /**
         * The alert element.
         *
         * @var string
         */
        public $element = 'div',

        /**
         * The alert type.
         *
         * @var string
         */
        public $type = 'info',

        /**
         * The alert class.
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
        return Component::make('alert')
            ->classes('rounded-lg border p-4 contrast-more:ring-1 contrast-more:ring-black')
            ->match('type')
                ->case('info')->classes('bg-blue-50 border-blue-200')->end()
                ->case('success')->classes('bg-green-50 border-green-200')->end()
                ->case('warning')->classes('bg-orange-50 border-orange-200')->end()
                ->case('error')->classes('bg-red-50 border-red-200')->end()
                ->case('current')->classes('bg-current-50 border-current-200')->end()
                ->end()
            ->children([
                Node::make('wrapper', tag: 'div')
                    ->classes('flex items-start gap-x-3')
                    ->children([
                        Node::make('icon', tag: 'div')
                            ->classes('leading-none')
                            ->match('type')
                                ->case('info')->classes('text-blue-600')->end()
                                ->case('success')->classes('text-green-600')->end()
                                ->case('warning')->classes('text-orange-600')->end()
                                ->case('error')->classes('text-red-600')->end()
                                ->case('current')->classes('text-current-600')->end()
                                ->end()
                            ->component('ui.icon')
                                ->from('type')
                                ->map([
                                    'info' => 'heroicon-o-information-circle',
                                    'success' => 'heroicon-o-check-circle',
                                    'warning' => 'heroicon-o-exclamation-triangle',
                                    'error' => 'heroicon-o-x-circle',
                                    'current' => 'heroicon-o-information-circle',
                                ])
                                ->class('size-7')
                                ->end(),
                        Node::make('content', tag: 'div')
                            ->classes('flex-1 space-nested-y-1 space-y-1')
                            ->match('type')
                                ->case('info')->classes('text-blue-800')->end()
                                ->case('success')->classes('text-green-800')->end()
                                ->case('warning')->classes('text-orange-800')->end()
                                ->case('error')->classes('text-red-800')->end()
                                ->case('current')->classes('text-current-800')->end()
                                ->end()
                            ->slot(),
                    ]),
            ])
            ->toSchema();
    }
}
