<?php

namespace App\View\Components\Content;

use Sprout\View\Component as SproutComponent;
use Sprout\Component;
use Sprout\Node;

class Card extends SproutComponent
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
    ) {
        parent::__construct(...func_get_args());
    }

    /**
     * @return array<string, mixed>
     */
    public static function schema(): array
    {
        return Component::make('card', tag: 'div')
            ->slot('body.inner.content')
            ->classes('relative flex flex-col gap-4 contrast-more:ring-1 contrast-more:ring-black focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-500')
            ->match('stretch')
                ->case(true)->classes('h-full')->end()
                ->end()
            ->match('clickable')
                ->case(true)->classes('transition-transform duration-200 ease-in-out hover:scale-102')->end()
                ->end()
            ->match('hasLink')
                ->case(true)->classes('group')->end()
                ->end()
            ->classes('rounded-xl overflow-hidden')->when('boxed')
            ->match('boxed', 'size')
                ->case(true, 'xs')->classes('p-1 md:p-2')->end()
                ->case(true, 'sm')->classes('p-2 md:p-3')->end()
                ->case(true, 'md')->classes('p-3 md:p-4')->end()
                ->case(true, 'lg')->classes('p-4 md:p-5')->end()
                ->end()
            ->match('boxed', 'themeColor')
                ->case(true, 'primary')->classes('bg-primary-50')->end()
                ->case(true, 'secondary')->classes('bg-secondary-50')->end()
                ->case(true, 'green')->classes('bg-green-50')->end()
                ->case(true, 'orange')->classes('bg-orange-50')->end()
                ->case(true, 'red')->classes('bg-red-50')->end()
                ->case(true, 'blue')->classes('bg-blue-50')->end()
                ->case(true, 'default')->classes('bg-gray-100')->end()
                ->end()
            ->children([
                Node::make('image', tag: 'div')
                    ->classes('w-full rounded-lg shrink-0 overflow-hidden relative z-10')
                    ->match('imageAspectRatio')
                        ->case('square')->classes('aspect-square')->end()
                        ->case('landscape')->classes('aspect-video')->end()
                        ->case('portrait')->classes('aspect-[4/3]')->end()
                        ->case('wide')->classes('aspect-[21/9]')->end()
                        ->default()->classes('')->end()
                        ->end()
                    ->holdsNamedSlot('image'),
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
                            ->classes('z-10 space-y-2 space-nested-y-2')
                            ->match('stretch')
                                ->case(true)->classes('flex flex-col flex-1 min-h-0')->end()
                                ->end()
                            ->match('hasLink')
                                ->case(true)->classes(
                                    'linked-card-headings group-hover:[&_.wp-block-heading]:underline group-focus-within:[&_.wp-block-heading]:underline [&_.wp-block-heading]:underline-offset-3'
                                )->end()
                                ->end()
                            ->children([
                                Node::make('header', tag: 'div')->holdsNamedSlot('header'),
                                Node::make('content', tag: 'div')->holdsDefaultSlot(),
                                Node::make('footer', tag: 'div')->holdsNamedSlot('footer'),
                            ]),
                    ]),
                Node::make('after', tag: 'div')
                    ->match('hasLink')
                        ->case(true)->classes('absolute inset-0 z-20 pointer-events-none')->end()
                        ->end()
                    ->holdsNamedSlot('after'),
            ])
            ->toSchema();
    }
}
