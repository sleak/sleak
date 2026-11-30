<?php

namespace App\View\Components\Ui\Icon;

use App\PostTypes\Panels\Support\Link;
use Sleak\Parity\View\Component as ParityComponent;
use Sleak\Parity\Component;
use Sleak\Parity\Node;

class Icon extends ParityComponent
{
    /**
     * Create the component instance.
     */
    public function __construct(
        /**
         * The icon size.
         *
         * @var string
         */
        public $size = 'md',

        /**
         * The icon cursor style.
         *
         * @var string|false
         */
        public $cursor = false,

        /**
         * The icon element.
         *
         * @var string|null
         */
        public $element = null,

        /**
         * The icon treatment. Plain, soft, or outline.
         *
         * @var string
         */
        public $variant = 'plain',

        /**
         * The icon color. Neutral, a brand color, or page.
         *
         * @var string
         */
        public $color = 'neutral',

        /**
         * The icon pill style.
         *
         * @var bool
         */
        public bool $pill = false,

        /**
         * The icon link.
         *
         * @var mixed
         */
        public $link = [
            'href' => false,
            'title' => false,
            'ariaLabel' => false,
            'target' => false,
            'rel' => false,
            'download' => false,
            'panel' => false,
        ],

        /**
         * The icon class.
         *
         * @var string|false
         */
        public $class = false,

        /**
         * Whether the icon is interactive (button or link).
         *
         * @var bool
         */
        public $isInteractive = false,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public static function compose(): array
    {
        return Component::make('icon', tag: 'div')
            ->linkable('link')
            ->classes(
                'inline-flex items-center justify-center relative ' .
                'focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:underline focus-visible:underline-offset-4 ' .
                'contrast-more:ring-1 contrast-more:ring-contrast'
            )
            ->match('cursor')
                ->case('pointer')->classes('cursor-pointer')->end()
                ->case('not-allowed')->classes('cursor-not-allowed')->end()
                ->case('wait')->classes('cursor-wait')->end()
                ->case('grab')->classes('cursor-grab')->end()
                ->case('grabbing')->classes('cursor-grabbing')->end()
                ->end()
            ->match('variant', 'size')
                ->case('soft', '2xs')->classes('p-1.5')->end()
                ->case('soft', 'xs')->classes('p-2')->end()
                ->case('soft', 'sm')->classes('p-2.5')->end()
                ->case('soft', 'md')->classes('p-3')->end()
                ->case('soft', 'lg')->classes('p-4')->end()
                ->case('soft', 'xl')->classes('p-7')->end()
                ->case('outline', '2xs')->classes('p-1')->end()
                ->case('outline', 'xs')->classes('p-2')->end()
                ->case('outline', 'sm')->classes('p-2.5')->end()
                ->case('outline', 'md')->classes('p-3')->end()
                ->case('outline', 'lg')->classes('p-4')->end()
                ->case('outline', 'xl')->classes('p-7')->end()
                ->end()
            ->match('pill')
                ->case(true)->classes('rounded-pill')->end()
                ->case(false)->classes('rounded-default')->end()
                ->end()
            ->match('variant', 'color')
                ->case('soft', 'primary')->classes('bg-icon-primary-soft-bg text-icon-primary-soft-text fill-icon-primary-soft-text focus-visible:outline-brand-primary-deep')->end()
                ->case('soft', 'secondary')->classes('bg-icon-secondary-soft-bg text-icon-secondary-soft-text fill-icon-secondary-soft-text focus-visible:outline-brand-secondary-deep')->end()
                ->case('soft', 'success')->classes('bg-icon-success-soft-bg text-icon-success-soft-text fill-icon-success-soft-text focus-visible:outline-brand-success-deep')->end()
                ->case('soft', 'warning')->classes('bg-icon-warning-soft-bg text-icon-warning-soft-text fill-icon-warning-soft-text focus-visible:outline-brand-warning-deep')->end()
                ->case('soft', 'danger')->classes('bg-icon-danger-soft-bg text-icon-danger-soft-text fill-icon-danger-soft-text focus-visible:outline-brand-error-deep')->end()
                ->case('soft', 'neutral')->classes('bg-subtle text-primary fill-primary focus-visible:outline-border-strong')->end()
                ->case('soft', 'page')->classes('bg-page text-primary fill-primary focus-visible:outline-border-strong')->end()
                ->case('outline', 'primary')->classes('border-2 border-brand-primary-deep bg-transparent text-brand-primary-deep fill-brand-primary-deep focus-visible:outline-brand-primary-deep')->end()
                ->case('outline', 'secondary')->classes('border-2 border-brand-secondary-deep bg-transparent text-brand-secondary-deep fill-brand-secondary-deep focus-visible:outline-brand-secondary-deep')->end()
                ->case('outline', 'success')->classes('border-2 border-brand-success-deep bg-transparent text-brand-success-deep fill-brand-success-deep focus-visible:outline-brand-success-deep')->end()
                ->case('outline', 'warning')->classes('border-2 border-brand-warning-deep bg-transparent text-brand-warning-deep fill-brand-warning-deep focus-visible:outline-brand-warning-deep')->end()
                ->case('outline', 'danger')->classes('border-2 border-brand-error-deep bg-transparent text-brand-error-deep fill-brand-error-deep focus-visible:outline-brand-error-deep')->end()
                ->case('outline', 'neutral')->classes('border-2 border-contrast bg-transparent text-contrast fill-contrast focus-visible:ring-contrast ring-offset-page contrast-more:ring-2 contrast-more:ring-contrast')->end()
                ->case('outline', 'page')->classes('border-2 border-border-strong bg-transparent text-primary fill-primary focus-visible:outline-border-strong')->end()
                ->case('plain', 'primary')->classes('text-brand-primary-deep fill-brand-primary focus-visible:outline-brand-primary-deep')->end()
                ->case('plain', 'secondary')->classes('text-brand-secondary-deep fill-brand-secondary focus-visible:outline-brand-secondary-deep')->end()
                ->case('plain', 'success')->classes('text-brand-success-deep fill-brand-success focus-visible:outline-brand-success-deep')->end()
                ->case('plain', 'warning')->classes('text-brand-warning-deep fill-brand-warning focus-visible:outline-brand-warning-deep')->end()
                ->case('plain', 'danger')->classes('text-brand-error-deep fill-brand-error focus-visible:outline-brand-error-deep')->end()
                ->case('plain', 'neutral')->classes('text-current fill-current focus-visible:outline-border-strong')->end()
                ->end()
            ->attr('href')->from('link.href')->cast('url')->end()
            ->attr('title')->from('link.title')->cast('string')->end()
            ->attr('aria-label')->from('link.ariaLabel')->cast('string')->end()
            ->attr('target')->from('link.target')->cast('string')->end()
            ->attr('rel')->from('link.rel')->cast('string')->end()
            ->attr('download')->from('link.download')->cast('string')->end()
            ->attr('type', 'button')->when('element', 'button')->end()
            ->attr('@click')->from('link.panel')->cast('panelOpen')->end()
            ->attr('aria-haspopup')->from('link.ariaHaspopup')->cast('string')->end()
            ->attr('aria-controls')->from('link.ariaControls')->cast('string')->end()
            ->classes('cursor-pointer')->when('isInteractive')
            ->attr('data-press', 'true')->when('isInteractive')->end()
            ->children([
                Node::make('wrapper', tag: 'span')
                    ->match('size')
                        ->case('3xs')->classes('size-4')->end()
                        ->case('2xs')->classes('size-4.5')->end()
                        ->case('xs')->classes('size-5')->end()
                        ->case('sm')->classes('size-6')->end()
                        ->case('md')->classes('size-7')->end()
                        ->case('lg')->classes('size-10')->end()
                        ->case('xl')->classes('size-14')->end()
                        ->end()
                    ->classes('block shrink-0 [&>svg]:block [&>svg]:size-full')
                    ->children([
                        Node::make('content')->fragment()->slot(),
                    ]),
                Node::make('badge', tag: 'div')
                    ->classes('absolute -top-2 -right-2 z-10 leading-0')
                    ->slot('badge'),
            ])
            ->toSchema();
    }

    protected function prepare(): void
    {
        Link::apply($this);
        $this->isInteractive = $this->element === 'button' || $this->element === 'a';
    }
}
