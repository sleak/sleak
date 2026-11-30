<?php

namespace App\View\Components\Ui\Alert;

use Sleak\Parity\View\Component as ParityComponent;
use Sleak\Parity\Component;
use Sleak\Parity\Node;

class Alert extends ParityComponent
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
            ->classes('rounded-default border p-4 contrast-more:ring-1 contrast-more:ring-contrast')
            ->match('type')
                ->case('info')->classes('bg-brand-info-faint border-brand-info-subtle')->end()
                ->case('success')->classes('bg-brand-success-faint border-brand-success-subtle')->end()
                ->case('warning')->classes('bg-brand-warning-faint border-brand-warning-subtle')->end()
                ->case('error')->classes('bg-brand-error-faint border-brand-error-subtle')->end()
                ->end()
            ->children([
                Node::make('wrapper', tag: 'div')
                    ->classes('flex items-start gap-x-default')
                    ->children([
                        Node::make('icon', tag: 'div')
                            ->classes('leading-none')
                            ->match('type')
                                ->case('info')->classes('text-brand-info-deep')->end()
                                ->case('success')->classes('text-brand-success-deep')->end()
                                ->case('warning')->classes('text-brand-warning-deep')->end()
                                ->case('error')->classes('text-brand-error-deep')->end()
                                ->end()
                            ->component('ui.icon')
                                ->from('type')
                                ->map([
                                    'info' => 'heroicon-o-information-circle',
                                    'success' => 'heroicon-o-check-circle',
                                    'warning' => 'heroicon-o-exclamation-triangle',
                                    'error' => 'heroicon-o-x-circle',
                                ])
                                ->class('size-7')
                                ->end(),
                        // Headings set their own text color (text-primary), so the alert color
                        // targets them directly as well as the body text.
                        Node::make('content', tag: 'div')
                            ->classes('flex-1 space-nested-y-subtle space-y-subtle')
                            ->match('type')
                                ->case('info')->classes('text-brand-info-deep [&_:is(h1,h2,h3,h4,h5,h6)]:text-brand-info-deep')->end()
                                ->case('success')->classes('text-brand-success-deep [&_:is(h1,h2,h3,h4,h5,h6)]:text-brand-success-deep')->end()
                                ->case('warning')->classes('text-brand-warning-deep [&_:is(h1,h2,h3,h4,h5,h6)]:text-brand-warning-deep')->end()
                                ->case('error')->classes('text-brand-error-deep [&_:is(h1,h2,h3,h4,h5,h6)]:text-brand-error-deep')->end()
                                ->end()
                            ->slot(),
                    ]),
            ])
            ->toSchema();
    }
}
