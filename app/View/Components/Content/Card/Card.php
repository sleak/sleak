<?php

namespace App\View\Components\Content\Card;

use Sleak\Parity\View\Component as ParityComponent;
use Sleak\Parity\Component;
use Sleak\Parity\Node;

class Card extends ParityComponent
{
    /**
     * Create the component instance.
     */
    public function __construct(
        public $element = 'div',
        public $themeColor = 'default',
        public $imageAspectRatio = null,
        public $size = 'md',
        public $stretch = false,
        public $clickable = false,
        public $hasLink = false,

        /**
         * @var bool
         */
        public bool $boxed = true,

        public $class = null,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public static function compose(): array
    {
        return Component::make('card', tag: 'div')
            ->classes('relative flex flex-col gap-default contrast-more:ring-1 contrast-more:ring-contrast focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent')
            ->match('stretch')
                ->case(true)->classes('h-full')->end()
                ->end()
            ->match('clickable')
                ->case(true)->classes('group')->end()
                ->end()
            ->attr('data-press', 'true')->when('clickable')->end()
            ->attr('data-press', 'true')->when('hasLink')->end()
            ->match('hasLink')
                ->case(true)->classes('group')->end()
                ->end()
            ->classes('rounded-large overflow-hidden')->when('boxed')
            ->match('boxed', 'size')
                ->case(true, 'xs')->classes('p-1 md:p-2')->end()
                ->case(true, 'sm')->classes('p-2 md:p-3')->end()
                ->case(true, 'md')->classes('p-3 md:p-4')->end()
                ->case(true, 'lg')->classes('p-4 md:p-5')->end()
                ->end()
            ->match('boxed', 'themeColor')
                ->case(true, 'primary')->classes('bg-brand-primary-faint')->end()
                ->case(true, 'secondary')->classes('bg-brand-secondary-faint')->end()
                ->case(true, 'green')->classes('bg-brand-success-faint')->end()
                ->case(true, 'orange')->classes('bg-brand-warning-faint')->end()
                ->case(true, 'red')->classes('bg-brand-error-faint')->end()
                ->case(true, 'blue')->classes('bg-brand-info-faint')->end()
                ->case(true, 'default')->classes('bg-subtle')->end()
                ->end()
            ->children([
                Node::make('image', tag: 'div')
                    ->classes('w-full rounded-default shrink-0 overflow-hidden relative z-10')
                    ->match('imageAspectRatio')
                        ->case('square')->classes('aspect-square')->end()
                        ->case('landscape')->classes('aspect-video')->end()
                        ->case('portrait')->classes('aspect-[3/4]')->end()
                        ->case('wide')->classes('aspect-[21/9]')->end()
                        ->default()->classes('')->end()
                        ->end()
                    ->slot('image'),
                Node::make('body', tag: 'div')
                    ->classes('flex flex-col min-h-0 px-2')
                    ->match('stretch')
                        ->case(true)->classes('flex-1')->end()
                        ->end()
                    ->match('hasLink')
                        ->case(true)->classes('pointer-events-none')->end()
                        ->end()
                    ->children([
                        Node::make('inner', tag: 'div')
                            ->classes('z-10 space-y-compact space-nested-y-compact')
                            ->match('stretch')
                                ->case(true)->classes('flex flex-col flex-1 min-h-0')->end()
                                ->end()
                            ->match('hasLink')
                                ->case(true)->classes(
                                    'linked-card-headings group-hover:[&_.wp-block-heading]:underline group-focus-within:[&_.wp-block-heading]:underline [&_.wp-block-heading]:underline-offset-3'
                                )->end()
                                ->end()
                            ->children([
                                Node::make('header', tag: 'div')->slot('header'),
                                Node::make('content', tag: 'div')
                                    ->classes('space-y-compact space-nested-y-compact')
                                    ->slot(),
                                Node::make('footer', tag: 'div')->slot('footer'),
                            ]),
                    ]),
                Node::make('after', tag: 'div')
                    ->match('hasLink')
                        ->case(true)->classes('absolute inset-0 z-20 pointer-events-none')->end()
                        ->end()
                    ->slot('after'),
            ])
            ->toSchema();
    }
}
