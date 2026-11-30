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
            // Colors come from the alert-* roles: a tint in light mode, a solid fill
            // with near-black text in dark mode.
            ->match('type')
                ->case('info')->classes('bg-alert-info-bg border-alert-info-border')->end()
                ->case('success')->classes('bg-alert-success-bg border-alert-success-border')->end()
                ->case('warning')->classes('bg-alert-warning-bg border-alert-warning-border')->end()
                ->case('error')->classes('bg-alert-error-bg border-alert-error-border')->end()
                ->end()
            ->children([
                Node::make('wrapper', tag: 'div')
                    ->classes('flex items-start gap-x-default')
                    ->children([
                        Node::make('icon', tag: 'div')
                            ->classes('leading-none')
                            ->match('type')
                                ->case('info')->classes('text-alert-info-icon')->end()
                                ->case('success')->classes('text-alert-success-icon')->end()
                                ->case('warning')->classes('text-alert-warning-icon')->end()
                                ->case('error')->classes('text-alert-error-icon')->end()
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
                                ->case('info')->classes('text-alert-info-text [&_:is(h1,h2,h3,h4,h5,h6)]:text-alert-info-text')->end()
                                ->case('success')->classes('text-alert-success-text [&_:is(h1,h2,h3,h4,h5,h6)]:text-alert-success-text')->end()
                                ->case('warning')->classes('text-alert-warning-text [&_:is(h1,h2,h3,h4,h5,h6)]:text-alert-warning-text')->end()
                                ->case('error')->classes('text-alert-error-text [&_:is(h1,h2,h3,h4,h5,h6)]:text-alert-error-text')->end()
                                ->end()
                            ->slot(),
                    ]),
            ])
            ->toSchema();
    }
}
