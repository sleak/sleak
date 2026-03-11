<?php

namespace App\View\Components\Ui;

use App\Abstracts\BaseComponent;
use App\Dsl\Component;
use App\Dsl\Element;

class Alert extends BaseComponent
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

    ) {
        parent::__construct(...func_get_args());
    }

    /**
     * Compose component config (DSL configuration).
     * 
     * @return array|null Component config array or null to use config file
     */
    public static function compose(): ?array
    {
        return Component::make('alert')
            ->meta(
                element: 'div',
                slot: 'wrapper.content'
            )
            ->baseClasses('rounded-lg border p-4 contrast-more:ring-1 contrast-more:ring-black')
            ->attribute('type')
                ->variant('info', 'bg-blue-50 border-blue-200')
                ->variant('success', 'bg-green-50 border-green-200')
                ->variant('warning', 'bg-orange-50 border-orange-200')
                ->variant('error', 'bg-red-50 border-red-200')
                ->variant('current', 'bg-current-50 border-current-200')
                ->end()
            ->structure(
                Element::div('wrapper')
                    ->classes('flex items-start gap-x-3')
                    ->children(
                        Element::div('icon')
                            ->classes('leading-none')
                            ->attribute('type')
                                ->variant('info', 'text-blue-600')
                                ->variant('success', 'text-green-600')
                                ->variant('warning', 'text-orange-600')
                                ->variant('error', 'text-red-600')
                                ->variant('current', 'text-current-600')
                                ->end()
                            ->component('icon')
                                ->map('type', [
                                    'info' => 'heroicon-o-information-circle',
                                    'success' => 'heroicon-o-check-circle',
                                    'warning' => 'heroicon-o-exclamation-triangle',
                                    'error' => 'heroicon-o-x-circle',
                                    'current' => 'heroicon-o-information-circle',
                                ])
                                ->class('size-7')
                                ->end(),
                        Element::div('content')
                            ->classes('flex-1 space-nested-y-1 space-y-1')
                            ->attribute('type')
                                ->variant('info', 'text-blue-800')
                                ->variant('success', 'text-green-800')
                                ->variant('warning', 'text-orange-800')
                                ->variant('error', 'text-red-800')
                                ->variant('current', 'text-current-800')
                                ->end()
                            ->slot()
                    )
            )
            ->toConfigArray();
    }
}
