<?php

namespace App\View\Components\Ui;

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
         * The icon type.
         *
         * @var string
         */
        public $type = 'default',

        /**
         * The icon theme color.
         *
         * @var string
         */
        public $theme = 'default',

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
         * The icon style.
         *
         * @var string|null
         */
        public $style = null,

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
            ->match('type', 'size')
                ->case('boxed', '2xs')->classes('p-1.5')->end()
                ->case('boxed', 'xs')->classes('p-2')->end()
                ->case('boxed', 'sm')->classes('p-2.5')->end()
                ->case('boxed', 'md')->classes('p-3')->end()
                ->case('boxed', 'lg')->classes('p-4')->end()
                ->case('boxed', 'xl')->classes('p-7')->end()
                ->case('boxed-outline', '2xs')->classes('p-1')->end()
                ->case('boxed-outline', 'xs')->classes('p-2')->end()
                ->case('boxed-outline', 'sm')->classes('p-2.5')->end()
                ->case('boxed-outline', 'md')->classes('p-3')->end()
                ->case('boxed-outline', 'lg')->classes('p-4')->end()
                ->case('boxed-outline', 'xl')->classes('p-7')->end()
                ->end()
            ->match('pill')
                ->case(true)->classes('rounded-pill')->end()
                ->case(false)->classes('rounded-default')->end()
                ->end()
            ->match('type', 'theme')
                ->case('boxed', 'primary')->classes('bg-brand-primary-subtle text-brand-primary-darker fill-brand-primary-darker focus-visible:outline-brand-primary-deep')->end()
                ->case('boxed', 'secondary')->classes('bg-brand-secondary-subtle text-brand-secondary-darker fill-brand-secondary-darker focus-visible:outline-brand-secondary-deep')->end()
                ->case('boxed', 'success')->classes('bg-brand-success-subtle text-brand-success-darker fill-brand-success-darker focus-visible:outline-brand-success-deep')->end()
                ->case('boxed', 'warning')->classes('bg-brand-warning-subtle text-brand-warning-darker fill-brand-warning-darker focus-visible:outline-brand-warning-deep')->end()
                ->case('boxed', 'danger')->classes('bg-brand-error-subtle text-brand-error-darker fill-brand-error-darker focus-visible:outline-brand-error-deep')->end()
                ->case('boxed', 'default')->classes('bg-subtle text-primary fill-primary focus-visible:outline-border-strong')->end()
                ->case('boxed', 'white')->classes('bg-page text-primary fill-primary focus-visible:outline-border-strong')->end()
                ->case('boxed-outline', 'default')->classes('border-2 border-contrast bg-transparent text-contrast fill-contrast focus-visible:ring-contrast ring-offset-page contrast-more:ring-2 contrast-more:ring-contrast')->end()
                ->case('default', 'primary')->classes('text-brand-primary-deep fill-brand-primary focus-visible:outline-brand-primary-deep')->end()
                ->case('default', 'secondary')->classes('text-brand-secondary-deep fill-brand-secondary focus-visible:outline-brand-secondary-deep')->end()
                ->case('default', 'success')->classes('text-brand-success-deep fill-brand-success focus-visible:outline-brand-success-deep')->end()
                ->case('default', 'warning')->classes('text-brand-warning-deep fill-brand-warning focus-visible:outline-brand-warning-deep')->end()
                ->case('default', 'danger')->classes('text-brand-error-deep fill-brand-error focus-visible:outline-brand-error-deep')->end()
                ->case('default', 'default')->classes('text-current fill-current focus-visible:outline-border-strong')->end()
                ->end()
            ->attr('href')->from('link.href')->cast('string')->end()
            ->attr('title')->from('link.title')->cast('string')->end()
            ->attr('aria-label')->from('link.ariaLabel')->cast('string')->end()
            ->attr('target')->from('link.target')->cast('string')->end()
            ->attr('rel')->from('link.rel')->cast('string')->end()
            ->attr('download')->from('link.download')->cast('string')->end()
            ->attr('type', 'button')->when('element', 'button')->end()
            ->attr('x-on:click')->from('link.panel')->cast('panelOpen')->end()
            ->classes('transition-colors transition-transform duration-200 hover:scale-105 hover:underline hover:underline-offset-4 cursor-pointer')->when('isInteractive')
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
