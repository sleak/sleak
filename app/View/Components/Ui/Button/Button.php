<?php

namespace App\View\Components\Ui\Button;

use App\PostTypes\Panels\Support\Link;
use Sleak\Parity\View\Component as ParityComponent;
use Sleak\Parity\Component;
use Sleak\Parity\Node;

class Button extends ParityComponent
{
    /**
     * Create the component instance.
     */
    public function __construct(
        /**
         * The button element.
         *
         * @var string|null
         */
        public $element = null,

        /**
         * Visual weight: solid, outline, soft, or ghost.
         *
         * @var string
         */
        public $variant = 'solid',

        /**
         * Brand color: neutral, primary, secondary, success, warning, or danger.
         *
         * @var string
         */
        public $color = 'neutral',

        /**
         * The button size
         *
         * @var string
         */
        public $size = 'md',

        /**
         * The button arrow
         *
         * @var string|bool
         */
        public $arrow = false,

        /**
         * The button pill
         *
         * @var bool
         */
        public $pill = false,

        /**
         * The button type
         *
         * @var string
         */
        public $type = 'button',

        /**
         * The button link
         *
         * @var mixed
         */
        public $link = [
            'href' => false,
            'title' => false,
            'target' => false,
            'rel' => false,
            'download' => false,
            'panel' => false,
        ],

        /**
         * The button class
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
        return Component::make('button', tag: 'button')
            ->linkable('link')
            ->classes(
                'inline-flex items-center justify-center gap-x-1 cursor-pointer font-semibold leading-normal ' .
                'focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:underline focus-visible:underline-offset-4 ' .
                'no-underline contrast-more:ring-1 contrast-more:ring-contrast'
            )
            ->match('size')
                ->case('xs')->classes('px-3 py-1.5 text-xs')->end()
                ->case('sm')->classes('px-4 py-2.5 text-sm')->end()
                ->case('md')->classes('px-6 py-3 text-sm')->end()
                ->case('lg')->classes('px-7 py-3.5 text-base')->end()
                ->case('xl')->classes('px-9 py-4 text-lg')->end()
                ->end()
            ->classes('gap-x-2')->when('arrow', true)
            ->match('pill')
                ->case(true)->classes('rounded-pill')->end()
                ->case(false)->classes('rounded-default')->end()
                ->end()
            ->match('color', 'variant')
                ->case('primary', 'solid')->classes('bg-button-primary-solid-bg border border-button-primary-solid-border text-button-primary-solid-text hover:bg-button-primary-solid-hover-bg hover:border-button-primary-solid-hover-bg focus-visible:outline-button-primary-solid-ring')->end()
                ->case('primary', 'outline')->classes('border border-button-primary-outline-border text-button-primary-outline-text hover:bg-button-primary-outline-hover-bg focus-visible:outline-button-primary-outline-ring')->end()
                ->case('primary', 'soft')->classes('border border-transparent bg-button-primary-soft-bg text-button-primary-soft-text hover:bg-button-primary-soft-hover-bg focus-visible:outline-brand-primary-deep')->end()
                ->case('primary', 'ghost')->classes('border border-transparent bg-transparent text-brand-primary-deep hover:bg-brand-primary-subtle focus-visible:outline-brand-primary-deep')->end()
                ->case('secondary', 'solid')->classes('bg-button-secondary-solid-bg border border-button-secondary-solid-border text-button-secondary-solid-text hover:bg-button-secondary-solid-hover-bg hover:border-button-secondary-solid-hover-bg focus-visible:outline-button-secondary-solid-ring')->end()
                ->case('secondary', 'outline')->classes('border border-button-secondary-outline-border text-button-secondary-outline-text hover:bg-button-secondary-outline-hover-bg focus-visible:outline-button-secondary-outline-ring')->end()
                ->case('secondary', 'soft')->classes('border border-transparent bg-button-secondary-soft-bg text-button-secondary-soft-text hover:bg-button-secondary-soft-hover-bg focus-visible:outline-brand-secondary-deep')->end()
                ->case('secondary', 'ghost')->classes('border border-transparent bg-transparent text-brand-secondary-deep hover:bg-brand-secondary-subtle focus-visible:outline-brand-secondary-deep')->end()
                ->case('success', 'solid')->classes('bg-button-success-solid-bg border border-button-success-solid-border text-button-success-solid-text hover:bg-button-success-solid-hover-bg hover:border-button-success-solid-hover-bg focus-visible:outline-button-success-solid-ring')->end()
                ->case('success', 'outline')->classes('border border-button-success-outline-border text-button-success-outline-text hover:bg-button-success-outline-hover-bg focus-visible:outline-button-success-outline-ring')->end()
                ->case('success', 'soft')->classes('border border-transparent bg-button-success-soft-bg text-button-success-soft-text hover:bg-button-success-soft-hover-bg focus-visible:outline-brand-success-deep')->end()
                ->case('success', 'ghost')->classes('border border-transparent bg-transparent text-brand-success-deep hover:bg-brand-success-subtle focus-visible:outline-brand-success-deep')->end()
                ->case('danger', 'solid')->classes('bg-button-danger-solid-bg border border-button-danger-solid-border text-button-danger-solid-text hover:bg-button-danger-solid-hover-bg hover:border-button-danger-solid-hover-bg focus-visible:outline-button-danger-solid-ring')->end()
                ->case('danger', 'outline')->classes('border border-button-danger-outline-border text-button-danger-outline-text hover:bg-button-danger-outline-hover-bg focus-visible:outline-button-danger-outline-ring')->end()
                ->case('danger', 'soft')->classes('border border-transparent bg-button-danger-soft-bg text-button-danger-soft-text hover:bg-button-danger-soft-hover-bg focus-visible:outline-brand-error-deep')->end()
                ->case('danger', 'ghost')->classes('border border-transparent bg-transparent text-brand-error-deep hover:bg-brand-error-subtle focus-visible:outline-brand-error-deep')->end()
                ->case('warning', 'solid')->classes('bg-button-warning-solid-bg border border-button-warning-solid-border text-button-warning-solid-text hover:bg-button-warning-solid-hover-bg hover:border-button-warning-solid-hover-bg focus-visible:outline-button-warning-solid-ring')->end()
                ->case('warning', 'outline')->classes('border border-button-warning-outline-border text-button-warning-outline-text hover:bg-button-warning-outline-hover-bg focus-visible:outline-button-warning-outline-ring')->end()
                ->case('warning', 'soft')->classes('border border-transparent bg-button-warning-soft-bg text-button-warning-soft-text hover:bg-button-warning-soft-hover-bg focus-visible:outline-brand-warning-deep')->end()
                ->case('warning', 'ghost')->classes('border border-transparent bg-transparent text-brand-warning-deep hover:bg-brand-warning-subtle focus-visible:outline-brand-warning-deep')->end()
                ->case('neutral', 'solid')->classes('bg-button-default-solid-bg border border-button-default-solid-border text-button-default-solid-text hover:bg-button-default-solid-hover-bg hover:border-button-default-solid-hover-bg focus-visible:outline-button-default-solid-ring')->end()
                ->case('neutral', 'outline')->classes('border border-button-default-outline-border text-button-default-outline-text hover:bg-button-default-outline-hover-bg focus-visible:outline-button-default-outline-ring')->end()
                ->case('neutral', 'soft')->classes('border border-transparent bg-subtle text-contrast hover:bg-muted focus-visible:outline-border-strong')->end()
                ->case('neutral', 'ghost')->classes('border border-transparent bg-transparent text-primary hover:bg-subtle focus-visible:outline-border-strong')->end()
                ->end()
            ->attr('type')->from('type')->cast('string')->unless('link.href')->end()
            ->attr('href')->from('link.href')->cast('url')->end()
            ->attr('title')->from('link.title')->cast('string')->end()
            ->attr('target')->from('link.target')->cast('string')->end()
            ->attr('rel')->from('link.rel')->cast('string')->end()
            ->attr('download')->from('link.download')->cast('string')->end()
            ->attr('@click')->from('link.panel')->cast('panelOpen')->end()
            ->attr('aria-haspopup')->from('link.ariaHaspopup')->cast('string')->end()
            ->attr('aria-controls')->from('link.ariaControls')->cast('string')->end()
            ->attr('data-arrow')->from('arrow')->cast('bool')->end()
            ->attr('data-press', 'true')->end()
            ->children([
                Node::make('content')->fragment()->slot()->children([
                    Node::make('iconSlot')->fragment()->slot('icon'),
                    Node::make('label')->fragment()->richText('label', __('Button text...', 'sleak'), []),
                ]),
            ])
            ->toSchema();
    }

    protected function prepare(): void
    {
        Link::apply($this);
    }
}
