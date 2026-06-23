<?php

namespace App\View\Components\Content;

use Sprout\View\Component as SproutComponent;
use Sprout\Component;
use Sprout\Node;

class ImageCard extends SproutComponent
{
    /**
     * When true, apply fixed min height for "no aspect ratio" layouts (matches legacy behavior).
     *
     * @var bool
     */
    public $fillHeight = false;

    /**
     * Create the component instance.
     */
    public function __construct(
        public $element = 'div',
        public $aspectRatio = 'landscape',
        public $stretch = false,
        public $clickable = false,
        public $overlay = true,
        public bool $boxed = true,
        public $hasLink = false,
        public $class = null,
    ) {
        parent::__construct(...func_get_args());
    }

    /**
     * {@inheritdoc}
     */
    protected function initialize(...$args): void
    {
        $ratio = is_string($this->aspectRatio) ? trim($this->aspectRatio) : '';
        $this->fillHeight = !$this->stretch && $ratio === '';
    }

    /**
     * @return array<string, mixed>
     */
    public static function schema(): array
    {
        return Component::make('image-card', tag: 'div')
            ->slot('inner')
            ->classes('overflow-hidden relative contrast-more:ring-1 contrast-more:ring-black @container focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-500')
            ->match('stretch')
                ->case(true)->classes('h-full flex flex-col')->end()
                ->end()
            ->match('clickable')
                ->case(true)->classes('group')->end()
                ->end()
            ->match('hasLink')
                ->case(true)->classes('group')->end()
                ->end()
            ->classes('rounded-lg')->when('boxed')
            ->children([
                Node::make('aspectOuter', tag: 'div')
                    ->classes('w-full relative')
                    ->match('stretch')
                        ->case(true)->classes('h-full')->end()
                        ->end()
                    ->match('fillHeight')
                        ->case(true)->classes('h-90')->end()
                        ->end()
                    ->match('aspectRatio')
                        ->case('square')->classes('aspect-square')->end()
                        ->case('landscape')->classes('aspect-3/2')->end()
                        ->case('portrait')->classes('aspect-3/4')->end()
                        ->case('wide')->classes('aspect-16/9')->end()
                        ->case('auto')->classes('aspect-auto')->end()
                        ->end()
                    ->children([
                        Node::make('imageWrap', tag: 'div')
                            ->classes('absolute inset-0 z-0 overflow-hidden')
                            ->match('clickable')
                                ->case(true)->classes('transition-transform duration-300 ease-in-out group-hover:scale-105')->end()
                                ->end()
                            ->children([
                                Node::make('imageInner', tag: 'div')
                                    ->classes('h-full w-full')
                                    ->holdsNamedSlot('image'),
                                Node::make('overlay', tag: 'div')
                                    ->classes('absolute inset-0 z-5 bg-gradient-to-t from-black/90 via-black/30 dark:via-white/30 dark:from-white/90 to-transparent pointer-events-none')
                                    ->visible('overlay'),
                            ]),
                        Node::make('body', tag: 'div')
                            ->classes('absolute bottom-0 left-0 right-0 z-10 px-6 py-5 space-y-3')
                            ->match('hasLink')
                                ->case(true)->classes('pointer-events-none')->end()
                                ->end()
                            ->children([
                                Node::make('contentRow', tag: 'div')
                                    ->classes('flex w-full min-w-0 flex-row items-start gap-3')
                                    ->children([
                                        Node::make('inner', tag: 'div')
                                            ->classes('dark min-w-0 flex-1 space-y-1 space-nested-y-1')
                                            ->match('hasLink')
                                                ->case(true)->classes(
                                                    'linked-card-headings linked-card-headings--arrow-end group-hover:[&_.wp-block-heading]:underline group-focus-within:[&_.wp-block-heading]:underline [&_.wp-block-heading]:underline-offset-3'
                                                )->end()
                                                ->end()
                                            ->holdsDefaultSlot(),
                                        Node::make('bodyTrail', tag: 'div')
                                            ->classes('pointer-events-none shrink-0 self-start pt-1')
                                            ->holdsNamedSlot('bodyTrail'),
                                    ]),
                            ]),
                        Node::make('after', tag: 'div')
                            ->classes('absolute inset-0 z-20 pointer-events-none')
                            ->holdsNamedSlot('after'),
                    ]),
            ])
            ->toSchema();
    }
}
